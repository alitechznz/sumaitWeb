<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'first_name','last_name','slug','title','position','faculty_id',
        'email','phone','scholar_url','orcid','scopus_id','bio','meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }

    public function getFullNameAttribute()
    {
        return trim(($this->title ? $this->title . ' ' : '') . $this->first_name . ' ' . $this->last_name);
    }

    protected static function booted()
    {
        static::saving(function ($m) {
            if (!$m->slug) {
                $m->slug = Str::slug($m->first_name . '-' . $m->last_name);
            }
        });
    }
}
