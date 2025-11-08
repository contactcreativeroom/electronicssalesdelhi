<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'title', 'blog_category_id', 'short_description', 'description', 'seo_title', 'seo_description', 'seo_keywords', 'status'
    ];


    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {

            $model->slug = $model->createSlug($model->title);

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
