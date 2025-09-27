<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Translation Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Google Cloud Translation and Text-to-Speech services
    |
    */

    'default_source_language' => 'en',
    
    'supported_languages' => [
        'es' => [
            'name' => 'Spanish',
            'code' => 'es-ES',
            'flag' => '🇪🇸'
        ],
        'fr' => [
            'name' => 'French',
            'code' => 'fr-FR',
            'flag' => '🇫🇷'
        ],
        'de' => [
            'name' => 'German',
            'code' => 'de-DE',
            'flag' => '🇩🇪'
        ],
        'pt' => [
            'name' => 'Portuguese',
            'code' => 'pt-PT',
            'flag' => '🇵🇹'
        ],
        'it' => [
            'name' => 'Italian',
            'code' => 'it-IT',
            'flag' => '🇮🇹'
        ]
    ],

    'voice_settings' => [
        'genders' => ['male', 'female'],
        'default_gender' => 'female',
        'default_pitch' => 0.0,
        'default_speaking_rate' => 1.0,
        'pitch_range' => [-20.0, 20.0],
        'speaking_rate_range' => [0.25, 4.0]
    ],

    'audio' => [
        'storage_disk' => 'public',
        'storage_path' => 'audio',
        'cleanup_hours' => 24,
        'max_file_size' => 10485760, // 10MB
        'allowed_formats' => ['mp3']
    ],

    'limits' => [
        'max_text_length' => 5000,
        'max_translations_per_request' => 5,
        'rate_limit_per_minute' => 60
    ]
];
