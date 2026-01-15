<?php

namespace Database\Seeders;

use App\Enums\Role as EnumRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class RolePermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where('name', EnumRole::ADMIN)->first();
        $adminRole?->givePermissionTo(Permission::all());

        $branchManager = Role::where('name', EnumRole::MANAGER)->first();
        if ($branchManager) {
            $branchManagerPermissionNames = [
                'dashboard',
                'pos',
                'pos-orders',
                'online-orders',
                'push-notifications',
                'push-notifications_create',
                'push-notifications_edit',
                'push-notifications_delete',
                'push-notifications_show',
                'subscribers',
                'customers',
                'customers_create',
                'customers_edit',
                'customers_delete',
                'customers_show',
                'employees',
                'employees_create',
                'employees_edit',
                'employees_delete',
                'employees_show',
                'transactions',
                'sales-report',
            ];
            $branchManagerPermissions = Permission::whereIn('name', $branchManagerPermissionNames)->get();
            $branchManager->givePermissionTo($branchManagerPermissions);
        }

        $posOperatorManager = Role::where('name', EnumRole::POS_OPERATOR)->first();
        if ($posOperatorManager) {
            $posOperatorManagerPermissionNames = [
                'dashboard',
                'pos',
                'pos-orders',
            ];
            $posOperatorManagerPermissions = Permission::whereIn('name', $posOperatorManagerPermissionNames)->get();
            $posOperatorManager->givePermissionTo($posOperatorManagerPermissions);
        }
    }
}