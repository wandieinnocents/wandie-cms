<?php

namespace App\Mail;

use App\Models\PlatformSignup;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Tells the person who signed up that their request was not approved. */
class SignupRejected extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PlatformSignup $signup) {}

    public function build()
    {
        return $this->subject("Your {$this->signup->name} site request")
            ->markdown('emails.signup_rejected');
    }
}
