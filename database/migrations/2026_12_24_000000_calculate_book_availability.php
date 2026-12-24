<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * books.copies changes from "left on the shelf" to "owned by the library",
 * and return_date alone says whether a loan is open.
 */
return new class extends Migration
{
    public function up(): void
    {
        // The old counter had already subtracted open loans, so add them back.
        DB::table('books')->update(['copies' => DB::raw("copies + (select count(*) from borrow_histories where borrow_histories.book_id = books.id and borrow_histories.borrow_status = 'Borrowed')")]);

        DB::table('borrow_histories')
            ->where('borrow_status', 'Returned')
            ->whereNull('return_date')
            ->update(['return_date' => DB::raw('coalesce(updated_at, borrow_date)')]);

        Schema::table('borrow_histories', function (Blueprint $table) {
            $table->dropColumn('borrow_status');
        });
    }

    public function down(): void
    {
        Schema::table('borrow_histories', function (Blueprint $table) {
            $table->string('borrow_status')->default('Borrowed');
        });

        DB::table('borrow_histories')->whereNotNull('return_date')->update(['borrow_status' => 'Returned']);
        DB::table('books')->update(['copies' => DB::raw('copies - (select count(*) from borrow_histories where borrow_histories.book_id = books.id and borrow_histories.return_date is null)')]);
    }
};
