<?php

namespace App\Domains\Core\Ticket\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class TicketMessage extends Model
{
    use HasFactory;

    protected $table = 'ticket_messages';

    protected $fillable = [
        'uuid',
        'user_id',
        'ticket_id',
        'message',
        'message_type'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (TicketMessage $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}