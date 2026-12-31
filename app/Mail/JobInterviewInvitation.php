<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Mail\Mailable;

class JobInterviewInvitation extends Mailable
{
    public function __construct(public JobApplication $application)
    {
    }

    public function build()
    {
        return $this->subject('Your Sprachraum interview')
            ->replyTo(config('mail.job_application_notification_address'))
            ->view('emails.job-interview-invitation');
    }
}
