<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\RolePermission\Entities\Permission;
use Modules\RolePermission\Entities\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info('Starting role permissions seeding...');

        // Get Super Admin role (role_id = 1)
        $superAdminRole = Role::find(1);
        if (!$superAdminRole) {
            $this->command->error('Super Admin role not found!');
            return;
        }

        // Get all permissions
        $permissions = Permission::all();
        $this->command->info("Found {$permissions->count()} permissions");

        // Clear existing permissions for Super Admin
        DB::table('role_permission')->where('role_id', 1)->delete();
        $this->command->info('Cleared existing Super Admin permissions');

        // Assign all permissions to Super Admin
        $rolePermissions = [];
        foreach ($permissions as $permission) {
            $rolePermissions[] = [
                'role_id' => 1,
                'permission_id' => $permission->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert in chunks for better performance
        $chunks = array_chunk($rolePermissions, 100);
        foreach ($chunks as $chunk) {
            DB::table('role_permission')->insert($chunk);
        }

        $this->command->info("✅ Assigned {$permissions->count()} permissions to Super Admin role");

        // Also assign key permissions to Admin role (role_id = 2) if it exists
        $adminRole = Role::find(2);
        if ($adminRole) {
            $this->command->info('Assigning key permissions to Admin role...');

            // Key permissions for admin role
            $keyPermissions = Permission::whereIn('route', [
                'admin.dashboard',
                'product.index',
                'product.create',
                'product.edit',
                'order.manage.index',
                'customer.index',
                'seller.index',
                'setup.general-setting.index',
                'appearance.themes.index',
                'marketing.coupon.index',
                'report.admin_commission.index',
                'appearance.menu.index',
                'blog.category.index',
                'blog.post.index',
                'general-setting.currency.index',
                'rolepermission.role.index',
                'setup.language.index',
                'wallet.transaction.index',
            ])->get();

            // Clear existing permissions for Admin
            DB::table('role_permission')->where('role_id', 2)->delete();

            // Assign key permissions to Admin
            $adminRolePermissions = [];
            foreach ($keyPermissions as $permission) {
                $adminRolePermissions[] = [
                    'role_id' => 2,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($adminRolePermissions)) {
                DB::table('role_permission')->insert($adminRolePermissions);
                $this->command->info("✅ Assigned {$keyPermissions->count()} key permissions to Admin role");
            }
        }

        // Assign basic permissions to Customer role (role_id = 4) if it exists
        $customerRole = Role::find(4);
        if ($customerRole) {
            $this->command->info('Assigning basic permissions to Customer role...');

            $customerPermissions = Permission::whereIn('route', [
                'frontend.dashboard',
                'frontend.profile.index',
                'frontend.order.index',
                'frontend.wishlist.index',
                'frontend.compare.index',
                'frontend.checkout.index',
            ])->get();

            // Clear existing permissions for Customer
            DB::table('role_permission')->where('role_id', 4)->delete();

            // Assign customer permissions
            $custRolePermissions = [];
            foreach ($customerPermissions as $permission) {
                $custRolePermissions[] = [
                    'role_id' => 4,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($custRolePermissions)) {
                DB::table('role_permission')->insert($custRolePermissions);
                $this->command->info("✅ Assigned {$customerPermissions->count()} permissions to Customer role");
            }
        }

        $this->command->info('🎉 Role permissions seeding completed successfully!');
    }
}
