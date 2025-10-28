<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'color',
    ];

    /**
     * Relation avec les articles
     */
    public function articles()
    {
        return $this->belongsToMany(Article::class);
    }
}
