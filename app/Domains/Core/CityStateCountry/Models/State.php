<?php

namespace App\Domains\Core\CityStateCountry\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{    
    protected $fillable = [
        'title',
        'country_id',
        'status'
      ];

      public function country()
      {
          return $this->belongsTo(Country::class);
      }

       public function city()
      {
          return $this->hasMany(City::class);
      }
}
