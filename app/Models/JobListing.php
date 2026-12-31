<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    use CrudTrait;

    protected $fillable = ['title', 'description', 'location', 'employment_type','requirements','salary','application_deadline'];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
