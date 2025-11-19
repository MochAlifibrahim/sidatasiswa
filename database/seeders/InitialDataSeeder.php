<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Major;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin SMK Wikrama',
            'email' => 'admin@wikrama.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create test user (student)
        User::create([
            'name' => 'Test Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create majors
        $majors = [
            ['name' => 'Teknik Informatika', 'description' => 'Program studi fokus pada pengembangan perangkat lunak dan sistem informasi'],
            ['name' => 'Rekayasa Perangkat Lunak', 'description' => 'Pengembangan aplikasi desktop dan mobile profesional'],
            ['name' => 'Akuntansi', 'description' => 'Program studi bidang keuangan dan akuntansi'],
            ['name' => 'Administrasi Perkantoran', 'description' => 'Program studi manajemen dan administrasi'],
        ];

        foreach ($majors as $major) {
            Major::create($major);
        }

        // Create classes
        $classes = [
            ['name' => 'X TKJ 1', 'major_id' => 1, 'academic_year' => '2024/2025'],
            ['name' => 'X TKJ 2', 'major_id' => 1, 'academic_year' => '2024/2025'],
            ['name' => 'XI RPL 1', 'major_id' => 2, 'academic_year' => '2024/2025'],
            ['name' => 'XI AK 1', 'major_id' => 3, 'academic_year' => '2024/2025'],
            ['name' => 'XII AP 1', 'major_id' => 4, 'academic_year' => '2024/2025'],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }
    }
}

