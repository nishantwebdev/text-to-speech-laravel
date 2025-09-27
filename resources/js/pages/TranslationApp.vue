<template>
  <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
    <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
      <main class="flex w-full max-w-[335px] flex-col overflow-hidden rounded-lg lg:max-w-6xl">
        <!-- Header -->
        <div class="text-center mb-8">
          <h1 class="text-4xl font-bold text-gray-900 mb-2 dark:text-[#EDEDEC]">
            Text Translation & Speech
          </h1>
          <p class="text-lg text-gray-600 dark:text-[#A1A09A]">
            Translate English text to multiple languages and convert to speech
          </p>
        </div>

        <!-- Main Form -->
        <div class="flex-1 rounded-lg bg-white p-6 pb-12 text-[13px] leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:p-8 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] mb-6">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <!-- Text Input -->
          <div>
            <label for="text" class="block text-sm font-medium text-gray-700 mb-2 dark:text-[#A1A09A]">
              English Text
            </label>
            <textarea
              id="text"
              v-model="form.text"
              rows="4"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-[#0a0a0a] dark:border-[#3E3E3A] dark:text-[#EDEDEC]"
              placeholder="Enter your English text here..."
              :maxlength="5000"
            ></textarea>
            <div class="text-sm text-gray-500 mt-1 dark:text-[#A1A09A]">
              {{ form.text.length }}/5000 characters
            </div>
          </div>

          <!-- Language Selection -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-[#A1A09A]">
              Target Languages
            </label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
              <label
                v-for="(lang, code) in supportedLanguages"
                :key="code"
                class="flex items-center space-x-2 cursor-pointer p-2 rounded-md hover:bg-gray-50 dark:hover:bg-[#0a0a0a] transition-colors"
              >
                <input
                  type="checkbox"
                  :value="code"
                  v-model="form.targetLanguages"
                  class="rounded border-gray-300 text-red-600 focus:ring-red-500 dark:border-[#3E3E3A]"
                />
                <span class="text-sm text-gray-900 dark:text-[#EDEDEC]">{{ lang.flag }} {{ lang.name }}</span>
              </label>
            </div>
          </div>

          <!-- Voice Settings -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Gender Selection -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-[#A1A09A]">
                Voice Gender
              </label>
              <select
                v-model="form.gender"
                class="w-full px-3 py-2 pr-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-[#0a0a0a] dark:border-[#3E3E3A] dark:text-[#EDEDEC]"
              >
                <option value="female">Female</option>
                <option value="male">Male</option>
              </select>
            </div>

            <!-- Pitch Control -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-[#A1A09A]">
                Pitch: {{ form.pitch }}
              </label>
              <input
                type="range"
                v-model="form.pitch"
                min="-20"
                max="20"
                step="0.1"
                class="w-full accent-red-600"
              />
            </div>

            <!-- Speaking Rate -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2 dark:text-[#A1A09A]">
                Speed: {{ form.speakingRate }}x
              </label>
              <input
                type="range"
                v-model="form.speakingRate"
                min="0.25"
                max="4.0"
                step="0.1"
                class="w-full accent-red-600"
              />
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-4">
            <button
              type="submit"
              :disabled="loading || !form.text.trim()"
              class="flex-1 inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition-colors"
            >
              <span v-if="loading" class="flex items-center justify-center">
                <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
              </span>
              <span v-else>Translate & Generate Speech</span>
            </button>
            
            <button
              type="button"
              @click="resetForm"
              class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-colors"
            >
              Reset
            </button>
          </div>
        </form>
        </div>

        <!-- Navigation to History -->
        <div class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-6 mb-6 dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-xl font-semibold text-gray-900 dark:text-[#EDEDEC]">Translation History</h2>
              <p class="text-gray-600 dark:text-[#A1A09A]">View and manage your past translations</p>
            </div>
            <a
              href="/history"
              class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
              </svg>
              View History
            </a>
          </div>
        </div>

        <!-- Results Section -->
        <div v-if="results.length > 0" class="space-y-6">
          <h2 class="text-2xl font-bold text-gray-900 dark:text-[#EDEDEC]">Results</h2>
          
          <div
            v-for="result in results"
            :key="result.language"
            class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-6 dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]"
          >
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-lg font-semibold text-gray-900 flex items-center dark:text-[#EDEDEC]">
                {{ result.languageName }} {{ result.flag }}
              </h3>
              <div class="flex space-x-2">
                <button
                  v-if="result.audioUrl"
                  @click="playAudio(result.audioUrl)"
                  class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-colors"
                >
                  <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                  </svg>
                  Play Audio
                </button>
                <button
                  v-if="result.audioUrl"
                  @click="downloadAudio(result.audioUrl, result.languageName)"
                  class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-colors"
                >
                  <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                  </svg>
                  Download
                </button>
              </div>
            </div>
            
            <div class="space-y-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-[#A1A09A]">
                  Translated Text:
                </label>
                <div class="text-gray-900 bg-gray-50 p-3 rounded-md dark:bg-[#0a0a0a] dark:text-[#EDEDEC]">
                  <p v-if="!expandedResults[result.language] && result.translatedText.length > 300" class="whitespace-pre-wrap break-words">
                    {{ result.translatedText.substring(0, 300) }}...
                  </p>
                  <p v-else class="whitespace-pre-wrap break-words">{{ result.translatedText }}</p>
                  <button 
                    v-if="result.translatedText.length > 300"
                    @click="toggleResultExpansion(result.language)"
                    class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mt-1"
                  >
                    {{ expandedResults[result.language] ? 'Show Less' : 'Show More' }}
                  </button>
                </div>
              </div>
              
              <div v-if="result.audioUrl" class="mt-4">
                <audio
                  :ref="`audio-${result.language}`"
                  :src="result.audioUrl"
                  controls
                  class="w-full"
                ></audio>
              </div>
            </div>
          </div>
        </div>

        <!-- Error Messages -->
        <div v-if="error" class="bg-red-50 border border-red-200 rounded-md p-4 dark:bg-red-900/10 dark:border-red-800">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Error</h3>
              <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                {{ error }}
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

// Form data
const form = reactive({
  text: '',
  targetLanguages: [] as string[],
  gender: 'female',
  pitch: 0.0,
  speakingRate: 1.0
})

// Component state
const loading = ref(false)
const error = ref('')
const results = ref<any[]>([])
const expandedResults = ref<Record<string, boolean>>({})
const supportedLanguages = ref<Record<string, { name: string; flag: string }>>({
  es: { name: 'Spanish', flag: '🇪🇸' },
  fr: { name: 'French', flag: '🇫🇷' },
  de: { name: 'German', flag: '🇩🇪' },
  pt: { name: 'Portuguese', flag: '🇵🇹' },
  it: { name: 'Italian', flag: '🇮🇹' }
})

// Methods
const handleSubmit = async () => {
  if (!form.text.trim()) {
    error.value = 'Please enter some text to translate'
    return
  }

  if (form.targetLanguages.length === 0) {
    error.value = 'Please select at least one target language'
    return
  }

  loading.value = true
  error.value = ''
  results.value = []

  try {
    const response = await axios.post('/api/translation/translate-and-speak', {
      text: form.text,
      target_languages: form.targetLanguages,
      gender: form.gender,
      pitch: parseFloat(form.pitch.toString()),
      speaking_rate: parseFloat(form.speakingRate.toString())
    })

    if (response.data.success) {
      // Process results
      const processedResults = []
      
      for (const [lang, translation] of Object.entries(response.data.translations)) {
        if ((translation as any).success && response.data.audio_files[lang]?.success) {
          processedResults.push({
            language: lang,
            languageName: supportedLanguages.value[lang].name,
            flag: supportedLanguages.value[lang].flag,
            translatedText: (translation as any).translated_text,
            audioUrl: response.data.audio_files[lang].url
          })
        }
      }
      
      results.value = processedResults
    } else {
      error.value = 'Translation and speech generation failed. Please try again.'
    }
  } catch (err) {
    console.error('Error:', err)
    error.value = 'An error occurred while processing your request. Please try again.'
  } finally {
    loading.value = false
  }
}

const resetForm = () => {
  form.text = ''
  form.targetLanguages = ['es', 'pt'] as string[]
  form.gender = 'female'
  form.pitch = 0.0
  form.speakingRate = 1.0
  error.value = ''
  results.value = []
}

const playAudio = (url: string) => {
  const audio = new Audio(url)
  audio.play().catch(err => {
    console.error('Error playing audio:', err)
    error.value = 'Error playing audio'
  })
}

const downloadAudio = (url: string, languageName: string) => {
  const link = document.createElement('a')
  link.href = url
  link.download = `translation-${languageName.toLowerCase()}.mp3`
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

const toggleResultExpansion = (language: string) => {
  expandedResults.value[language] = !expandedResults.value[language]
}


onMounted(() => {
  // Initialize form with default values
  form.targetLanguages = ['es','pt'] as string[]
})
</script>
