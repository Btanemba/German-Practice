<?php

namespace App\Http\Controllers\Admin;

use App\Models\ArticleGameSession;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class ArticleGameSessionCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(ArticleGameSession::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/article-game-session');
        CRUD::setEntityNameStrings('game session', 'game sessions');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn([
            'name' => 'user_id',
            'label' => 'Student',
            'type' => 'closure',
            'function' => fn ($entry) => $entry->user?->name
                ?? (trim("{$entry->guest_first_name} {$entry->guest_last_name}") ?: 'Guest'),
        ]);
        CRUD::addColumn([
            'name' => 'guest_email',
            'label' => 'Email',
            'type' => 'closure',
            'function' => fn ($entry) => $entry->user?->email ?? $entry->guest_email ?? '-',
        ]);
        CRUD::addColumn(['name' => 'level', 'label' => 'Level']);
        CRUD::addColumn([
            'name' => 'article_category_id',
            'label' => 'Category',
            'type' => 'closure',
            'function' => fn ($entry) => $entry->category?->name ?? 'All categories',
        ]);
        CRUD::addColumn(['name' => 'total_questions', 'label' => 'Questions']);
        CRUD::addColumn(['name' => 'correct_answers', 'label' => 'Correct']);
        CRUD::addColumn(['name' => 'wrong_answers', 'label' => 'Wrong']);
        CRUD::addColumn(['name' => 'score', 'label' => 'Score']);
        CRUD::addColumn(['name' => 'xp_earned', 'label' => 'XP']);
        CRUD::addColumn(['name' => 'status', 'label' => 'Status']);
        CRUD::addColumn(['name' => 'completed_at', 'label' => 'Date played', 'type' => 'datetime']);
    }
}
