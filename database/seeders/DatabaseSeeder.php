<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $organizer = User::query()->firstOrCreate(
            ['email' => 'organisateur@example.test'],
            ['name' => 'Organisateur Démo', 'password' => Str::password()],
        );
        $participant = User::query()->firstOrCreate(
            ['email' => 'participant@example.test'],
            ['name' => 'Participant Démo', 'password' => Str::password()],
        );

        $now = now();
        $jam = ['title' => 'Jam de découverte', 'user_id' => $organizer->id];
        $jamId = DB::table('jams')->where($jam)->value('id')
            ?? DB::table('jams')->insertGetId([
                ...$jam,
                'theme' => 'En apesanteur',
                'description' => 'Créer un jeu sur le thème de l’apesanteur.',
                'start_date' => $now->copy()->subDay(),
                'end_date' => $now->copy()->addWeek(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

        $submission = [
            'title' => 'Station Zéro',
            'jam_id' => $jamId,
            'user_id' => $participant->id,
        ];

        if (DB::table('submissions')->where($submission)->doesntExist()) {
            DB::table('submissions')->insert([
                ...$submission,
                'description' => 'Un prototype de jeu en apesanteur.',
                'game_url' => 'https://example.test/jeux/station-zero',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
