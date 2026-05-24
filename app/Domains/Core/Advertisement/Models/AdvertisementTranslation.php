<?php

namespace App\Domains\Core\Advertisement\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdvertisementTranslation extends Model
{
    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'name','locale',
    ];

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function advertisementImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'advertisement_image');
    }

    public function getAdvertisementImageUrlAttribute()
    {
        if ($this->advertisementImage) {
            return $this->advertisementImage->file_url;
        }
        return "";
    }

    public function advertisement()
    {
        return $this->belongsTo(Advertisement::class);
    }
}
