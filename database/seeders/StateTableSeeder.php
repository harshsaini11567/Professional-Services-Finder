<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('states')->truncate();
        $path = database_path('seeders/sql/states.sql');
        $sql    = file_get_contents($path);
        DB::unprepared($sql);
    }
}
