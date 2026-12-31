<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobApplication;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Facades\Storage;

class JobApplicationCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(JobApplication::class);
        CRUD::setRoute(config('backpack.base.route_prefix', 'admin').'/job-application');
        CRUD::setEntityNameStrings('job application', 'job applications');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.job-applications.list');
        CRUD::addColumn(['name' => 'job_title', 'label' => 'Job', 'type' => 'text']);
        CRUD::addColumn(['name' => 'first_name', 'label' => 'First name', 'type' => 'text']);
        CRUD::addColumn(['name' => 'last_name', 'label' => 'Last name', 'type' => 'text']);
        CRUD::addColumn(['name' => 'email', 'label' => 'Email', 'type' => 'text', 'limit' => 255]);
        CRUD::addColumn(['name' => 'created_at', 'label' => 'Submitted', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'cv', 'label' => 'CV', 'type' => 'view', 'view' => 'admin.job-application-cv']);
    }

    protected function setupShowOperation()
    {
        CRUD::setShowView('admin.job-applications.show');
    }

    public function downloadCv(JobApplication $jobApplication)
    {
        $this->crud->hasAccessOrFail('show');
        $disk = Storage::disk('local');
        abort_unless($disk->exists($jobApplication->cv_path), 404);

        return $disk->download($jobApplication->cv_path, 'cv-'.$jobApplication->id.'.'.pathinfo($jobApplication->cv_path, PATHINFO_EXTENSION));
    }
}
