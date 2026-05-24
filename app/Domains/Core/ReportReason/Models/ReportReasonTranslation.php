<?php

namespace App\Domains\Core\ReportReason\Models;

use Illuminate\Database\Eloquent\Model;

class ReportReasonTranslation extends Model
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
        'title','locale'
    ];

    public function reportReason()
    {
        return $this->belongsTo(ReportReason::class);
    }
}
