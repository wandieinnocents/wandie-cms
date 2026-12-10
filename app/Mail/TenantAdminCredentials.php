<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Sign-in details for a site's administrator (new site, or a password reset by the platform). */
class TenantAdminCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $siteName,
        public string $loginUrl,
        public string $email,
        public string $password,
        public bool $isReset = false,
    ) {}

    public function build()
    {
        return $this->subject($this->isReset
                ? "Your new password for {$this->siteName}"
                : "Your {$this->siteName} site is ready")
            ->markdown('emails.tenant_admin_credentials');
    }
}
