<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\JobListingRequest;
use App\Models\JobListing;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class JobListingCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(JobListing::class);
        CRUD::setRoute(config('backpack.base.route_prefix', 'admin').'/job-listing');
        CRUD::setEntityNameStrings('job listing', 'job listings');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.job-listings.list');
        CRUD::addColumn(['name' => 'title', 'label' => 'Title', 'type' => 'text']);
        CRUD::addColumn(['name' => 'location', 'label' => 'Location', 'type' => 'text']);
        CRUD::addColumn(['name' => 'employment_type', 'label' => 'Employment type', 'type' => 'text']);
        CRUD::addColumn(['name' => 'created_at', 'label' => 'Created', 'type' => 'datetime']);
    }

    protected function setupCreateOperation()
    {
        CRUD::setCreateView('admin.job-listings.form');
        CRUD::setValidation(JobListingRequest::class);
        CRUD::addField(['name' => 'title', 'label' => 'Title', 'type' => 'text']);
        CRUD::addField(['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'attributes' => ['rows' => 8]]);
        CRUD::addField(['name' => 'requirements', 'label' => 'Requirements', 'type' => 'textarea', 'attributes' => ['rows' => 8, 'maxlength' => 10000]]);
        CRUD::addField(['name' => 'location', 'label' => 'Location', 'type' => 'text', 'wrapper' => ['class' => 'form-group col-md-6']]);
        CRUD::addField(['name' => 'employment_type', 'label' => 'Employment type', 'type' => 'text', 'hint' => 'For example: full-time or part-time.', 'wrapper' => ['class' => 'form-group col-md-6']]);
        CRUD::addField(['name' => 'salary', 'label' => 'Salary', 'type' => 'text', 'hint' => 'Enter the amount or range without the currency when selecting one.', 'wrapper' => ['class' => 'form-group col-md-6']]);
        CRUD::addField([
            'name' => 'salary_currency',
            'label' => 'Currency',
            'type' => 'select_from_array',
            'options' => JobListing::SALARY_CURRENCIES,
            'allows_null' => true,
            'wrapper' => ['class' => 'form-group col-md-6'],
        ]);
        CRUD::addField(['name' => 'application_deadline', 'label' => 'Application deadline', 'type' => 'date', 'wrapper' => ['class' => 'form-group col-md-6']]);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
        CRUD::setEditView('admin.job-listings.form');
    }
}
