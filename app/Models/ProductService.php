<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Support\Str;

use Helper;

class ProductService extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'name', 'product_id', 'slug', 'image', 'summary', 'description', 'price', 'old_price', 'status'
    ];

    public function getPrice()
    {
        $currency = Helper::getCurrency();
        return $currency['sign'].$this->price;
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {

            $model->slug = $model->createSlug($model->name);

            $model->save();
        });
    }

    private function createSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }
}
