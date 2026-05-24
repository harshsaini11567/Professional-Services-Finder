<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountryTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('countries')->truncate();
        $path = database_path('seeders/sql/countries.sql');
        $sql  = file_get_contents($path);
        DB::unprepared($sql);

    }
}
