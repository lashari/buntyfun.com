<?php

namespace Database\Seeders;

use App\Content\ClassicQuotes;
use App\Models\Quote;
use Illuminate\Database\Seeder;

/** Adds the missing App\Content\ClassicQuotes lines. Rows that already exist are never changed. */
class ClassicQuotesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ClassicQuotes::rows() as $row) {
            Quote::firstOrCreate(['hash' => $row['hash']], $row);
        }
    }
}
