<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListeningExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'audio_file_path',
        'transcript',
        'duration',
        'difficulty_level',
        'band_level',
        'created_by',
        'source',
    ];

    protected $appends = ['audio_url', 'use_tts'];

    protected $casts = [
        'duration' => 'integer',
    ];

    /**
     * Get the user who created this exercise
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the questions for this exercise
     */
    public function questions()
    {
        return $this->hasMany(ListeningQuestion::class, 'listening_exercise_id');
    }

    /**
     * Get attempts for this exercise
     */
    public function attempts()
    {
        return $this->morphMany(Attempt::class, 'content');
    }

    /**
     * Scope for difficulty level
     */
    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty_level', $level);
    }

    /**
     * Scope for band level
     */
    public function scopeByBandLevel($query, $level)
    {
        return $query->where('band_level', $level);
    }

    /**
     * Get band level display name
     */
    public function getBandLevelDisplay()
    {
        $levels = [
            'band6' => 'Band 6',
            'band7' => 'Band 7',
            'band8' => 'Band 8',
            'band9' => 'Band 9'
        ];

        return $levels[$this->band_level] ?? 'No Band Assigned';
    }

    /**
     * Default fallback audio used when an exercise's own file is missing.
     * Replace this path once real audio files are uploaded.
     */
    const FALLBACK_AUDIO = 'listening/audio/XperGRm0EKQHP7vRsFJUyvBZuVclkDTQAa5PocvB.mp3';

    /**
     * Get audio file URL.
     * Returns the exercise's own file if it exists on disk,
     * otherwise falls back to the default audio file.
     */
    public function getAudioUrlAttribute(): ?string
    {
        // No file → use browser TTS
        if (!$this->audio_file_path) {
            return null;
        }

        // Try the exercise's own audio file first
        $diskPath = storage_path('app/public/' . $this->audio_file_path);
        if (file_exists($diskPath)) {
            return asset('storage/' . $this->audio_file_path);
        }

        // Fall back to the default audio file
        $fallbackPath = storage_path('app/public/' . self::FALLBACK_AUDIO);
        if (file_exists($fallbackPath)) {
            return asset('storage/' . self::FALLBACK_AUDIO);
        }

        return null;
    }

    /**
     * Tell the frontend to use browser TTS instead of an audio file.
     */
    public function getUseTtsAttribute(): bool
    {
        if (!$this->audio_file_path) return true;
        $diskPath = storage_path('app/public/' . $this->audio_file_path);
        return !file_exists($diskPath);
    }
}