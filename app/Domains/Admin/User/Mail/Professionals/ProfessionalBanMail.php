<?php

namespace App\Domains\Admin\User\Mail\Professionals;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProfessionalBanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $language;
    public $isBanned;

    /**
     * Create a new message instance.
     */
    public function __construct($user, bool $isBanned)
    {
        $this->user = $user;
        $this->isBanned = $isBanned;
        $this->language = $user['language'] ?? 'en';
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $key = $this->isBanned
            ? 'user_account_ban_professional'
            : 'user_account_unban_professional';

        return $this->markdown('Layouts::emails.professionals.professional_profile_ban', [
                'user' => $this->user,
                'language' => $this->language,
                'isBanned' => $this->isBanned,
                'key' => $key,
            ])
            ->subject(trans("emails.{$key}.subject", [], $this->language));
    }
}
