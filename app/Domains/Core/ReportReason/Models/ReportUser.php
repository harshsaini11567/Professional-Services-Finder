<?php

namespace App\Domains\Core\ReportReason\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;

class ReportUser extends Model
{

    protected $table = 'report_users';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'blocker_id',
        'blocked_id',
        'reason_id',
        'description'
    ];

    public function blocker()
    {
        return $this->belongsTo(User::class, 'blocker_id');
    }

    public function blocked()
    {
        return $this->belongsTo(User::class, 'blocked_id');
    }

    public function reason()
    {
        return $this->belongsTo(ReportReason::class, 'reason_id');
    }
}
