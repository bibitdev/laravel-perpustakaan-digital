<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    public function activebooks(): HasMany
    {
        return $this->hasMany(Book::class)->where('is_active', true);
    }

    // Accessors
    public function getBooksCountAttribute()
    {
        return $this->books()->where('is_active', true)->count();
    }

    // Mutators
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithBooksCount($query)
    {
        return $query->withCount(['books' => function ($query) {
            $query->where('is_active', true);
        }]);
    }
}

