<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\RolePermission\Entities\Permission;
use Modules\RolePermission\Entities\Role;

class DashboardPermissionSeeder extends Seeder
{
    public function run()
    {
        echo "Creating dashboard permissions...\n";

        // Create admin.dashboard permission if it doesn't exist
        $dashboardPermission = Permission::updateOrCreate(
            ['route' => 'admin.dashboard'],
            [
                'name' => 'Dashboard',
                'parent_id' => null,
                'type' => 1,
                'status' => 1,
                'module' => 'Dashboard',
                'module_id' => 1,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // Create human_resource permission if it doesn't exist
        $hrPermission = Permission::updateOrCreate(
            ['route' => 'human_resource'],
            [
                'name' => 'HR Module',
                'parent_id' => null,
                'type' => 1,
                'status' => 1,
                'module' => 'HR',
                'module_id' => 30,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // Assign these permissions to Super Admin role
        $superAdminRole = Role::where('type', 'superadmin')->first();
        if ($superAdminRole) {
            $superAdminRole->permissions()->syncWithoutDetaching([
                $dashboardPermission->id,
                $hrPermission->id
            ]);
            echo "✅ Dashboard permissions assigned to Super Admin\n";
        }

        // Also assign to Admin role
        $adminRole = Role::where('type', 'admin')->first();
        if ($adminRole) {
            $adminRole->permissions()->syncWithoutDetaching([
                $dashboardPermission->id
            ]);
            echo "✅ Dashboard permission assigned to Admin\n";
        }

        echo "🎉 Dashboard permissions seeding completed!\n";
    }
}
