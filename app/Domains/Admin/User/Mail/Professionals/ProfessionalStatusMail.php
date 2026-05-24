<?php

namespace App\Domains\Admin\User\Mail\Professionals;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProfessionalStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $status;     // approved | rejected | declined
    public $language;

    public function __construct($user, string $status)
    {
        $this->user = $user;
        $this->status = $status;
        $this->language = $user['language'] ?? 'en';


    }

    public function build()
    {
        // Translation key based on status
        $key = match ($this->status) {
            '1' => 'user_account_approved_professional',
            '0' => 'user_account_decline_professional',
            default => 'user_account_approved_professional',
        };

        // Dynamic subject and view
        return $this->markdown('Layouts::emails.professionals.professional_status', [
                'user' => $this->user,
                'language' => $this->language,
                'status' => $this->status,
                'key' => $key,
            ])
            ->subject(trans("emails.{$key}.subject", [], $this->language));
    }
}
