<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookshelfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bookshelf')->insert([
            'code' => 'MLK019',
            'name' => "rak 1",
        ]);

        DB::table('bookshelf')->insert([
            'code' => 'MLK020',
            'name' => "rak 2",
        ]);
        
        DB::table('bookshelf')->insert([
            'code' => 'MLK021',
            'name' => "rak 3",
        ]);

        DB::table('bookshelf')->insert([
            'code' => 'MLK022',
            'name' => "rak 4",
        ]);
        
        DB::table('bookshelf')->insert([
            'code' => 'MLK023',
            'name' => "rak 5",
        ]);
    }
}
