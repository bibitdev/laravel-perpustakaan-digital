<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'pages',
        'language',
        'cover_image',
        'pdf_file',
        'category_id',
        'views_count',
        'rating',
        'rating_count',
        'is_featured',
        'is_active',
        'featured_until'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'featured_until' => 'datetime',
        'publication_year' => 'integer',
        'pages' => 'integer',
        'views_count' => 'integer',
        'rating_count' => 'integer',
        'rating' => 'decimal:2'
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(BookView::class);
    }

    // Accessors
    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image && Storage::disk('public')->exists($this->cover_image)) {
            return Storage::disk('public')->url($this->cover_image);
        }
        return asset('images/default-book-cover.png');
    }

    public function getPdfFileUrlAttribute()
    {
        if ($this->pdf_file && Storage::disk('public')->exists($this->pdf_file)) {
            return Storage::disk('public')->url($this->pdf_file);
        }
        return null;
    }

    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating, 1);
    }

    public function getReadingTimeAttribute()
    {
        // Estimasi 250 kata per menit, 300 kata per halaman
        if ($this->pages) {
            $minutes = ($this->pages * 300) / 250;
            $hours = floor($minutes / 60);
            $mins = $minutes % 60;

            if ($hours > 0) {
                return $hours . 'j ' . round($mins) . 'm';
            }
            return round($minutes) . ' menit';
        }
        return 'Tidak diketahui';
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)
                    ->where(function($q) {
                        $q->whereNull('featured_until')
                          ->orWhere('featured_until', '>', now());
                    });
    }

    public function scopePopular($query, $limit = 10)
    {
        return $query->orderBy('views_count', 'desc')->limit($limit);
    }

    public function scopeLatest($query, $limit = 10)
    {
        return $query->latest()->limit($limit);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('author', 'LIKE', "%{$search}%")
              ->orWhereHas('category', function($query) use ($search) {
                  $query->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    // Methods
    public function incrementViews($ipAddress = null, $userAgent = null)
    {
        $ipAddress = $ipAddress ?? request()->ip();
        $userAgent = $userAgent ?? request()->userAgent();

        // Check if this IP has viewed this book in the last hour
        $recentView = $this->views()
            ->where('ip_address', $ipAddress)
            ->where('viewed_at', '>', now()->subHour())
            ->exists();

        if (!$recentView) {
            // Create new view record
            $this->views()->create([
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'viewed_at' => now()
            ]);

            // Increment views count
            $this->increment('views_count');
        }
    }

    public function updateRating($rating, $increment = true)
    {
        if ($increment) {
            $this->rating_count++;
            $this->rating = (($this->rating * ($this->rating_count - 1)) + $rating) / $this->rating_count;
        } else {
            // Recalculate from all ratings if needed
            $this->rating = $rating;
        }
        $this->save();
    }
}
