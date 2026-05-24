<?php

namespace App\Domains\Core\CityStateCountry\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
      protected $fillable = [
        'shortName',
        'name',
        'phonecode',
        'status'
      ];

      public function state()
      {
          return $this->hasMany(State::class);
      }

}
