<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CategoryPost extends Model
{
    protected $table = 'category_posts';

    protected $fillable = ['name', 'slug'];

    /**
     * Boot function to auto-generate slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * CategoryPost has many Posts
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'category_post_id');
    }
}
