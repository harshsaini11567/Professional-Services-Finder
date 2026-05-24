<?php

use App\Domains\Admin\Ticket\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::resource('ticket-users', TicketController::class);
Route::get('tickets/{ticket_number}/replies', [TicketController::class, 'show'])->name('tickets.show');
Route::post('tickets/{uuid}/reply', [TicketController::class, 'ticketReply'])->name('tickets.reply');

Route::post('ticket/change-status', [TicketController::class, "changeStatus"])->name('ticket.status');