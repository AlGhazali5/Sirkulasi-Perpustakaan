<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'isbn',
        'author',
        'category_id',
        'description',
        'published_year',
        'publisher',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    public function loans(): HasManyThrough
    {
        return $this->hasManyThrough(Loan::class, BookCopy::class);
    }

    public function availableCopies(): HasMany
    {
        return $this->hasMany(BookCopy::class)->where('status', 'tersedia');
    }

    public function getTotalCopiesAttribute(): int
    {
        return $this->copies()->count();
    }

    public function getAvailableCopiesCountAttribute(): int
    {
        return $this->copies()->where('status', 'tersedia')->count();
    }
}
