<?php

namespace App\Domains\Core\Offer\Models;

use Illuminate\Database\Eloquent\Model;

use App\Domains\Core\Upload\Models\Uploads;
use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'status',
        'start_date',
        'end_date',
        'speciality_ids',
        'discount',
        'discount_type',
        'upload_id',
    ];

    protected $casts = [
        'speciality_ids' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Direct belongsTo relationship to uploads
    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }
}
