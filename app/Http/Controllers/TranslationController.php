<?php

namespace App\Http\Controllers;

use App\Services\TranslationService;
use App\Services\TextToSpeechService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Exception;

class TranslationController extends Controller
{
    protected $translationService;
    protected $ttsService;

    public function __construct(TranslationService $translationService, TextToSpeechService $ttsService)
    {
        $this->translationService = $translationService;
        $this->ttsService = $ttsService;
    }

    /**
     * Translate text to a specific language
     */
    public function translate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'target_language' => 'required|string|in:es,fr,de,pt,it'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $options = [
                'store_history' => true,
                'session_id' => $request->input('session_id', uniqid('session_', true))
            ];

            $result = $this->translationService->translate(
                $request->input('text'),
                $request->input('target_language'),
                $options
            );

            if ($result['success']) {
                return response()->json($result);
            } else {
                return response()->json($result, 500);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Translation service unavailable'
            ], 503);
        }
    }

    /**
     * Translate text to multiple languages
     */
    public function translateMultiple(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'target_languages' => 'array',
            'target_languages.*' => 'string|in:es,fr,de,pt,it'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $targetLanguages = $request->input('target_languages', ['es', 'fr', 'de', 'pt', 'it']);
            $options = [
                'session_id' => $request->input('session_id', uniqid('session_', true))
            ];
            
            $result = $this->translationService->translateToMultipleLanguages(
                $request->input('text'),
                $targetLanguages,
                $options
            );

            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Translation service unavailable'
            ], 503);
        }
    }

    /**
     * Convert text to speech
     */
    public function textToSpeech(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'language' => 'string|in:en-US,es-ES,fr-FR,de-DE,pt-PT,it-IT',
            'gender' => 'string|in:male,female',
            'pitch' => 'numeric|between:-20,20',
            'speaking_rate' => 'numeric|between:0.25,4.0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $result = $this->ttsService->synthesize(
                $request->input('text'),
                $request->input('language', 'en-US'),
                $request->input('gender', 'female'),
                $request->input('pitch', 0.0),
                $request->input('speaking_rate', 1.0)
            );

            if ($result['success']) {
                return response()->json($result);
            } else {
                return response()->json($result, 500);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Text-to-Speech service unavailable'
            ], 503);
        }
    }

    /**
     * Translate and convert to speech for multiple languages
     */
    public function translateAndSpeak(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'target_languages' => 'array',
            'target_languages.*' => 'string|in:es,fr,de,pt,it',
            'gender' => 'string|in:male,female',
            'pitch' => 'numeric|between:-20,20',
            'speaking_rate' => 'numeric|between:0.25,4.0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $targetLanguages = $request->input('target_languages', ['es', 'fr', 'de', 'pt', 'it']);
            
            // First translate the text
            $translationResult = $this->translationService->translateToMultipleLanguages(
                $request->input('text'),
                $targetLanguages
            );

            if (!$translationResult['success']) {
                return response()->json([
                    'success' => false,
                    'error' => 'Translation failed',
                    'details' => $translationResult['errors']
                ], 500);
            }

            // Then convert to speech
            $ttsResult = $this->ttsService->synthesizeMultiple(
                $translationResult['translations'],
                $request->input('gender', 'female'),
                $request->input('pitch', 0.0),
                $request->input('speaking_rate', 1.0)
            );

            // Update translation history with audio file paths
            if ($ttsResult['success']) {
                $this->updateHistoryWithAudioFiles($translationResult['session_id'], $ttsResult['syntheses']);
            }

            return response()->json([
                'success' => $ttsResult['success'],
                'original_text' => $request->input('text'),
                'translations' => $translationResult['translations'],
                'audio_files' => $ttsResult['syntheses'],
                'errors' => array_merge($translationResult['errors'], $ttsResult['errors'])
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Service unavailable'
            ], 503);
        }
    }

    /**
     * Get supported languages
     */
    public function getSupportedLanguages(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'languages' => $this->translationService->getSupportedLanguages(),
            'voice_settings' => $this->ttsService->getVoiceSettings()
        ]);
    }

    /**
     * Clean up old audio files
     */
    public function cleanup(): JsonResponse
    {
        try {
            $this->ttsService->cleanupOldFiles();
            return response()->json([
                'success' => true,
                'message' => 'Old audio files cleaned up successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Cleanup failed'
            ], 500);
        }
    }

    /**
     * Get translation history
     */
    public function getHistory(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'integer|min:1|max:100',
            'language' => 'string|in:es,fr,de,pt,it',
            'session_id' => 'string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $limit = $request->input('limit', 50);
            $language = $request->input('language');
            $sessionId = $request->input('session_id');

            $history = $this->translationService->getTranslationHistory($limit, $language, $sessionId);

            return response()->json([
                'success' => true,
                'history' => $history,
                'count' => count($history)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to retrieve history'
            ], 500);
        }
    }

    /**
     * Clear translation history
     */
    public function clearHistory(): JsonResponse
    {
        try {
            \App\Models\TranslationHistory::truncate();
            return response()->json([
                'success' => true,
                'message' => 'Translation history cleared successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to clear history'
            ], 500);
        }
    }

    /**
     * Update translation history with audio file paths
     */
    protected function updateHistoryWithAudioFiles(string $sessionId, array $audioFiles): void
    {
        try {
            foreach ($audioFiles as $language => $audioData) {
                if ($audioData['success']) {
                    \App\Models\TranslationHistory::where('session_id', $sessionId)
                        ->where('target_language', $language)
                        ->update(['audio_file_path' => $audioData['file_path']]);
                }
            }
        } catch (Exception $e) {
            Log::error('Failed to update history with audio files: ' . $e->getMessage());
        }
    }
}
