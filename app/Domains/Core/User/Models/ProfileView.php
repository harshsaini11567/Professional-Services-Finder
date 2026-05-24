<?php

namespace App\Domains\Core\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfileView extends Model
{
    use HasFactory, Notifiable;
    

    protected $fillable = [
        'customer_id',
        'professional_id', 
        'ip_address',
    ];
}
