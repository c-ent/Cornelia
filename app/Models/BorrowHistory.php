<?php

namespace App\Models;

use App\Exceptions\LoanRefused;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** A loan is open while return_date is empty. Book availability is calculated from open loans. */
class BorrowHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
    ];

    /** Lends a book to a member, within their borrowing limit. */
    public static function lend(User $user, Book $book): self
    {
        return DB::transaction(function () use ($user, $book) {
            // Lock both rows before any plain read, so the counts below are current (MySQL repeatable read).
            $member = User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            Book::whereKey($book->getKey())->lockForUpdate()->firstOrFail();

            if (static::active()->where('user_id', $member->id)->count() >= (int) $member->borrowing_limit) {
                throw new LoanRefused('You have reached the maximum number of books that can be borrowed.');
            }

            $loan = new static(['user_id' => $member->id, 'book_id' => $book->getKey(), 'borrow_date' => now()]);
            $loan->saveWithinStock();

            return $loan;
        });
    }

    /** Saves a new or edited loan, refusing one that would lend more copies than the library owns. */
    public function saveWithinStock(): void
    {
        DB::transaction(function () {
            $book = Book::whereKey($this->book_id)->lockForUpdate()->firstOrFail();
            $takesACopy = ! $this->return_date && (! $this->exists || $this->isDirty(['book_id', 'return_date']));

            if ($takesACopy && $book->activeLoans()->whereKeyNot($this->getKey() ?? 0)->count() >= $book->copies) {
                throw new LoanRefused('No available copies of the selected book.');
            }

            $this->save();
        });
    }

    /** Closes the loan once. False if it was already returned. */
    public function markReturned(): bool
    {
        return (bool) static::active()->whereKey($this->getKey())->update(['return_date' => now()->toDateString()]);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('return_date');
    }

    public function scopeReturned(Builder $query): void
    {
        $query->whereNotNull('return_date');
    }

    public function getBorrowStatusAttribute(): string
    {
        return $this->return_date ? 'Returned' : 'Borrowed';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
