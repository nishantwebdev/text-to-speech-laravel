<?php

namespace App\Services;

use Google\Cloud\Translate\V3\Client\TranslationServiceClient;
use Google\Cloud\Translate\V3\TranslateTextRequest;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Models\TranslationHistory;

class TranslationService
{
    protected $translateClient;
    protected $supportedLanguages = [
        'es' => 'Spanish',
        'fr' => 'French', 
        'de' => 'German',
        'pt' => 'Portuguese',
        'it' => 'Italian'
    ];

    public function __construct()
    {
        try {
            $credentialsPath = config('services.google.credentials_path');
            
            // Ensure we have an absolute path
            if (!file_exists($credentialsPath)) {
                $credentialsPath = storage_path('app/private/text2speech-473408-f5b7167eaaa5.json');
            }
            
            if (!file_exists($credentialsPath)) {
                throw new Exception("Credentials file not found at: " . $credentialsPath);
            }
            
            $this->translateClient = new TranslationServiceClient([
                'credentials' => $credentialsPath,
                'projectId' => config('services.google.project_id')
            ]);
        } catch (Exception $e) {
            Log::error('Failed to initialize Translation client: ' . $e->getMessage());
            throw new Exception('Translation service initialization failed');
        }
    }

    /**
     * Translate text from English to target language
     */
    public function translate(string $text, string $targetLanguage, array $options = []): array
    {
        try {
            if (!array_key_exists($targetLanguage, $this->supportedLanguages)) {
                throw new Exception("Unsupported target language: {$targetLanguage}");
            }

            if (empty(trim($text))) {
                throw new Exception("Text cannot be empty");
            }

            $parent = 'projects/' . config('services.google.project_id') . '/locations/global';
            
            $request = new TranslateTextRequest([
                'parent' => $parent,
                'contents' => [$text],
                'target_language_code' => $targetLanguage,
                'source_language_code' => 'en'
            ]);

            $response = $this->translateClient->translateText($request);
            $translations = $response->getTranslations();
            
            if (empty($translations)) {
                throw new Exception("No translation returned");
            }

            $translation = $translations[0];
            $translatedText = $translation->getTranslatedText();

            $result = [
                'success' => true,
                'original_text' => $text,
                'translated_text' => $translatedText,
                'source_language' => 'en',
                'target_language' => $targetLanguage,
                'language_name' => $this->supportedLanguages[$targetLanguage]
            ];

            // Store in history if requested
            if (isset($options['store_history']) && $options['store_history']) {
                $this->storeTranslationHistory($result, $options);
            }

            return $result;

        } catch (Exception $e) {
            Log::error('Translation failed: ' . $e->getMessage(), [
                'text' => $text,
                'target_language' => $targetLanguage
            ]);

            return [
                'success' => false,
                'error' => 'Translation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get supported languages
     */
    public function getSupportedLanguages(): array
    {
        return $this->supportedLanguages;
    }

    /**
     * Translate text to multiple languages
     */
    public function translateToMultipleLanguages(string $text, array $targetLanguages = null, array $options = []): array
    {
        if ($targetLanguages === null) {
            $targetLanguages = array_keys($this->supportedLanguages);
        }

        $results = [];
        $errors = [];
        $sessionId = $options['session_id'] ?? uniqid('session_', true);

        foreach ($targetLanguages as $language) {
            $languageOptions = array_merge($options, [
                'store_history' => true,
                'session_id' => $sessionId
            ]);
            
            $result = $this->translate($text, $language, $languageOptions);
            if ($result['success']) {
                $results[$language] = $result;
            } else {
                $errors[$language] = $result['error'];
            }
        }

        return [
            'success' => count($results) > 0,
            'translations' => $results,
            'errors' => $errors,
            'session_id' => $sessionId
        ];
    }

    /**
     * Store translation history in database
     */
    protected function storeTranslationHistory(array $translation, array $options = []): void
    {
        try {
            TranslationHistory::create([
                'original_text' => $translation['original_text'],
                'translated_text' => $translation['translated_text'],
                'source_language' => $translation['source_language'],
                'target_language' => $translation['target_language'],
                'language_name' => $translation['language_name'],
                'audio_file_path' => $options['audio_file_path'] ?? null,
                'gender' => $options['gender'] ?? 'female',
                'pitch' => $options['pitch'] ?? 0.0,
                'speaking_rate' => $options['speaking_rate'] ?? 1.0,
                'session_id' => $options['session_id'] ?? null
            ]);
        } catch (Exception $e) {
            Log::error('Failed to store translation history: ' . $e->getMessage());
            // Don't throw exception to avoid breaking the main translation flow
        }
    }

    /**
     * Get translation history
     */
    public function getTranslationHistory(int $limit = 50, string $language = null, string $sessionId = null): array
    {
        $query = TranslationHistory::recent($limit);

        if ($language) {
            $query->byLanguage($language);
        }

        if ($sessionId) {
            $query->bySession($sessionId);
        }

        return $query->get()->toArray();
    }
}
