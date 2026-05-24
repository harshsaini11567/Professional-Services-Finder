<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CityTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('cities')->truncate();
        $path 	= database_path('seeders/sql/cities.sql');
        $sql 	= file_get_contents($path);
        $statements = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($statements as $stmt) {
            DB::statement($stmt);
        }
    }
}
