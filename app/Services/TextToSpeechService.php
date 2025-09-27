<?php

namespace App\Services;

use Google\Cloud\TextToSpeech\V1\AudioConfig;
use Google\Cloud\TextToSpeech\V1\AudioEncoding;
use Google\Cloud\TextToSpeech\V1\SynthesisInput;
use Google\Cloud\TextToSpeech\V1\Client\TextToSpeechClient;
use Google\Cloud\TextToSpeech\V1\VoiceSelectionParams;
use Google\Cloud\TextToSpeech\V1\SsmlVoiceGender;
use Google\Cloud\TextToSpeech\V1\SynthesizeSpeechRequest;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TextToSpeechService
{
    protected $ttsClient;
    protected $voiceSettings = [
        'male' => [
            'en-US' => ['name' => 'en-US-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE],
            'es-ES' => ['name' => 'es-ES-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE],
            'fr-FR' => ['name' => 'fr-FR-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE],
            'de-DE' => ['name' => 'de-DE-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE],
            'pt-PT' => ['name' => 'pt-PT-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE],
            'it-IT' => ['name' => 'it-IT-Standard-B', 'ssml_gender' => SsmlVoiceGender::MALE]
        ],
        'female' => [
            'en-US' => ['name' => 'en-US-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE],
            'es-ES' => ['name' => 'es-ES-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE],
            'fr-FR' => ['name' => 'fr-FR-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE],
            'de-DE' => ['name' => 'de-DE-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE],
            'pt-PT' => ['name' => 'pt-PT-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE],
            'it-IT' => ['name' => 'it-IT-Standard-A', 'ssml_gender' => SsmlVoiceGender::FEMALE]
        ]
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
            
            $this->ttsClient = new TextToSpeechClient([
                'credentials' => $credentialsPath,
                'projectId' => config('services.google.project_id')
            ]);
        } catch (Exception $e) {
            Log::error('Failed to initialize Text-to-Speech client: ' . $e->getMessage());
            throw new Exception('Text-to-Speech service initialization failed');
        }
    }

    /**
     * Convert text to speech
     */
    public function synthesize(string $text, string $language = 'en-US', string $gender = 'female', 
                             float $pitch = 0.0, float $speakingRate = 1.0): array
    {
        try {
            if (empty(trim($text))) {
                throw new Exception("Text cannot be empty");
            }

            // Validate language and gender
            if (!isset($this->voiceSettings[$gender][$language])) {
                throw new Exception("Unsupported language-gender combination: {$language}-{$gender}");
            }

            $voiceConfig = $this->voiceSettings[$gender][$language];

            // Create synthesis input
            $synthesisInput = new SynthesisInput();
            $synthesisInput->setText($text);

            // Create voice selection
            $voice = new VoiceSelectionParams();
            $voice->setLanguageCode($language);
            $voice->setName($voiceConfig['name']);
            $voice->setSsmlGender($voiceConfig['ssml_gender']);

            // Create audio config
            $audioConfig = new AudioConfig();
            $audioConfig->setAudioEncoding(AudioEncoding::MP3);
            $audioConfig->setPitch($pitch);
            $audioConfig->setSpeakingRate($speakingRate);

            // Create synthesize speech request
            $request = new SynthesizeSpeechRequest();
            $request->setInput($synthesisInput);
            $request->setVoice($voice);
            $request->setAudioConfig($audioConfig);

            // Perform synthesis
            $response = $this->ttsClient->synthesizeSpeech($request);

            // Save audio file
            $filename = 'tts_' . $gender . '_' . $language . '_' . time() . '_' . uniqid() . '.mp3';
            $filePath = 'audio/' . $filename;
            
            Storage::disk('public')->put($filePath, $response->getAudioContent());

            return [
                'success' => true,
                'text' => $text,
                'language' => $language,
                'gender' => $gender,
                'pitch' => $pitch,
                'speaking_rate' => $speakingRate,
                'filename' => $filename,
                'file_path' => $filePath,
                'url' => Storage::disk('public')->url($filePath)
            ];

        } catch (Exception $e) {
            Log::error('Text-to-Speech synthesis failed: ' . $e->getMessage(), [
                'text' => $text,
                'language' => $language,
                'gender' => $gender
            ]);

            return [
                'success' => false,
                'error' => 'Text-to-Speech synthesis failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Convert translated text to speech for multiple languages
     */
    public function synthesizeMultiple(array $translations, string $gender = 'female', 
                                     float $pitch = 0.0, float $speakingRate = 1.0): array
    {
        $results = [];
        $errors = [];

        foreach ($translations as $language => $translation) {
            if (!$translation['success']) {
                $errors[$language] = $translation['error'];
                continue;
            }

            $result = $this->synthesize(
                $translation['translated_text'],
                $this->getLanguageCode($language),
                $gender,
                $pitch,
                $speakingRate
            );

            if ($result['success']) {
                $results[$language] = $result;
            } else {
                $errors[$language] = $result['error'];
            }
        }

        return [
            'success' => count($results) > 0,
            'syntheses' => $results,
            'errors' => $errors
        ];
    }

    /**
     * Get supported voice settings
     */
    public function getVoiceSettings(): array
    {
        return $this->voiceSettings;
    }

    /**
     * Get language code for TTS
     */
    private function getLanguageCode(string $language): string
    {
        $languageMap = [
            'es' => 'es-ES',
            'fr' => 'fr-FR',
            'de' => 'de-DE',
            'pt' => 'pt-PT',
            'it' => 'it-IT'
        ];

        return $languageMap[$language] ?? 'en-US';
    }

    /**
     * Clean up old audio files
     */
    public function cleanupOldFiles(int $hoursOld = 24): void
    {
        try {
            $files = Storage::disk('public')->files('audio');
            $cutoffTime = now()->subHours($hoursOld);

            foreach ($files as $file) {
                if (Storage::disk('public')->lastModified($file) < $cutoffTime->timestamp) {
                    Storage::disk('public')->delete($file);
                }
            }
        } catch (Exception $e) {
            Log::error('Failed to cleanup old audio files: ' . $e->getMessage());
        }
    }
}
