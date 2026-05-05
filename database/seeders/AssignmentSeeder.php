<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        // Get a guru
        $guru = User::where('role', 'guru')->first();
        
        if (!$guru) {
            // Create a guru if doesn't exist
            $guru = User::create([
                'name' => 'Guru Test',
                'email' => 'guru@test.com',
                'password' => bcrypt('password'),
                'role' => 'guru',
            ]);
        }

        // Get or create a class
        $kelas = Kelas::first();
        if (!$kelas) {
            $kelas = Kelas::create([
                'nama_kelas' => 'Kelas 10A',
                'deskripsi' => 'Kelas untuk testing',
                'guru_id' => $guru->id,
            ]);
        }

        // Create some assignments
        $assignments = Assignment::factory(3)->create([
            'guru_id' => $guru->id,
            'kelas_id' => $kelas->id,
        ]);

        // Get murid for the class
        $murid = User::where('role', 'murid')->get();
        
        if ($murid->isEmpty()) {
            // Create some murid if doesn't exist
            $murid = User::factory(3)->create(['role' => 'murid']);
        }

        // Enroll murid to class
        foreach ($murid as $m) {
            $kelas->murid()->syncWithoutDetaching([$m->id]);
        }

        // Create submissions for some assignments
        foreach ($assignments as $assignment) {
            foreach ($murid->random(2) as $m) {
                $submission = AssignmentSubmission::create([
                    'murid_id' => $m->id,
                    'assignment_id' => $assignment->id,
                    'jawaban' => fake()->sentences(5, true),
                    'is_submitted' => true,
                    'submitted_at' => now()->subDays(rand(0, 5)),
                ]);

                // Create grade for submitted assignment
                Grade::create([
                    'murid_id' => $m->id,
                    'assignment_id' => $assignment->id,
                    'nilai' => rand(70, 100),
                    'komentar' => 'Jawaban bagus! ' . fake()->sentence(),
                ]);
            }
        }
    }
}
