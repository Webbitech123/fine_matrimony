<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\HasMany;


use Illuminate\Support\Facades\Cache;

use App\Models\Member;
use App\Models\Education;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'login_type',
        'phone',
        'name',
        'email',
        'state',
        'district',
        'town',
        'area',
        'address',
        'verification_code',
        'user_unique_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    /*protected $hidden = [
        'password',
        'remember_token',
    ];*/

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function education()
    {
        return $this->hasOne(Education::class);
    }

    public function career()
    {
        return $this->hasOne(Career::class);
    }


    public function spiritualBackground()
    {
        return $this->hasOne(SpiritualBackground::class, 'user_id', 'id');
    }

    public function physicalAttribute()
    {
        return $this->hasOne(PhysicalAttribute::class, 'user_id', 'id');
    }

    public function astrology()
    {
        return $this->hasOne(Astrology::class, 'user_id', 'id');
    }

    public function family()
    {
        return $this->hasOne(Family::class, 'user_id', 'id');
    }

    public function lifestyle()
    {
        return $this->hasOne(LifeStyle::class, 'user_id', 'id');
    }

    public function partner_preference()
    {
        return $this->hasOne(PartnerPreference::class, 'user_id', 'id');
    }

    public function isOnline()
    {
        return Cache::has('user-is-online-' . $this->id);
    }

    public function lastSeen()
    {
        return $this->last_seen_at ? $this->last_seen_at->format('d M Y, h:i A') : '';
    }

    public function address() {
        return $this->hasOne(Address::class)->where('type', 'permanent');
    }

    public function life_style() {
        return $this->hasOne(LifeStyle::class, 'user_id', 'id');
    }


    public function view_profiles(): HasMany
    {
        return $this->hasMany(ViewProfile::class, 'viewed_by');
    }


    public function viewed_by_profiles(): HasMany
    {
        return $this->hasMany(ViewProfile::class, 'user_id');
    }

    // In User.php model

    public function likedProfiles()
    {
        return $this->hasMany(LikedProfile::class, 'user_id');
    }



}
