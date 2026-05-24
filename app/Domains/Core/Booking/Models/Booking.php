<?php

namespace App\Domains\Core\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bookings';

    protected $fillable = [
        'uuid',
        'customer_id',
        'professional_id',
        'type',
        'booking_date',
        'time_slot',
        'professional_data',
        'status',
    ];

    protected $casts = [
        'professional_data' => 'array',
        'booking_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Booking $model) {
            $model->uuid = Str::uuid();
        });
    }


    // Relationships
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function professional()
    {
        return $this->belongsTo(User::class, 'professional_id');
    }
}