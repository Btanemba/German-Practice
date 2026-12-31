<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Mail\Mailable;

class JobApplicationNotification extends Mailable
{
    public function __construct(public JobApplication $application)
    {
    }

    public function build()
    {
        return $this->subject('New job application')
            ->view('emails.job-application-notification');
    }
}
