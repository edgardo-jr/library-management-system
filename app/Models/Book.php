<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /** The loan that is still open (not returned yet), if any. */
    public function activeBorrowing()
    {
        return $this->hasOne(Borrowing::class)->whereNull('returned_at');
    }

    public function isAvailable(): bool
    {
        return $this->activeBorrowing === null;
    }

    /** Search by title OR author (grouped so it does not break other filters). */
    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('author', 'like', "%{$term}%");
        });
    }
}
