<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    use CrudTrait;

    public const SALARY_CURRENCIES = [
        'NGN' => 'Nigerian naira (NGN)',
        'EUR' => 'Euro (EUR)',
    ];

    protected $fillable = ['title', 'description', 'location', 'employment_type','requirements','salary','salary_currency','application_deadline'];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
