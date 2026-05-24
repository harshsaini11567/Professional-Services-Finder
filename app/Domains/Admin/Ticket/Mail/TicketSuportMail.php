<?php

namespace App\Domains\Admin\Ticket\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TicketSuportMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $ticket, $authUser, $messageContent, $language;
    
    public function __construct($ticket, $authUser, $messageContent)
    {
        // dd($messageContent);
        $this->ticket = $ticket;
        $this->authUser = $authUser;
        $this->language = 'en';
        $this->messageContent = $messageContent;
    }

    public function build()
    {
        return $this->subject(trans('emails.ticket_support_form.subject'))
        ->with([
                'ticket'  => $this->ticket,
                'language' => $this->language,
                'authUser' => $this->authUser,
                'messageContent' => $this->messageContent,
            ])
        ->view('Layouts::emails.ticketUsers.ticket_user_support_mail');
    }
}
