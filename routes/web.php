<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ReviewController;
use App\Models\Event;
use App\Models\PracticeMaterial;
use Illuminate\Http\Request;
use App\Models\{Hangout, ClassSchedule, Registration};
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\CommunityMemberController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ArticleGameController;

// Homepage with Events and Practice Materials
Route::get('/', function () {
    $events = Event::orderBy('event_date', 'asc')->get();
    $practiceMaterials = PracticeMaterial::ordered()->limit(8)->get();

    // Get class schedules
    $classSchedules = ClassSchedule::orderBy('level', 'asc')->get();

    return view('home', compact('events', 'practiceMaterials', 'classSchedules'));
});

Route::get('/practice-materials', function () {
    $practiceMaterials = PracticeMaterial::ordered()->get();

    return view('practice-materials', compact('practiceMaterials'));
})->name('practice-materials.index');

// Newsletter Subscribe/Unsubscribe
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
Route::get('/unsubscribe/{email}', [SubscriptionController::class, 'unsubscribe'])->name('unsubscribe');

// Fetch Hangouts
Route::get('/get-hangouts', function () {
    return response()->json(Hangout::all());
});

// Team page
Route::get('/team', [TeamController::class, 'index'])->name('team');

Route::get('/jobs', [JobListingController::class, 'index'])->name('jobs');
Route::post('/jobs/{jobListing}/apply', [JobListingController::class, 'apply'])
    ->middleware('throttle:5,1')->name('jobs.apply');

// Community Guidelines page
Route::get('/community-guidelines', function () {
    return view('community-guidelines');
})->name('community-guidelines');

Route::view('/terms', 'terms')->name('terms');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/test-german-level', 'test-german-level')->name('test-german-level');
Route::redirect('/game-quest', '/games')->name('game-quest');

Route::middleware('web')->group(function () {
    Route::get('/games', [ArticleGameController::class, 'index'])->name('games.index');
    Route::get('/games/articles', [ArticleGameController::class, 'articleSetup'])->name('games.articles');
    Route::post('/games/articles/start', [ArticleGameController::class, 'start'])
        ->middleware('throttle:10,1')->name('games.articles.start');
    Route::get('/games/articles/history', [ArticleGameController::class, 'history'])->name('games.articles.history');
    Route::get('/games/articles/leaderboard', [ArticleGameController::class, 'leaderboard'])->name('games.articles.leaderboard');
    Route::get('/games/articles/{session}/question', [ArticleGameController::class, 'question'])->name('games.articles.question');
    Route::post('/games/articles/{session}/answer', [ArticleGameController::class, 'answer'])
        ->middleware('throttle:30,1')->name('games.articles.answer');
    Route::get('/games/articles/{session}/results', [ArticleGameController::class, 'results'])->name('games.articles.results');
    Route::post('/games/articles/{session}/revision', [ArticleGameController::class, 'revision'])
        ->middleware('throttle:10,1')->name('games.articles.revision');
});

Route::get('/get-class-levels', [ClassController::class, 'levels']);
Route::get('/get-classes/{level}', [ClassController::class, 'classes']);
Route::post('/register-user', [App\Http\Controllers\ClassController::class, 'registerUser']);

Route::get('/get-events', [App\Http\Controllers\ClassController::class, 'getEvents']);

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Review routes
Route::post('/submit-review', [ReviewController::class, 'store'])->name('review.store');
Route::get('/get-approved-reviews', [ReviewController::class, 'getApprovedReviews'])->name('review.approved');

// Language switching routes
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');
Route::get('/api/current-locale', [LanguageController::class, 'getCurrentLocale'])->name('language.current');

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
], function () {
    Route::get('registration/{id}/send-email', [\App\Http\Controllers\Admin\RegistrationCrudController::class, 'sendEmail']);
    Route::post('registration/{id}/process-email', [\App\Http\Controllers\Admin\RegistrationCrudController::class, 'processEmail']);
});
Route::get('/qr-code-image', [QrCodeController::class, 'generate'])->name('qr.download');

Route::get('/community/register', function() {
    return view('community.register');
})->name('community.register');

Route::post('/community/register', [CommunityMemberController::class, 'register'])->name('community.register.submit');
