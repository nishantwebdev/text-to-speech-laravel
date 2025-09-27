# Translation & Text-to-Speech Setup Guide

This Laravel application integrates Google Cloud Translation and Text-to-Speech APIs to translate English text to multiple languages and convert the translations to speech.

## Features

- **Multi-language Translation**: Translate English text to Spanish, French, German, Portuguese, and Italian
- **Text-to-Speech**: Convert translated text to audio with customizable voice settings
- **Voice Customization**: Adjust gender, pitch, and speaking rate
- **Modern UI**: Clean, responsive interface built with Vue.js and Tailwind CSS
- **Error Handling**: Comprehensive error handling and user feedback
- **Rate Limiting**: Built-in rate limiting to prevent API abuse

## Setup Instructions

### 1. Install Dependencies

The required Google Cloud packages are already installed:
- `google/cloud-translate`
- `google/cloud-text-to-speech`

### 2. Google Cloud Setup

1. **Create a Google Cloud Project**:
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project or select an existing one

2. **Enable APIs**:
   - Enable the **Cloud Translation API**
   - Enable the **Cloud Text-to-Speech API**

3. **Create Service Account**:
   - Go to IAM & Admin > Service Accounts
   - Create a new service account
   - Download the JSON key file
   - Grant the following roles:
     - Cloud Translation API User
     - Cloud Text-to-Speech API User

4. **Get API Key** (for Translation API):
   - Go to APIs & Services > Credentials
   - Create an API key
   - Restrict the key to Translation API

### 3. Environment Configuration

Add the following variables to your `.env` file:

```env
# Google Cloud Configuration
GOOGLE_CLOUD_PROJECT_ID=text2speech-473408
GOOGLE_TRANSLATE_API_KEY=your-translate-api-key-here
GOOGLE_APPLICATION_CREDENTIALS=storage/app/private/text2speech-473408-f5b7167eaaa5.json
```

**Note**: The credentials path is already configured in `config/services.php` with a fallback to your specific key file. You can either:
1. Set the `GOOGLE_APPLICATION_CREDENTIALS` environment variable, or
2. Leave it unset to use the default path configured in the services file.

### 4. Storage Setup

Ensure the `storage/app/public` directory is linked:

```bash
php artisan storage:link
```

### 5. Database Setup

The application uses SQLite by default. If you want to use a different database:

```bash
# Update .env with your database credentials
# Then run migrations
php artisan migrate
```

## API Endpoints

### Translation & TTS
- `POST /api/translation/translate-and-speak` - Translate and convert to speech
- `POST /api/translation/translate` - Translate text only
- `POST /api/translation/translate-multiple` - Translate to multiple languages
- `POST /api/translation/text-to-speech` - Convert text to speech only
- `GET /api/translation/languages` - Get supported languages
- `POST /api/translation/cleanup` - Clean up old audio files

**Note**: API routes are defined in `routes/api.php` and automatically prefixed with `/api/`

## Usage

1. **Access the Application**:
   - Visit `http://localhost:8000` for the home page
   - Visit `http://localhost:8000/translation` for the translation interface

2. **Using the Interface**:
   - Enter English text (up to 5000 characters)
   - Select target languages
   - Adjust voice settings (gender, pitch, speed)
   - Click "Translate & Generate Speech"
   - Play or download the generated audio files

## Voice Settings

- **Gender**: Male or Female voices
- **Pitch**: Range from -20 to +20 semitones
- **Speaking Rate**: Range from 0.25x to 4.0x speed

## Supported Languages

- Spanish (es-ES)
- French (fr-FR)
- German (de-DE)
- Portuguese (pt-PT)
- Italian (it-IT)

## Error Handling

The application includes comprehensive error handling:

- **Validation Errors**: Input validation with user-friendly messages
- **API Errors**: Graceful handling of Google Cloud API failures
- **Rate Limiting**: 60 requests per minute per IP address
- **File Cleanup**: Automatic cleanup of old audio files

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── TranslationController.php
│   ├── Middleware/
│   │   └── TranslationRateLimit.php
│   └── Requests/
│       └── TranslationRequest.php
├── Services/
│   ├── TranslationService.php
│   └── TextToSpeechService.php
config/
├── services.php
└── translation.php
resources/js/pages/
└── TranslationApp.vue
routes/
└── web.php
```

## Troubleshooting

### Common Issues

1. **"Translation service initialization failed"**:
   - Check your Google Cloud credentials
   - Verify the project ID and API key are correct

2. **"Text-to-Speech service unavailable"**:
   - Ensure the service account has the correct permissions
   - Check that the Text-to-Speech API is enabled

3. **Audio files not playing**:
   - Check browser console for CORS issues
   - Verify the storage link is created (`php artisan storage:link`)

4. **Rate limit exceeded**:
   - Wait 60 seconds before making another request
   - Consider implementing user authentication for higher limits

### Debug Mode

Enable debug mode in `.env`:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

Check the logs in `storage/logs/laravel.log` for detailed error information.

## Security Considerations

- API keys should be kept secure and not committed to version control
- Consider implementing user authentication for production use
- Monitor API usage to avoid unexpected charges
- Implement proper CORS policies for production deployment

## Cost Optimization

- Audio files are automatically cleaned up after 24 hours
- Rate limiting prevents excessive API usage
- Consider implementing caching for frequently translated text
- Monitor your Google Cloud billing for usage patterns
