<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Faculty extends Model
{
    protected $fillable = ['name', 'slug', 'about'];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) {
                $m->slug = Str::slug($m->name);
            }
        });
    }
}
