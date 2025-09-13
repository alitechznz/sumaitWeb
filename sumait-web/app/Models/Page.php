<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'meta', 'is_published'];

    protected $casts = [
        'meta' => 'array',
        'is_published' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) {
                $m->slug = Str::slug($m->title);
            }
        });
    }
}
