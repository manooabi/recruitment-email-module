<?php

namespace App\Jobs;

use App\Mail\CandidateEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;
    public $subject;
    public $body;
    public $ccEmails;
    public $attachmentPath;
    /**
     * Create a new job instance.
     */
    public function __construct($email, $subject, $body, $ccEmails = [], $attachmentPath = null)
    {
        //
        $this->email = $email;
        $this->subject = $subject;
        $this->body = $body;
        $this->ccEmails = $ccEmails;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
{
    Mail::to($this->email)
        ->cc($this->ccEmails)
        ->send(new CandidateEmail($this->subject, $this->body, $this->attachmentPath));

    //  update candidate email status in DB
    \App\Models\CandidateEmail::where('email', $this->email)
        ->update(['status' => 'sent']);
}
}
