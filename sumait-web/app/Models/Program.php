<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = ['faculty_id', 'name', 'slug', 'award', 'overview', 'meta', 'is_active'];

    protected $casts = [
        'meta' => 'array',
        'is_active' => 'boolean',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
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
