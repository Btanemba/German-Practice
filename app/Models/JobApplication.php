<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    use CrudTrait;

    public const STATUSES = [
        'new' => 'New',
        'in_review' => 'In review',
        'interview' => 'Interview',
        'rejected' => 'Rejected',
        'hired' => 'Hired',
    ];

    protected $attributes = ['status' => 'new'];

    protected $fillable = ['job_listing_id', 'job_title', 'first_name', 'last_name', 'email', 'message', 'cv_path'];

    protected function casts(): array
    {
        return ['interview_at' => 'immutable_datetime'];
    }

    protected static function booted(): void
    {
        static::deleted(function (JobApplication $application) {
            if (! Storage::disk('local')->delete($application->cv_path)) {
                Log::error('Failed to delete CV for job application.', ['application_id' => $application->id]);
            }
        });
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }
}
