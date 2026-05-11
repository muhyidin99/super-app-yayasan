<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'superadmin', 'display_name' => 'Super Admin', 'description' => 'Akses penuh ke seluruh sistem'],
            ['name' => 'admin_yayasan', 'display_name' => 'Admin Yayasan', 'description' => 'Mengelola operasional yayasan'],
            ['name' => 'kepala_sekolah', 'display_name' => 'Kepala Sekolah', 'description' => 'Akses manajerial tingkat sekolah'],
            ['name' => 'wali_kelas', 'display_name' => 'Wali Kelas', 'description' => 'Mengelola satu kelas'],
            ['name' => 'guru', 'display_name' => 'Guru', 'description' => 'Mengelola nilai dan presensi'],
            ['name' => 'bk', 'display_name' => 'Guru BK / Pengasuh', 'description' => 'Mengelola poin kedisiplinan'],
            ['name' => 'operator', 'display_name' => 'Operator Data', 'description' => 'Entry data operasional'],
            ['name' => 'dewan_pengasuh', 'display_name' => 'Dewan Pengasuh', 'description' => 'Akses terbatas untuk pengasuhan'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        $permissionGroups = [
            'dashboard' => ['view_dashboard'],
            'siswa' => ['view_siswa', 'create_siswa', 'edit_siswa', 'delete_siswa'],
            'presensi' => ['view_presensi', 'create_presensi', 'edit_presensi'],
            'keuangan' => ['view_keuangan', 'create_pembayaran', 'manage_kas'],
            'nilai' => ['view_nilai', 'create_nilai', 'edit_nilai'],
            'poin' => ['view_poin', 'create_poin', 'manage_master_poin'],
            'inventaris' => ['view_inventaris', 'create_inventaris', 'edit_inventaris', 'delete_inventaris'],
            'jadwal' => ['view_jadwal', 'create_jadwal', 'edit_jadwal'],
            'perpustakaan' => ['view_buku', 'manage_buku', 'manage_peminjaman'],
            'pengumuman' => ['view_pengumuman', 'create_pengumuman', 'publish_pengumuman'],
            'users' => ['view_users', 'create_users', 'edit_users', 'delete_users'],
            'roles' => ['manage_roles'],
        ];

        foreach ($permissionGroups as $group => $perms) {
            foreach ($perms as $perm) {
                Permission::create([
                    'name' => $perm,
                    'display_name' => str_replace('_', ' ', ucwords($perm, '_')),
                    'group' => $group,
                ]);
            }
        }

        $superadmin = Role::where('name', 'superadmin')->first();
        $superadmin->permissions()->sync(Permission::all()->pluck('id'));
    }
}
