<?php

namespace App\Domains\Core\FavoritePlace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\FavoritePlace\Models\FavoritePlaceTranslation;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;

class FavoritePlace extends Model
{
    use  SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid'
    ];
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(FavoritePlace $model) {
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
        return $this->hasMany(FavoritePlaceTranslation::class);
    }

    public function translation()
    {
        $locale = app()->getLocale();
        return $this->hasOne(FavoritePlaceTranslation::class)->where('locale', $locale);
    }
    
    public function getNameAttribute()
    {
        return $this->translation()?->name;
    }

}
