<?php

namespace App\Domains\Core\CityStateCountry\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\FavoritePlace\Models\FavoritePlaceTranslation;
use Illuminate\Support\Str;

class City extends Model
{    
    protected $fillable = [
        'state_id',
        'country_id',
        'title',
        'status'
    ];

    public function country()
    {
          return $this->belongsTo(Country::class);
    }

    public function state()
    {
          return $this->belongsTo(State::class);
    }
}
