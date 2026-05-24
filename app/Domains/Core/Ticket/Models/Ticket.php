<?php

namespace App\Domains\Core\Ticket\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'uuid',
        'ticket_number',
        'user_id',
        'created_date',
        'closed_date',
        'status',
    ];
    protected $casts = [
        'closed_date' => 'datetime',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function (Ticket $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function ticketMessages()
    {
        return $this->hasMany(TicketMessage::class)->with('user');
    }

    public function firstMessage()
    {
        return $this->hasOne(TicketMessage::class, 'ticket_id', 'id')->orderBy('id', 'asc');
    }
}