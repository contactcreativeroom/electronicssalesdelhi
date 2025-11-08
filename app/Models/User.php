<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Laravel\Sanctum\HasApiTokens;

use Laravel\Cashier\Billable;

class User extends Authenticatable implements CanResetPasswordContract, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, Billable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'country_code',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function cart()
    {
        return $this->hasMany('App\Models\Cart');
    }
    
    public function wishlist()
    {
        return $this->hasMany('App\Models\Wishlist');
    }
    public function coupon()
    {
        return $this->hasOne('App\Models\UserCoupon');
    }

    public function addresses()
    {
        return $this->hasMany('App\Models\UserAddress');
    }
    public function addressBilling()
    {
        return $this->hasOne('App\Models\UserAddress')->where('is_billing', 1);
    }

    public function addressShipping()
    {
        return $this->hasOne('App\Models\UserAddress')->where('is_shipping', 1);
    }

    public function orders()
    {
        return $this->hasMany('App\Models\Order');
    }

    public function enquiries()
    {
        return $this->hasMany('App\Models\Enquiry');
    }
}
