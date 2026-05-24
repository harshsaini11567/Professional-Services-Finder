<?php

namespace App\Domains\Core\Scrapped\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class Scrapped extends Model
{
    use  SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'email',
        'address',
        'rating',
        'phone',
        'category_id',
        'city',
        'status',
        'user_type',
        'is_mail_sent',
        'is_mail_opened',
        'is_clicked_on_ios_link',
        'is_clicked_on_android_link',
        'is_downloaded_app',
        'is_onboard_user'
    ];
    
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(Scrapped $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function category(){
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
