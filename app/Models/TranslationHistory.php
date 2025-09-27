<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TranslationHistory extends Model
{
    use HasFactory;

    protected $table = 'translation_history';

    protected $fillable = [
        'original_text',
        'translated_text',
        'source_language',
        'target_language',
        'language_name',
        'audio_file_path',
        'gender',
        'pitch',
        'speaking_rate',
        'session_id'
    ];

    protected $casts = [
        'pitch' => 'decimal:2',
        'speaking_rate' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Scope to filter by target language
     */
    public function scopeByLanguage($query, $language)
    {
        return $query->where('target_language', $language);
    }

    /**
     * Scope to filter by session
     */
    public function scopeBySession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Scope to get recent translations
     */
    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Get the audio file URL if it exists
     */
    public function getAudioUrlAttribute()
    {
        if ($this->audio_file_path && file_exists(storage_path('app/' . $this->audio_file_path))) {
            return asset('storage/' . $this->audio_file_path);
        }
        return null;
    }

    /**
     * Get truncated original text for display
     */
    public function getTruncatedOriginalTextAttribute($length = 200)
    {
        return strlen($this->original_text) > $length 
            ? substr($this->original_text, 0, $length) . '...' 
            : $this->original_text;
    }

    /**
     * Get truncated translated text for display
     */
    public function getTruncatedTranslatedTextAttribute($length = 200)
    {
        return strlen($this->translated_text) > $length 
            ? substr($this->translated_text, 0, $length) . '...' 
            : $this->translated_text;
    }

    /**
     * Check if text is long (needs truncation)
     */
    public function isLongText($length = 200)
    {
        return strlen($this->original_text) > $length || strlen($this->translated_text) > $length;
    }
}
