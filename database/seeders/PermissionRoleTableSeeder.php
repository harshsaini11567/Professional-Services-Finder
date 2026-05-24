<?php

namespace Database\Seeders;

use App\Domains\Core\Permission\Models\Permission;
use App\Domains\Core\Role\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('role_has_permission')->delete();
        $roles = Role::all();
        
        
        foreach ($roles as $role) {
            switch ($role->id) {
                case 1:
                    $allPermissions = Permission::get();
                    $role->permissions()->sync($allPermissions);
                    break;

                default:
                    break;
            }
        }
    }
}
