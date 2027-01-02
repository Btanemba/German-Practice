<?php

namespace App\Http\Controllers\Admin;

use App\Models\ArticleCategory;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class ArticleCategoryCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(ArticleCategory::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/article-category');
        CRUD::setEntityNameStrings('article category', 'article categories');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn(['name' => 'name', 'label' => 'Name']);
        CRUD::addColumn(['name' => 'description', 'label' => 'Description', 'limit' => 80]);
        CRUD::addColumn(['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean']);
    }

    protected function setupCreateOperation()
    {
        CRUD::field('name')->type('text')->validationRules('required|min:2|unique:article_categories,name')->label('Name');
        CRUD::field('description')->type('textarea')->label('Description');
        CRUD::field('is_active')->type('checkbox')->label('Active')->default(true);
    }

    protected function setupUpdateOperation()
    {
        CRUD::field('name')->type('text')->validationRules('required|min:2|unique:article_categories,name,' . CRUD::getCurrentEntryId())->label('Name');
        CRUD::field('description')->type('textarea')->label('Description');
        CRUD::field('is_active')->type('checkbox')->label('Active');
    }
}
