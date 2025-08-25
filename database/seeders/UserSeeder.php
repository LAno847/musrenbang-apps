<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role; // <-- Tambahkan ini jika menggunakan Spatie Permission
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- Tambahkan ini
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role as ModelsRole;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::withoutEvents(function () {
            $path = public_path('assets/data/nik-user.xlsx');
            $userFile = Excel::toArray([], $path)[0];
            array_shift($userFile);

            $userData = [];
            $niks = [];

            foreach ($userFile as $item) {
                if (!empty($item[1]) && !empty($item[2])) {
                    $userData[] = [
                        'name' => $item[1],
                        'nik' => $item[2],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $niks[] = $item[2];
                }
            }

            foreach (array_chunk($userData, 500) as $chunk) {
                User::insert($chunk);
            }

            $userRole = ModelsRole::where('name', 'user')->first();

            if (!$userRole) {
                $this->command->error('Role "user" tidak ditemukan. Silakan jalankan RoleSeeder terlebih dahulu.');
                return;
            }

            $userIds = User::whereIn('nik', $niks)->pluck('id');

            $userRolesData = $userIds->map(function ($userId) use ($userRole) {
                return [
                    'role_id' => $userRole->id,
                    'model_type' => User::class,
                    'model_id' => $userId,
                ];
            })->toArray();
            DB::table('model_has_roles')->insert($userRolesData);

            $this->command->info('User seeding and role assignment completed successfully.');
        });
    }
}
