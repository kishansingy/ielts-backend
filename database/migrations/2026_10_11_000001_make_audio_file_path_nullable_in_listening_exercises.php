<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeAudioFilePathNullableInListeningExercises extends Migration
{
    public function up()
    {
        // Alter column directly via raw SQL — no Doctrine DBAL required
        DB::statement('ALTER TABLE listening_exercises MODIFY audio_file_path VARCHAR(255) NULL');

        // Clear placeholder values so frontend uses browser TTS
        DB::table('listening_exercises')
            ->where('audio_file_path', 'like', '%placeholder%')
            ->update(['audio_file_path' => null]);
    }

    public function down()
    {
        // Restore placeholder before reverting to NOT NULL
        DB::table('listening_exercises')
            ->whereNull('audio_file_path')
            ->update(['audio_file_path' => 'ai-generated/placeholder.mp3']);

        DB::statement('ALTER TABLE listening_exercises MODIFY audio_file_path VARCHAR(255) NOT NULL');
    }
}
