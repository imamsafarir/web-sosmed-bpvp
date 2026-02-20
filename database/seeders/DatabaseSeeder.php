<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Reset Cache Permission
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // =====================================================================
        // KONFIGURASI ROLE & PERMISSION (BERDASARKAN HASIL SHIELD:GENERATE)
        // =====================================================================

        // Permission Dasar (Semua role bisa lihat dashboard & jadwal)
        $commonPermissions = [
            'widget_StatsOverview',
            'widget_JadwalKegiatan'
        ];

        $rolesConfig = [
            // 1. Super Admin: Full Akses (Bypass otomatis oleh Shield)
            'super_admin' => [
                'type' => 'super'
            ],

            // 2. Pembina: Hanya Lihat Kegiatan & Konten
            'pembina' => [
                'permissions' => array_merge($commonPermissions, [
                    'view_any_kegiatan', 'view_kegiatan',
                    'view_any_konten', 'view_konten',
                ])
            ],

            // 3. PJ: Sama seperti Pembina
            'pj' => [
                'permissions' => array_merge($commonPermissions, [
                    'view_any_kegiatan', 'view_kegiatan',
                    'view_any_konten', 'view_konten',
                ])
            ],

            // 4. Planner:
            'planner' => [
                'permissions' => array_merge($commonPermissions, [
                    // KEGIATAN
                    'view_any_kegiatan', 'view_kegiatan',
                    // KONTEN
                    'view_any_konten', 'view_konten',
                    'create_konten', 'update_konten',
                    'delete_konten', 'delete_any_konten',
                    'replicate_konten', 'reorder_konten',
                ])
            ],

            // 5. Editor:
            'editor' => [
                'permissions' => array_merge($commonPermissions, [
                    // KEGIATAN
                    'view_any_kegiatan', 'view_kegiatan',
                    'update_kegiatan',
                    'delete_kegiatan', 'delete_any_kegiatan',

                    // KONTEN
                    'view_any_konten', 'view_konten',
                    'update_konten','replicate_konten', 'reorder_konten',
                ])
            ],

            // 6. Dokumentasi: Full Konten (Buat/Edit/Hapus) + Lihat Kegiatan
            'dokumentasi' => [
                'permissions' => array_merge($commonPermissions, [
                    // KONTEN
                    'view_any_konten', 'view_konten',
                    // KEGIATAN
                    'view_any_kegiatan', 'view_kegiatan',
                    'create_kegiatan', 'update_kegiatan',
                    'delete_kegiatan', 'delete_any_kegiatan',
                    'replicate_kegiatan', 'reorder_kegiatan',
                ])
            ],

            // 7. Admin Platform: Edit Konten + Lihat Kegiatan + Lihat User/Role
            'admin_platform' => [
                'permissions' => array_merge($commonPermissions, [
                    // KONTEN: Edit Only (Sesuai Request)
                    'view_any_konten', 'view_konten',
                    'update_konten',

                    // KEGIATAN: Penonton
                    'view_any_kegiatan', 'view_kegiatan',

                    // SYSTEM: Lihat User & Role (Agar bisa memantau user)
                    'view_any_user', 'view_user',
                    'view_any_role', 'view_role',
                ])
            ],
        ];

        // =====================================================================
        // EKSEKUSI PEMBUATAN ROLE
        // =====================================================================
        foreach ($rolesConfig as $roleName => $config) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            if (isset($config['type']) && $config['type'] === 'super') {
                continue;
            }

            if (!empty($config['permissions'])) {
                // Hanya ambil permission yang BENAR-BENAR ADA di database
                // Ini mencegah error jika ada typo
                $validPermissions = Permission::whereIn('name', $config['permissions'])
                                            ->pluck('name')
                                            ->toArray();

                if (!empty($validPermissions)) {
                    $role->syncPermissions($validPermissions);
                    echo "✅ Role [{$roleName}] synced: " . count($validPermissions) . " permissions.\n";
                }
            }
        }

        // =====================================================================
        // BUAT USER DUMMY
        // =====================================================================
        $users = [
            ['name' => 'Super Admin', 'email' => 'admin@bpvp.com', 'role' => 'super_admin'],
            ['name' => 'Pak Pembina', 'email' => 'pembina@bpvp.com', 'role' => 'pembina'],
            ['name' => 'Pak Penanggung Jawab', 'email' => 'pj@bpvp.com', 'role' => 'pj'],
            ['name' => 'Andi Dokumentasi', 'email' => 'dokumentasi@bpvp.com', 'role' => 'dokumentasi'],
            ['name' => 'Budi Planner', 'email' => 'planner@bpvp.com', 'role' => 'planner'],
            ['name' => 'Citra Editor', 'email' => 'editor@bpvp.com', 'role' => 'editor'],
            ['name' => 'Dedi Admin Platform', 'email' => 'adminplatform@bpvp.com', 'role' => 'admin_platform'],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            if (!$user->hasRole($userData['role'])) {
                $user->assignRole($userData['role']);
            }
        }

        echo "🎉 Selesai! Semua user dan role berhasil dibuat.\n";
    }
}
