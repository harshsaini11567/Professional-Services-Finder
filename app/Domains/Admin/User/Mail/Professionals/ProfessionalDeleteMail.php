<?php

namespace App\Domains\Admin\User\Mail\Professionals;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProfessionalDeleteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $language;

    /**
     * Create a new message instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
        $this->language = $user['language'] ?? 'en';
    }

    /**
     * Build the message.
     */
    public function build()
    {
            return $this->markdown('Layouts::emails.professionals.professional_profile_delete', [
                'user' => $this->user,
                'language' => $this->language,
            ])->subject(trans('emails.user_account_deleted_professional.subject', [], $this->language));
    }
}
