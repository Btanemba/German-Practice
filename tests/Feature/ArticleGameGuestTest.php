<?php

namespace Tests\Feature;

use App\Models\ArticleCategory;
use App\Models\ArticleGameSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleGameGuestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_play_a_full_round_without_logging_in(): void
    {
        $game = $this->startGame();

        $this->get(route('games.articles.question', $game))->assertOk();

        for ($i = 0; $i < 10; $i++) {
            $this->postJson(route('games.articles.answer', $game), ['article' => 'der'])->assertOk();
        }

        $this->get(route('games.articles.results', $game))->assertOk();
        $this->get(route('games.articles.history'))->assertOk()->assertSee('View results');
        $this->get(route('games.articles.leaderboard'))->assertOk()->assertDontSee('100 XP');
    }

    public function test_guest_can_review_any_number_of_mistakes(): void
    {
        $game = $this->startGame();

        foreach (['die', 'die', 'die', 'der', 'der', 'der', 'der', 'der', 'der', 'der'] as $article) {
            $this->postJson(route('games.articles.answer', $game), ['article' => $article])->assertOk();
        }

        $response = $this->post(route('games.articles.revision', $game));
        $revision = ArticleGameSession::where('mode', 'revision')->sole();

        $response->assertRedirect(route('games.articles.question', $revision));
        $this->assertSame(3, $revision->total_questions);
    }

    public function test_guest_cannot_open_another_visitors_game(): void
    {
        $game = $this->startGame();
        $this->flushSession();

        $this->get(route('games.articles.question', $game))->assertForbidden();
        $this->postJson(route('games.articles.answer', $game), ['article' => 'der'])->assertForbidden();
    }

    private function startGame(): ArticleGameSession
    {
        $category = ArticleCategory::create(['name' => 'Test', 'is_active' => true]);

        for ($i = 1; $i <= 10; $i++) {
            $category->words()->create([
                'word' => "Wort{$i}",
                'article' => 'der',
                'translation' => 'word',
                'level' => 'A1',
                'is_active' => true,
            ]);
        }

        $round = ['level' => 'A1', 'total_questions' => 10];

        $this->post(route('games.articles.start'), $round)->assertOk()->assertSee('Before you start');
        $this->assertSame(0, ArticleGameSession::count());

        $response = $this->post(route('games.articles.start'), $round + [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
        ]);
        $game = ArticleGameSession::sole();

        $this->assertNull($game->user_id);
        $this->assertSame('ada@example.com', $game->guest_email);
        $response->assertRedirect(route('games.articles.question', $game));

        return $game;
    }
}
