<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'isbn',
        'copies'
    ];

    // `copies` is how many the library owns. What is on the shelf is that minus open loans.
    private const AVAILABLE_SQL = '(books.copies - (select count(*) from borrow_histories where borrow_histories.book_id = books.id and borrow_histories.return_date is null))';

    public function activeLoans()
    {
        return $this->hasMany(BorrowHistory::class)->active();
    }

    /** Lists should load withCount('activeLoans') to avoid a query per book. */
    public function getAvailableAttribute(): int
    {
        return max(0, (int) $this->copies - (int) ($this->active_loans_count ?? $this->activeLoans()->count()));
    }

    public function scopeInStock(Builder $query): void
    {
        $query->whereRaw(self::AVAILABLE_SQL.' > 0');
    }

    public function scopeOutOfStock(Builder $query): void
    {
        $query->whereRaw(self::AVAILABLE_SQL.' <= 0');
    }

    public function scopeLowStock(Builder $query): void
    {
        $query->whereRaw(self::AVAILABLE_SQL.' <= 2')->orderByRaw(self::AVAILABLE_SQL);
    }

    public function scopeMostAvailable(Builder $query): void
    {
        $query->orderByRaw(self::AVAILABLE_SQL.' desc');
    }

    public static function totalAvailable(): int
    {
        return max(0, (int) static::sum('copies') - BorrowHistory::active()->count());
    }
}
