<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderShipping extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'first_name', 'last_name', 'company_name', 'email', 'country_code', 'phone', 'apartment', 'street', 'city', 'state', 'country', 'postal'
    ];
    
}
