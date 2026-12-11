
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Dohvati sve postojeće projekte
        $projects = DB::table('projects')->get();

        foreach ($projects as $project) {

            // Provjeri postoji li voditelj već među članovima
            $exists = DB::table('project_user')
                ->where('project_id', $project->id)
                ->where('user_id', $project->user_id)
                ->exists();

            // Ako ne postoji, dodaj ga
            if (!$exists) {
                DB::table('project_user')->insert([
                    'project_id' => $project->id,
                    'user_id' => $project->user_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Ne uklanjamo članstva jer su možda
        // u međuvremenu nastala nova poslovna pravila.
    }
};
