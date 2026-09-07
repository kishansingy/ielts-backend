<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\ListeningExercise;
use Illuminate\Support\Facades\Storage;

// Initialize Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$realAudioFile = 'listening/audio/XperGRm0EKQHP7vRsFJUyvBZuVclkDTQAa5PocvB.mp3';
$diskPath = storage_path('app/public/' . $realAudioFile);

echo "🔍 Checking real audio file...\n";
echo "   Path: {$diskPath}\n";
echo "   Exists: " . (file_exists($diskPath) ? "YES ✅" : "NO ❌") . "\n\n";

// Show all exercises and their current audio status
echo "📋 All exercises and audio status:\n";
$exercises = ListeningExercise::select('id', 'title', 'audio_file_path')->orderBy('id')->get();

$missingCount = 0;
foreach ($exercises as $ex) {
    $path = storage_path('app/public/' . $ex->audio_file_path);
    $exists = file_exists($path);
    if (!$exists) $missingCount++;
    
    $status = $exists ? "✅" : "❌";
    echo "  [{$ex->id}] {$status} {$ex->title} => {$ex->audio_file_path}\n";
}

echo "\n📊 Summary: " . count($exercises) . " total, {$missingCount} missing audio files\n\n";

// Fix: assign the real audio file to exercise ID 26 (Listening Section 4 - Test 2)
// which matches the screenshot, and is one of the first visible exercises
echo "🔧 Assigning real audio file to exercise ID 26 (Listening Section 4 - Test 2)...\n";
$exercise = ListeningExercise::find(26);
if ($exercise) {
    $exercise->update(['audio_file_path' => $realAudioFile]);
    echo "✅ Done! Exercise '{$exercise->title}' now points to real audio.\n";
    echo "   URL will be: " . asset('storage/' . $realAudioFile) . "\n";
} else {
    echo "❌ Exercise 26 not found\n";
}
