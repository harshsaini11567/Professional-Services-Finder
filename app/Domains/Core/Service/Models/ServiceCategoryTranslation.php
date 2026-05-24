<?php

namespace App\Domains\Core\Service\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceCategoryTranslation extends Model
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
        'name','locale'
    ];

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function serviceCategoryImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'service_category_image');
    }

    public function getServiceCategoryImageUrlAttribute()
    {
        if ($this->serviceCategoryImage) {
            return $this->serviceCategoryImage->file_url;
        }
        return "";
    }

    public function serviceCategory()
    {
        return $this->belongsTo(ServiceCategory::class);
    }
}
