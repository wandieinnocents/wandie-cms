<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Warns a site's Super Admins that API tokens expire soon, so the front-end using
 * them can be given a new token before it starts failing.
 *
 * @param  array<int, array{name: string, owner: string, expires_at: string}>  $tokens
 */
class ApiTokensExpiring extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $siteName, public array $tokens, public string $manageUrl) {}

    public function build()
    {
        $count = count($this->tokens);

        return $this->subject($count === 1
                ? "An API token for {$this->siteName} expires soon"
                : "{$count} API tokens for {$this->siteName} expire soon")
            ->markdown('emails.api_tokens_expiring');
    }
}
