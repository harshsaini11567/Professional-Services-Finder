<?php

namespace App\Domains\Core\Faq\Models;

use Illuminate\Database\Eloquent\Model;

class FaqTranslation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'locale', 'question', 'answer'
    ];

    public function faq()
    {
        return $this->belongsTo(Faq::class);
    }
}
