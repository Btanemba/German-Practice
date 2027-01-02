<?php

namespace App\Http\Controllers;

use App\Models\ArticleCategory;
use App\Models\ArticleGameAnswer;
use App\Models\ArticleGameSession;
use App\Models\ArticleWord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ArticleGameController extends Controller
{
    private const LEVELS = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];

    private const GUEST_GAMES = 'guest_article_games';
    private const GUEST_PLAYER = 'guest_article_player';

    private function currentUser(Request $request)
    {
        $user = $request->user();

        if (!$user && function_exists('backpack_auth') && backpack_auth()->check()) {
            $user = backpack_user();
        }

        return $user;
    }

    // Guest games have no user; they belong to the browser session that started them.
    private function ownedSessions(Request $request)
    {
        $user = $this->currentUser($request);

        return $user
            ? ArticleGameSession::where('user_id', $user->id)
            : ArticleGameSession::whereNull('user_id')
                ->whereIn('id', $request->session()->get(self::GUEST_GAMES, []));
    }

    private function authorizeSession(Request $request, ArticleGameSession $session): void
    {
        $owns = $session->user_id === null
            ? in_array($session->id, $request->session()->get(self::GUEST_GAMES, []))
            : $session->user_id === $this->currentUser($request)?->id;

        abort_unless($owns, 403);
    }

    public function index(Request $request)
    {
        $bestScore = $this->ownedSessions($request)->where('status', 'completed')->max('score');

        return view('games.index', compact('bestScore'));
    }

    public function articleSetup(Request $request)
    {
        $categories = ArticleCategory::where('is_active', true)
            ->withCount(['words' => function ($query) {
                $query->where('is_active', true);
            }])
            ->having('words_count', '>', 0)
            ->orderBy('name')
            ->get();

        $available = [];
        foreach (self::LEVELS as $level) {
            $available[$level] = ArticleWord::where('level', $level)->where('is_active', true)->count();
        }

        $bestScore = $this->ownedSessions($request)->where('status', 'completed')->max('score');

        return view('games.article.setup', compact('categories', 'available', 'bestScore'));
    }

    public function start(Request $request)
    {
        // A revision round is as long as the mistakes available, so any size up to 30 is valid.
        $isRevision = $request->input('mode') === 'revision';

        $validator = Validator::make($request->all(), [
            'level' => ['required', Rule::in(self::LEVELS)],
            'article_category_id' => ['nullable', 'integer', 'exists:article_categories,id'],
            'total_questions' => ['required', 'integer', $isRevision ? 'between:1,30' : 'in:10,20,30'],
            'mode' => ['sometimes', Rule::in(['normal', 'revision'])],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $mode = $request->input('mode', 'normal');
        $categoryId = $request->integer('article_category_id') ?: null;
        $user = $this->currentUser($request);
        $player = $user ? null : $request->session()->get(self::GUEST_PLAYER);

        if (!$user && !$player) {
            $details = Validator::make($request->only('first_name', 'last_name', 'email'), [
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255'],
            ]);

            if ($details->fails()) {
                $view = view('games.article.details');

                // No errors on the first visit, before the guest has seen the form.
                return $request->has('first_name') ? $view->withErrors($details) : $view;
            }

            $player = $details->validated();
            $request->session()->put(self::GUEST_PLAYER, $player);
        }

        return DB::transaction(function () use ($request, $mode, $categoryId, $user, $player) {
            $level = $request->string('level')->toString();
            $total = (int) $request->input('total_questions');

            $query = ArticleWord::query()
                ->where('level', $level)
                ->where('is_active', true);

            if ($categoryId) {
                $query->where('article_category_id', $categoryId);
            }

            if ($mode === 'revision') {
                $mistakeIds = ArticleGameAnswer::whereIn(
                    'article_game_session_id',
                    $this->ownedSessions($request)->select('id')
                )
                    ->where('is_correct', false)
                    ->pluck('article_word_id')
                    ->unique();

                if ($mistakeIds->isEmpty()) {
                    return back()->withErrors(['revision' => 'No previously incorrect words are available.']);
                }

                $query->whereIn('id', $mistakeIds);
            }

            $words = $query->inRandomOrder()->limit($total)->get();

            if ($mode === 'revision') {
                // Fewer mistaken words may be available than requested (e.g. some were deactivated).
                $total = $words->count();
            }

            if ($words->count() < $total) {
                return back()->withErrors([
                    'total_questions' => 'Not enough active vocabulary is available for this selection.',
                ]);
            }

            $session = ArticleGameSession::create([
                'user_id' => $user?->id,
                'guest_first_name' => $player['first_name'] ?? null,
                'guest_last_name' => $player['last_name'] ?? null,
                'guest_email' => $player['email'] ?? null,
                'article_category_id' => $categoryId,
                'level' => $level,
                'total_questions' => $total,
                'correct_answers' => 0,
                'wrong_answers' => 0,
                'score' => 0,
                'xp_earned' => 0,
                'best_streak' => 0,
                'status' => 'in_progress',
                'mode' => $mode,
                'started_at' => now(),
            ]);

            if (!$user) {
                $request->session()->push(self::GUEST_GAMES, $session->id);
            }

            foreach ($words->values() as $index => $word) {
                ArticleGameAnswer::create([
                    'article_game_session_id' => $session->id,
                    'article_word_id' => $word->id,
                    'question_order' => $index + 1,
                    'correct_article' => $word->article,
                ]);
            }

            return redirect()->route('games.articles.question', ['session' => $session]);
        });
    }

    public function revision(Request $request, ArticleGameSession $session)
    {
        $this->authorizeSession($request, $session);

        $request->merge([
            'level' => $session->level,
            'article_category_id' => $session->article_category_id,
            'total_questions' => min($session->wrong_answers ?: $session->total_questions, 30),
            'mode' => 'revision',
        ]);

        return $this->start($request);
    }

    public function question(Request $request, ArticleGameSession $session)
    {
        $this->authorizeSession($request, $session);

        if ($session->status === 'completed') {
            return redirect()->route('games.articles.results', ['session' => $session]);
        }

        $answer = $session->answers()
            ->with('word.category')
            ->whereNull('answered_at')
            ->orderBy('question_order')
            ->first();

        if (!$answer) {
            return redirect()->route('games.articles.results', ['session' => $session]);
        }

        return view('games.article.question', compact('session', 'answer'));
    }

    public function answer(Request $request, ArticleGameSession $session)
    {
        $this->authorizeSession($request, $session);

        $validated = $request->validate([
            'article' => ['required', Rule::in(['der', 'die', 'das'])],
        ]);

        $payload = DB::transaction(function () use ($session, $validated) {
            $lockedSession = ArticleGameSession::whereKey($session->id)->lockForUpdate()->firstOrFail();

            if ($lockedSession->status !== 'in_progress') {
                return ['error' => 'This game is already completed.', 'status' => 409];
            }

            $answer = ArticleGameAnswer::where('article_game_session_id', $lockedSession->id)
                ->whereNull('answered_at')
                ->orderBy('question_order')
                ->lockForUpdate()
                ->first();

            if (!$answer) {
                $lockedSession->update(['status' => 'completed', 'completed_at' => now()]);
                return ['error' => 'No unanswered question remains.', 'status' => 409];
            }

            $word = ArticleWord::findOrFail($answer->article_word_id);
            $isCorrect = $validated['article'] === $word->article;
            $points = $isCorrect ? 10 : 0;

            $answer->update([
                'selected_article' => $validated['article'],
                'correct_article' => $word->article,
                'is_correct' => $isCorrect,
                'points_earned' => $points,
                'answered_at' => now(),
            ]);

            $correctAnswers = $lockedSession->correct_answers + ($isCorrect ? 1 : 0);
            $wrongAnswers = $lockedSession->wrong_answers + ($isCorrect ? 0 : 1);

            $streak = $isCorrect ? $this->currentStreak($lockedSession->id) : 0;
            $bestStreak = max($lockedSession->best_streak, $streak);
            $xpEarned = $lockedSession->xp_earned + ($isCorrect ? ($lockedSession->mode === 'normal' ? 10 : 2) : 0);

            $lockedSession->update([
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'score' => $correctAnswers * 10,
                'xp_earned' => $xpEarned,
                'best_streak' => $bestStreak,
            ]);

            $remaining = ArticleGameAnswer::where('article_game_session_id', $lockedSession->id)
                ->whereNull('answered_at')
                ->exists();

            if (!$remaining) {
                $lockedSession->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }

            $nextUrl = !$remaining
                ? route('games.articles.results', ['session' => $lockedSession])
                : route('games.articles.question', ['session' => $lockedSession]);

            return [
                'correct' => $isCorrect,
                'selected_article' => $validated['article'],
                'correct_article' => $word->article,
                'translation' => $word->translation,
                'plural' => $word->plural,
                'explanation' => $word->explanation,
                'example_sentence' => $word->example_sentence,
                'score' => $lockedSession->score,
                'xp_earned' => $lockedSession->xp_earned,
                'streak' => $streak,
                'completed' => !$remaining,
                'next_url' => $nextUrl,
            ];
        });

        if (isset($payload['error'])) {
            return response()->json(['message' => $payload['error']], $payload['status']);
        }

        return response()->json($payload);
    }

    private function currentStreak(int $sessionId): int
    {
        $streak = 0;
        foreach (ArticleGameAnswer::where('article_game_session_id', $sessionId)
            ->orderBy('question_order')
            ->get(['is_correct']) as $answer) {
            if ($answer->is_correct === true) {
                $streak++;
            } else {
                break;
            }
        }
        return $streak;
    }

    public function results(Request $request, ArticleGameSession $session)
    {
        $this->authorizeSession($request, $session);

        $session->load(['category', 'answers.word']);
        $mistakes = $session->answers->where('is_correct', false)->values();
        $accuracy = $session->total_questions
            ? round(($session->correct_answers / $session->total_questions) * 100)
            : 0;

        return view('games.article.results', compact('session', 'mistakes', 'accuracy'));
    }

    public function history(Request $request)
    {
        $sessions = $this->ownedSessions($request)
            ->where('status', 'completed')
            ->with(['category', 'answers.word'])
            ->latest('completed_at')
            ->paginate(12);

        return view('games.article.history', compact('sessions'));
    }

    public function leaderboard()
    {
        $overall = ArticleGameSession::where('status', 'completed')
            ->whereNotNull('user_id')
            ->selectRaw('user_id, SUM(xp_earned) as total_xp, MAX(score) as best_score, COUNT(*) as games')
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('total_xp')
            ->limit(20)
            ->get();

        $weekly = ArticleGameSession::where('status', 'completed')
            ->whereNotNull('user_id')
            ->where('completed_at', '>=', now()->startOfWeek())
            ->selectRaw('user_id, SUM(xp_earned) as total_xp, MAX(score) as best_score, COUNT(*) as games')
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('total_xp')
            ->limit(20)
            ->get();

        $monthly = ArticleGameSession::where('status', 'completed')
            ->whereNotNull('user_id')
            ->where('completed_at', '>=', now()->startOfMonth())
            ->selectRaw('user_id, SUM(xp_earned) as total_xp, MAX(score) as best_score, COUNT(*) as games')
            ->groupBy('user_id')
            ->with('user')
            ->orderByDesc('total_xp')
            ->limit(20)
            ->get();

        return view('games.article.leaderboard', compact('overall', 'weekly', 'monthly'));
    }
}
