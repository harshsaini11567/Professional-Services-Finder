<?php

namespace Database\Seeders;

use App\Domains\Core\Role\Models\Role;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'name'       => 'Super Admin',
            ], 
            [
                'name'       => 'Professional',
            ],
            [
                'name'       => 'Customer',
            ]
        ];
         foreach($roles as $key=>$role){
            $createdRole =  Role::create($role);
        }
    }
}
