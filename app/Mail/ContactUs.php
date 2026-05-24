<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUs extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;
    public $language;

     public function __construct($contact, $language = 'de')
    {
        $this->contact = $contact;
        // $this->language = $language ?? 'de';
        $this->language = 'de';
    }

    public function build()
    {
        return $this->subject(trans('emails.contact_us.subject', [], $this->language))
                    ->view('Layouts::emails.contact-us.contact-us-form')
                    ->with([
                        'contact' => $this->contact,
                        'language' => $this->language
                    ]);
    }
}