<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

use Helper;

class Product extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name', 'slug', 'short_description', 'description', 'sku', 'image', 'hover_image', 'product_type', 'affiliate_link', 'licence_name', 'licence_key', 'file_type', 'link', 'file', 'price', 'old_price', 'tax_id', 'is_tax_included', 'brand_id', 'color_id', 'vendor_id', 'group_id', 'is_featured', 'is_sample', 'is_sale', 'is_new', 'is_hot', 'is_best_sell', 'is_variant', 'stock', 'min_quantity', 'threshold', 'total_sales', 'length', 'width', 'height', 'weight', 'tags', 'seo_title', 'seo_description', 'seo_keywords', 'purchase_note', 'average_rating', 'review_count', 'status'
    ];

    protected $appends = ['average_rating', 'total_rating', 'average_rating_floor', 'average_rating_percentage'];


    public function getAverageRatingAttribute()
    {
        return round($this->ratings->where('status',1)->avg('rating'), 2);
    }

    public function getTotalRatingAttribute()
    {
        return $this->ratings->where('status',1)->count();
    }

    public function getAverageRatingFloorAttribute()
    {
        return floor($this->ratings->where('status',1)->avg('rating'));
    }

    
    public function getAverageRatingPercentageAttribute()
    {
        //return round((($this->ratings->where('status',1)->avg('rating')) / 5 ) * 100, 2);
        return round((($this->ratings->where('status',1)->avg('rating')) / 5 ) * 100);
    }

    public function categories()
    {
        return $this->hasMany('App\Models\ProductCategory');
    }

    public function image()
    {
        return $this->hasOne('App\Models\ProductImage');
    }

    public function images()
    {
        return $this->hasMany('App\Models\ProductImage');
    }

    public function attributes()
    {
        return $this->hasMany('App\Models\ProductAttribute');
    }

    public function attribute()
    {
        return $this->hasOne('App\Models\ProductAttribute');
    }
    
    public function ratings()
    {
        return $this->hasMany('App\Models\Rating');
    }


    public function services()
    {
        return $this->hasMany('App\Models\ProductService');
    }

    public function addons()
    {
        return $this->hasMany('App\Models\ProductAddon');
    }

    public function specifications()
    {
        return $this->hasMany('App\Models\ProductSpecification');
    }

    public function getPrice()
    {
        $currency = Helper::getCurrency();

        $attributes = $this->attributes()->get();
        if (count($attributes) > 0 && $this->is_variant) {
            
            //print_r($attributes); die;
            $priceArray = [];
            foreach($attributes as $attribute){
                $priceArray[] = $attribute->price;
            }
            $min = min($priceArray);
            $max = max($priceArray);
            $min = Helper::priceFormat($min);
            $max = Helper::priceFormat($max);
            if($min != $max){
                return $currency['sign'].$min.' - '.$currency['sign'].$max;
            }else{
                return $currency['sign'].$min;
            }

        }else{
            return $currency['sign'].Helper::priceFormat($this->price);
        }
    }

    public function getPriceNumeric()
    {

        $attributes = $this->attributes()->get();
        if (count($attributes) > 0 && $this->is_variant) {
            
            //print_r($attributes); die;
            $priceArray = [];
            foreach($attributes as $attribute){
                $priceArray[] = $attribute->price;
            }
            $min = min($priceArray);
            $max = max($priceArray);
            $min = Helper::numberFormat($min);
            $max = Helper::numberFormat($max);
            if($min != $max){
                return $min.' - '.$max;
            }else{
                return $min;
            }

        }else{
            return $this->price;
        }
    }

    public function getOldPrice()
    {
        $currency = Helper::getCurrency();
        $attributes = $this->attributes()->get();
        if (count($attributes) > 0 && $this->is_variant) {
            
            //print_r($attributes); die;
            $priceArray = [];
            foreach($attributes as $attribute){
                if($attribute->old_price){
                    $priceArray[] = $attribute->old_price;
                }
            }
            if(count($priceArray) > 0){
                $min = min($priceArray);
                $max = max($priceArray);
                $min = Helper::priceFormat($min);
                $max = Helper::priceFormat($max);
                if($min != $max){
                    return $currency['sign'].$min.' - '.$currency['sign'].$max;
                }else{
                    return $currency['sign'].$min;
                }
            }

        }else{
            if($this->old_price){
                return $currency['sign'].Helper::priceFormat($this->old_price);
            }
        }
    }

    public function getPercentageDiscount()
    {

        $attributes = $this->attributes()->get();
        if (count($attributes) > 0 && $this->is_variant) {
            
        }else{
            if($this->old_price){
                return round(100 - ($this->price/$this->old_price) * 100). '% off';
            }
        }
    }

    //protected $dateFormat = 'U';
    //const UPDATED_AT = null;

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