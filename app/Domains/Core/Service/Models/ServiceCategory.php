<?php

namespace App\Domains\Core\Service\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;

class ServiceCategory extends Model
{
    use SoftDeletes;

    protected $table = 'service_categories';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'uuid',
        'is_featured',
        'status'
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(ServiceCategory $model) {
            $model->uuid = Str::uuid();
        });

        static::deleting(function ($model) {
            // For soft-delete: deletes translation rows (or marks deleted if using SoftDeletes trait)
            $model->translations()->delete();
        });

    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'service_category_user',
            'service_category_id',
            'user_id'
        );
    }

    public function translations()
    {
        return $this->hasMany(ServiceCategoryTranslation::class);
    }

    public function translation()
    {
        $locale = app()->getLocale();
        return $this->hasOne(ServiceCategoryTranslation::class)->where('locale', $locale);
    }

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
}
