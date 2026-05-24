<?php

namespace App\Domains\Core\FavoritePlace\Models;

use Illuminate\Database\Eloquent\Model;

class FavoritePlaceTranslation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'locale', 'name'
    ];

    public function favoritePlace()
    {
        return $this->belongsTo(FavoritePlace::class);
    }
}
