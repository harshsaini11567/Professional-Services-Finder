<?php

namespace App\Domains\Core\User\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User; 

class ProfessionalAvailability extends Model
{
    use HasFactory;

    protected $table = 'professional_availabilities';

    protected $fillable = [
        'user_id',
        'available_days_slot',
    ];

    // Automatically cast available_days_slot to array when retrieved or saved
    protected $casts = [
        'available_days_slot' => 'array',
    ];

    /**
     * Get the user (professional) who owns this availability.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
