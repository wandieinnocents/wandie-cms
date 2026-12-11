<?php

namespace App\Mail;

use App\Models\PlatformSignup;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Tells platform admins that a self-service sign-up waits for their approval. */
class SignupAwaitingApproval extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PlatformSignup $signup, public string $reviewUrl) {}

    public function build()
    {
        return $this->subject("New sign-up to approve: {$this->signup->name}")
            ->markdown('emails.signup_awaiting_approval');
    }
}
