<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    /**
     * Category has many Documents
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Category has many Posts
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
