<?php

namespace App\Domains\Core\ReportReason\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReportReason extends Model
{

    protected $table = 'report_reasons';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'uuid',
    ];

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(ReportReason $model) {
            $model->uuid = Str::uuid();
        });

        static::deleting(function ($model) {
            // For soft-delete: deletes translation rows (or marks deleted if using SoftDeletes trait)
            $model->translations()->delete();
        });

    }

    public function translations()
    {
        return $this->hasMany(ReportReasonTranslation::class);
    }

    public function translation()
    {
        $locale = app()->getLocale();
        return $this->hasOne(ReportReasonTranslation::class)->where('locale', $locale);
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }
}
