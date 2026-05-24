<?php

namespace App\Domains\Core\User\Models;

use App\Domains\Api\Auth\Emails\SendResetPasswordOtpMail;
use App\Domains\Core\FavoritePlace\Models\FavoritePlace;
use App\Domains\Core\Role\Models\Role;
use App\Domains\Core\Service\Models\ServiceCategory;
use App\Domains\Core\User\Models\Review;
use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use App\Domains\Core\CityStateCountry\Models\City;
use App\Domains\Core\CityStateCountry\Models\Country;
use App\Domains\Core\CityStateCountry\Models\State;
use App\Domains\Core\Review\Models\RatingReview;
use App\Domains\Core\User\Models\ProfessionalAvailability;
use App\Domains\Core\Conversation\Models\Conversation;
use App\Domains\Core\Subscription\Models\UserSubscription;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'email',
        'password',
        'country_code',
        'phone',
        'phone_varified',
        'service_id',
        'is_approved',
        'login_type',
        'social_user_id',
        'device_token',
        'status',
        'experience',
        'is_ban',
        'language',
        'gender',
        'about',
        'price',
        'price_type',
        'country_id',
        'city_id',
        'state_id',
        'contact_reveal',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot ()
    {
        parent::boot();
        static::creating(function(User $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function sendPasswordResetOtpNotification($user, $token, $subject, $expiretime)
    {
        Mail::to($user->email)->send(new SendResetPasswordOtpMail($user, $token, $subject, $expiretime));
    }

    // Get identifier
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Return any custom claims (can be empty)
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function getIsSuperAdminAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.super_admin'))->exists();
    }

    public function getIsProfessionalAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.professional'))->exists();
    }

    public function getIsCustomerAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.customer'))->exists();
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function profileImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'user_profile');
    }

    public function getProfileImageUrlAttribute()
    {
        if ($this->profileImage) {
            return $this->profileImage->file_url;
        }
        return "";
    }

    public function favoritePlaces()
    {
        return $this->belongsToMany(FavoritePlace::class, 'favorite_place_user', 'user_id', 'favorite_place_id');
    }

    public function serviceCategories(){
        return $this->belongsToMany(ServiceCategory::class, 'service_category_user', 'user_id', 'service_category_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function portfolios()
    {
        return $this->morphMany(Uploads::class, 'uploadsable')->where('type', 'user_portfolio');
    }

    // public function getPortfolioUrlAttribute()
    // {
    //     return $this->portfolios->map(fn($p) => $p->file_url)->toArray();
    // }

    public function favorites()
    {
        return $this->belongsToMany(User::class, 'favorites', 'user_id', 'favorite_user_id');
    }

    public function ratings()
    {
        // return $this->hasMany(RatingReview::class, 'rateable_id')->where('rateable_type', User::class);
    }

    // Reviews
    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function receivedReviews()
    {
        return $this->hasMany(Review::class, 'reviewed_id')
        ->whereHas('reviewer', function($q) {
                    $q->whereNull('deleted_at');   // reviewer is NOT deleted
                });
    }

    // Customer's favorites
    public function favoriteProfessional()
    {
        return $this->belongsToMany(User::class, 'professional_favorites', 'customer_id', 'professional_id')->withTimestamps();
    }

    // Professional who are favorited by customers
    public function favoritedByCustomers()
    {
        return $this->belongsToMany(User::class, 'professional_favorites', 'professional_id', 'customer_id')->withTimestamps();
    }

    // Conversation
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants');
    }
    
    // Professional Availability
    public function professionalAvailability()
    {
        return $this->hasOne(ProfessionalAvailability::class, 'user_id');
    }

    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class, 'user_id')
            ->where('end_date', '>', now())
            ->latestOfMany();
    }

    public function getDetails() 
    { 
        return
        [ 
            'uuid' => $this->uuid, 'name' => $this->name, 'email' => $this->email,
            'country_code'=> $this->country_code, 'phone' => $this->phone, 'about' => $this->about,
            'experience' => $this->experience, 'price' => $this->price, 'price_type' => $this->price_type,
            'country_id' => $this->country_id, 'state_id' => $this->state_id, 'city_id' => $this->city_id,
            'is_approved' => $this->is_approved, 'is_ban' => $this->is_ban, 'status' => $this->status, 'language' => $this->language, 
        ];
    }

}
