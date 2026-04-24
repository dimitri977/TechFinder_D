<?php

namespace Database\Seeders;

use App\Models\UserCompetence;
use App\Models\Utilisateur;
use App\Models\Competence;
use Illuminate\Database\Seeder;

class UserCompetenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users and competences
        $users = Utilisateur::all();
        $competences = Competence::all();

        // Create unique combinations to avoid constraint violations
        $created = 0;
        $maxAttempts = 1000;
        $attempt = 0;

        while ($created < 100 && $attempt < $maxAttempts) {
            try {
                $user = $users->random();
                $competence = $competences->random();

                // Check if combination already exists
                $exists = UserCompetence::where('code_user', $user->code_user)
                    ->where('code_comp', $competence->code_comp)
                    ->exists();

                if (!$exists) {
                    UserCompetence::create([
                        'code_user' => $user->code_user,
                        'code_comp' => $competence->code_comp,
                    ]);
                    $created++;
                }
            } catch (\Exception $e) {
                // Skip on any error and try again
            }

            $attempt++;
        }
    }
}
