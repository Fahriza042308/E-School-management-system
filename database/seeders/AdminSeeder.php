<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@e-school.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Guru
        $gurus = [];
        for ($i = 1; $i <= 3; $i++) {
            $guru = User::updateOrCreate(
                ['email' => "guru{$i}@e-school.test"],
                [
                    'name' => "Guru {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'guru',
                ]
            );
            $gurus[] = $guru;
        }

        // Murid
        $murids = [];
        for ($i = 1; $i <= 10; $i++) {
            $murid = User::updateOrCreate(
                ['email' => "murid{$i}@e-school.test"],
                [
                    'name' => "Murid {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'murid',
                ]
            );
            $murids[] = $murid;
        }

        // Buat Kelas & assign Guru & Murid
        if (count($gurus) > 0) {
            $kelas1 = Kelas::updateOrCreate(
                ['nama_kelas' => 'X-A Matematika'],
                [
                    'guru_id' => $gurus[0]->id,
                    'deskripsi' => 'Kelas Matematika untuk X-A',
                ]
            );

            // Assign murid ke kelas (5 murid pertama)
            for ($i = 0; $i < 5; $i++) {
                $kelas1->murid()->syncWithoutDetaching([$murids[$i]->id]);
            }

            $kelas2 = Kelas::updateOrCreate(
                ['nama_kelas' => 'X-B IPA'],
                [
                    'guru_id' => $gurus[1]->id ?? $gurus[0]->id,
                    'deskripsi' => 'Kelas IPA untuk X-B',
                ]
            );

            // Assign murid ke kelas (5 murid terakhir)
            for ($i = 5; $i < 10; $i++) {
                $kelas2->murid()->syncWithoutDetaching([$murids[$i]->id]);
            }

            $kelas3 = Kelas::updateOrCreate(
                ['nama_kelas' => 'X-C Bahasa'],
                [
                    'guru_id' => $gurus[2]->id ?? $gurus[0]->id,
                    'deskripsi' => 'Kelas Bahasa untuk X-C',
                ]
            );

            // Assign semua murid ke kelas 3
            foreach ($murids as $murid) {
                $kelas3->murid()->syncWithoutDetaching([$murid->id]);
            }
        }
    }
}
