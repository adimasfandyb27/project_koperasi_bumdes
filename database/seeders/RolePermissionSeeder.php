<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;


class RolePermissionSeeder extends Seeder
{


    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
        $permissions = [

            'dashboard.view',

            'anggota.view',
            'anggota.create',
            'anggota.edit',
            'anggota.delete',

            'unit-usaha.view',
            'unit-usaha.create',
            'unit-usaha.edit',
            'unit-usaha.delete',

            'product.view',
            'product.create',
            'product.edit',
            'product.delete',

            'jasa.view',
            'jasa.create',
            'jasa.edit',
            'jasa.delete',

            'aset.view',
            'aset.create',
            'aset.edit',
            'aset.delete',

            'lahan.view',
            'lahan.create',
            'lahan.edit',
            'lahan.delete',

            'supplier.view',
            'supplier.create',
            'supplier.edit',
            'supplier.delete',

            'sales.view',
            'sales.create',
            'sales.edit',
            'sales.delete',

            'purchase.view',
            'purchase.create',
            'purchase.edit',
            'purchase.delete',

            'laporan.penjualan',
            'laporan.pembelian',
            'laporan.stok',
            'laporan.produk-terlaris',
            'laporan.laba-rugi',

            'user.manage',
            'role.manage',
            'permission.manage',

            'activity.view'
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web'
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'Manager',
            'guard_name' => 'web'
        ]);

        $kasir = Role::firstOrCreate([
            'name' => 'Kasir',
            'guard_name' => 'web'
        ]);

        $gudang = Role::firstOrCreate([
            'name' => 'Gudang',
            'guard_name' => 'web'
        ]);

        $ketua = Role::firstOrCreate([
            'name' => 'Ketua BUMDes',
            'guard_name' => 'web'
        ]);

        $superAdmin->syncPermissions(
            Permission::all()
        );

        $kasir->syncPermissions([

            'dashboard.view',

            'sales.view',
            'sales.create',

            'laporan.penjualan'
        ]);

        $ketua->syncPermissions([

            'dashboard.view',

            'laporan.penjualan',
            'laporan.pembelian',
            'laporan.stok',
            'laporan.produk-terlaris',
            'laporan.laba-rugi',

            'activity.view'
        ]);

        $gudang->syncPermissions([

            'dashboard.view',

            'product.view',
            'product.create',
            'product.edit',

            'supplier.view',

            'purchase.view',
            'purchase.create',

            'laporan.stok'
        ]);

        $manager->syncPermissions([

            'dashboard.view',

            'anggota.view',

            'product.view',
            'product.create',
            'product.edit',

            'supplier.view',

            'sales.view',
            'sales.create',
            'sales.edit',

            'purchase.view',
            'purchase.create',
            'purchase.edit',

            'laporan.penjualan',
            'laporan.pembelian',
            'laporan.stok',
            'laporan.laba-rugi',
        ]);
    }
}
