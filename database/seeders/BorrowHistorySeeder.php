<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorrowHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (DB::table('borrow_histories')->count() > 0) {
            return;
        }

        $userIds = DB::table('users')->pluck('id')->all();
        $bookIds = DB::table('books')->pluck('id')->all();

        if (empty($userIds) || empty($bookIds)) {
            return;
        }

        $pickUser = fn (int $idx) => $userIds[$idx % count($userIds)];
        $pickBook = fn (int $idx) => $bookIds[$idx % count($bookIds)];

        $records = [
            // Older returned loans (across last few months for member 6-month chart)
            ['user_idx' => 2, 'book_idx' => 0, 'borrow_days_ago' => 110, 'return_days_ago' => 98, 'status' => 'Returned'],
            ['user_idx' => 2, 'book_idx' => 3, 'borrow_days_ago' => 75,  'return_days_ago' => 64, 'status' => 'Returned'],
            ['user_idx' => 2, 'book_idx' => 6, 'borrow_days_ago' => 42,  'return_days_ago' => 31, 'status' => 'Returned'],
            ['user_idx' => 3, 'book_idx' => 1, 'borrow_days_ago' => 60,  'return_days_ago' => 48, 'status' => 'Returned'],
            ['user_idx' => 4, 'book_idx' => 4, 'borrow_days_ago' => 35,  'return_days_ago' => 22, 'status' => 'Returned'],

            // Recent 14-day activity for dashboard trend chart
            ['user_idx' => 3, 'book_idx' => 2, 'borrow_days_ago' => 13, 'return_days_ago' => 9,  'status' => 'Returned'],
            ['user_idx' => 4, 'book_idx' => 3, 'borrow_days_ago' => 12, 'return_days_ago' => 7,  'status' => 'Returned'],
            ['user_idx' => 5, 'book_idx' => 9, 'borrow_days_ago' => 11, 'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 2, 'book_idx' => 4, 'borrow_days_ago' => 10, 'return_days_ago' => 5,  'status' => 'Returned'],
            ['user_idx' => 3, 'book_idx' => 7, 'borrow_days_ago' => 9,  'return_days_ago' => 4,  'status' => 'Returned'],
            ['user_idx' => 4, 'book_idx' => 10,'borrow_days_ago' => 8,  'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 5, 'book_idx' => 0, 'borrow_days_ago' => 7,  'return_days_ago' => 2,  'status' => 'Returned'],
            ['user_idx' => 2, 'book_idx' => 1, 'borrow_days_ago' => 6,  'return_days_ago' => 1,  'status' => 'Returned'],
            ['user_idx' => 3, 'book_idx' => 3, 'borrow_days_ago' => 5,  'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 4, 'book_idx' => 5, 'borrow_days_ago' => 4,  'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 2, 'book_idx' => 3, 'borrow_days_ago' => 3,  'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 5, 'book_idx' => 8, 'borrow_days_ago' => 2,  'return_days_ago' => 0,  'status' => 'Returned'],
            ['user_idx' => 2, 'book_idx' => 10,'borrow_days_ago' => 1,  'return_days_ago' => null, 'status' => 'Borrowed'],
            ['user_idx' => 3, 'book_idx' => 0, 'borrow_days_ago' => 0,  'return_days_ago' => null, 'status' => 'Borrowed'],
        ];

        $rows = [];
        foreach ($records as $rec) {
            $borrowDate = Carbon::today()->subDays($rec['borrow_days_ago'])->setTime(10, 30);
            $returnDate = $rec['return_days_ago'] !== null
                ? Carbon::today()->subDays($rec['return_days_ago'])->toDateString()
                : null;

            $rows[] = [
                'user_id' => $pickUser($rec['user_idx']),
                'book_id' => $pickBook($rec['book_idx']),
                'borrow_date' => $borrowDate,
                'return_date' => $returnDate,
                'borrow_status' => $rec['status'],
                'created_at' => $borrowDate,
                'updated_at' => now(),
            ];
        }

        DB::table('borrow_histories')->insert($rows);
    }
}
