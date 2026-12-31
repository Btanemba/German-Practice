<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Mail\Mailable;

class JobApplicationReceived extends Mailable
{
    public function __construct(public JobApplication $application)
    {
    }

    public function build()
    {
        return $this->subject(__('messages.jobs_confirmation_subject'))
            ->replyTo(config('mail.job_application_notification_address'))
            ->view('emails.job-application-received');
    }
}
