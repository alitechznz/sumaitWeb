<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Download extends Model
{
    protected $fillable = ['title','slug','category','file_path'];

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) {
                $m->slug = Str::slug($m->title);
            }
        });
    }
}
