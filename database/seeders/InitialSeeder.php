<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Rombel;
use Illuminate\Support\Facades\Hash;

class InitialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Rombel
        $rombel1 = Rombel::create([
            'nama' => 'X-1',
            'wali_guru_id' => null,
        ]);

        $rombel2 = Rombel::create([
            'nama' => 'X-2', 
            'wali_guru_id' => null,
        ]);

        // Create Guru
        $guruWali = Guru::create([
            'nama' => 'Budi Santoso, S.Pd',
            'nip' => '198001012005011001',
            'email' => 'budi.santoso@sekolah.sch.id',
            'is_kesiswaan' => false,
        ]);

        $guruKesiswaan = Guru::create([
            'nama' => 'Siti Aminah, S.Pd',
            'nip' => '198502012010021002',
            'email' => 'siti.aminah@sekolah.sch.id',
            'is_kesiswaan' => true,
        ]);

        // Update wali kelas
        $rombel1->update(['wali_guru_id' => $guruWali->id]);

        // Create Siswa
        $siswa1 = Siswa::create([
            'nama' => 'Ahmad Rizki',
            'nis' => '2023001',
            'rombel_id' => $rombel1->id,
        ]);

        $siswa2 = Siswa::create([
            'nama' => 'Siti Nurhaliza',
            'nis' => '2023002',
            'rombel_id' => $rombel1->id,
        ]);

        $siswa3 = Siswa::create([
            'nama' => 'Budi Prakoso',
            'nis' => '2023003',
            'rombel_id' => $rombel2->id,
        ]);

        // Create Users
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.sch.id',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Wali Kelas
        User::create([
            'name' => $guruWali->nama,
            'email' => $guruWali->email,
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'guru_id' => $guruWali->id,
            'is_active' => true,
        ]);

        // Guru Kesiswaan
        User::create([
            'name' => $guruKesiswaan->nama,
            'email' => $guruKesiswaan->email,
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'role' => 'admin', // Kesiswaan sebagai admin
            'guru_id' => $guruKesiswaan->id,
            'is_active' => true,
        ]);

        // Siswa
        User::create([
            'name' => $siswa1->nama,
            'email' => 'ahmad.rizki@student.sekolah.sch.id',
            'phone' => '081234567893',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'siswa_id' => $siswa1->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => $siswa2->nama,
            'email' => 'siti.nurhaliza@student.sekolah.sch.id',
            'phone' => '081234567894',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'siswa_id' => $siswa2->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => $siswa3->nama,
            'email' => 'budi.prakoso@student.sekolah.sch.id',
            'phone' => '081234567895',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'siswa_id' => $siswa3->id,
            'is_active' => true,
        ]);

        $this->command->info('Initial data seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@sekolah.sch.id / password');
        $this->command->info('Wali Kelas: budi.santoso@sekolah.sch.id / password');
        $this->command->info('Kesiswaan: siti.aminah@sekolah.sch.id / password');
        $this->command->info('Siswa 1: ahmad.rizki@student.sekolah.sch.id / password');
        $this->command->info('Siswa 2: siti.nurhaliza@student.sekolah.sch.id / password');
        $this->command->info('Siswa 3: budi.prakoso@student.sekolah.sch.id / password');
    }
}
