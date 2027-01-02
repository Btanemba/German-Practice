<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventCrudController;
use App\Http\Controllers\Admin\SubscriberCrudController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\HangoutCrudController;
use App\Http\Controllers\Admin\ClassScheduleCrudController;
use App\Http\Controllers\Admin\RegistrationCrudController;
use App\Http\Controllers\Admin\PracticeMaterialCrudController;
use App\Http\Controllers\Admin\ReviewCrudController;
use App\Http\Controllers\Admin\JobListingCrudController;
use App\Http\Controllers\Admin\JobApplicationCrudController;
use App\Http\Controllers\Admin\ArticleCategoryCrudController;
use App\Http\Controllers\Admin\ArticleWordCrudController;
use App\Http\Controllers\Admin\ArticleGameSessionCrudController;

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
], function () {
    // CRUD routes
    Route::crud('event', EventCrudController::class);
    Route::crud('subscriber', SubscriberCrudController::class);
    Route::crud('hangout', HangoutCrudController::class);
    Route::crud('class-schedule', ClassScheduleCrudController::class);
    Route::crud('registration', RegistrationCrudController::class);
    Route::crud('practice-material', PracticeMaterialCrudController::class);
    Route::crud('review', ReviewCrudController::class);
    Route::crud('job-listing', JobListingCrudController::class);
    Route::get('job-application/{jobApplication}/cv', [JobApplicationCrudController::class, 'downloadCv'])->name('admin.job-application.cv');
    Route::patch('job-application/{jobApplication}/status', [JobApplicationCrudController::class, 'updateStatus'])->name('admin.job-application.status');
    Route::post('job-application/{jobApplication}/interview', [JobApplicationCrudController::class, 'scheduleInterview'])->name('admin.job-application.interview');
    Route::crud('job-application', JobApplicationCrudController::class);

    // Newsletter routes
    Route::get('newsletter', [NewsletterController::class, 'showForm'])->name('admin.newsletter.form');
    Route::post('newsletter/send', [NewsletterController::class, 'send'])->name('admin.newsletter.send');

   // Bulk email routes
Route::get('registration/bulk-email-event', [RegistrationCrudController::class, 'bulkEmailEventForm']);
Route::post('registration/bulk-email-event', [RegistrationCrudController::class, 'processBulkEmailEvent']);
Route::get('registration/bulk-email-class', [RegistrationCrudController::class, 'bulkEmailClassForm']);
Route::post('registration/bulk-email-class', [RegistrationCrudController::class, 'processBulkEmailClass']);

 Route::get('registration/export-event-form', [RegistrationCrudController::class, 'exportEventRegistrationsForm']);
    Route::post('registration/export-event', [RegistrationCrudController::class, 'exportEventRegistrations']);
    Route::get('registration/export-class-form', [RegistrationCrudController::class, 'exportClassRegistrationsForm']);
    Route::post('registration/export-class', [RegistrationCrudController::class, 'exportClassRegistrations']);

    Route::crud('community-member', \App\Http\Controllers\Admin\CommunityMemberCrudController::class);
    Route::crud('article-category', ArticleCategoryCrudController::class);
    Route::get('article-word/import', [ArticleWordCrudController::class, 'importForm'])->name('admin.article-word.import.form');
    Route::post('article-word/import', [ArticleWordCrudController::class, 'import'])->name('admin.article-word.import');
    Route::get('article-word/template', [ArticleWordCrudController::class, 'template'])->name('admin.article-word.template');
    Route::get('article-word/export', [ArticleWordCrudController::class, 'export'])->name('admin.article-word.export');
    Route::crud('article-word', ArticleWordCrudController::class);
    Route::crud('article-game-session', ArticleGameSessionCrudController::class);
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */

