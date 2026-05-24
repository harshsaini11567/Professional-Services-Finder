<?php

namespace App\Domains\Core\Plan\Models;

use Illuminate\Database\Eloquent\Model;

class PlanTranslation extends Model
{
    protected $fillable = [
        'plan_id',
        'locale',
        'name',
        'description',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
