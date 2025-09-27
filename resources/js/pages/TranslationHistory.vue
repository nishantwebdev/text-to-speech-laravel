<template>
  <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
    <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
      <main class="flex w-full max-w-[335px] flex-col overflow-hidden rounded-lg lg:max-w-6xl">
        <!-- Header -->
        <div class="text-center mb-8">
          <h1 class="text-4xl font-bold text-gray-900 mb-2 dark:text-[#EDEDEC]">
            Translation History
          </h1>
          <p class="text-lg text-gray-600 dark:text-[#A1A09A]">
            View and manage your translation history
          </p>
          
          <!-- Navigation -->
          <div class="mt-4">
            <a
              href="/translation"
              class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
              </svg>
              Back to Translation
            </a>
          </div>
        </div>

        <!-- History Controls -->
        <div class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-6 mb-6 dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap gap-4">
              <!-- Language Filter -->
              <select
                v-model="historyFilter.language"
                @change="loadHistory"
                class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-[#0a0a0a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] cursor-pointer"
              >
                <option value="">All Languages</option>
                <option value="es">Spanish 🇪🇸</option>
                <option value="fr">French 🇫🇷</option>
                <option value="de">German 🇩🇪</option>
                <option value="pt">Portuguese 🇵🇹</option>
                <option value="it">Italian 🇮🇹</option>
              </select>
              
              <!-- Limit Filter -->
              <select
                v-model="historyFilter.limit"
                @change="loadHistory"
                class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-[#0a0a0a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] cursor-pointer"
              >
                <option value="10">Last 10</option>
                <option value="25">Last 25</option>
                <option value="50">Last 50</option>
                <option value="100">Last 100</option>
              </select>
            </div>
            
            <div class="flex gap-2">
              <button
                @click="loadHistory"
                :disabled="loadingHistory"
                class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white disabled:opacity-50 cursor-pointer transition-colors"
              >
                <span v-if="loadingHistory" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Loading...
                </span>
                <span v-else>Refresh</span>
              </button>
              
              <button
                @click="clearHistory"
                :disabled="loadingHistory"
                class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white disabled:opacity-50 cursor-pointer transition-colors"
              >
                Clear History
              </button>
            </div>
          </div>
        </div>

        <!-- History List -->
        <div v-if="history.length > 0" class="space-y-4">
          <div class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-6 dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
            <h2 class="text-xl font-semibold text-gray-900 mb-4 dark:text-[#EDEDEC]">
              Translation History ({{ history.length }} entries)
            </h2>
          
            <div class="space-y-4 max-h-96 overflow-y-auto">
              <div
                v-for="item in history"
                :key="item.id"
                class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors dark:border-[#3E3E3A] dark:hover:bg-[#0a0a0a]"
              >
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center mb-2">
                      <span class="text-sm font-medium text-gray-600 mr-2 dark:text-[#A1A09A]">
                        {{ supportedLanguages[item.target_language]?.flag }} {{ item.language_name }}
                      </span>
                      <span class="text-xs text-gray-500 dark:text-[#A1A09A]">
                        {{ formatDate(item.created_at) }}
                      </span>
                      <span v-if="item.session_id" class="text-xs text-gray-400 ml-2 dark:text-[#706f6c]">
                        Session: {{ item.session_id }}
                      </span>
                    </div>
                  
                  <div class="space-y-3">
                    <div>
                      <label class="block text-xs font-medium text-gray-500 mb-1 dark:text-[#A1A09A]">Original Text:</label>
                      <div class="text-sm text-gray-900 bg-gray-50 p-3 rounded border dark:bg-[#0a0a0a] dark:text-[#EDEDEC] dark:border-[#3E3E3A]">
                        <p v-if="!expandedText[`original-${item.id}`] && item.original_text.length > 200" class="whitespace-pre-wrap break-words">
                          {{ item.original_text.substring(0, 200) }}...
                        </p>
                        <p v-else class="whitespace-pre-wrap break-words">{{ item.original_text }}</p>
                        <button 
                          v-if="item.original_text.length > 200"
                          @click="toggleTextExpansion(`original-${item.id}`)"
                          class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mt-1"
                        >
                          {{ expandedText[`original-${item.id}`] ? 'Show Less' : 'Show More' }}
                        </button>
                      </div>
                    </div>
                    
                    <div>
                      <label class="block text-xs font-medium text-gray-500 mb-1 dark:text-[#A1A09A]">Translation:</label>
                      <div class="text-sm text-gray-900 bg-blue-50 p-3 rounded border dark:bg-[#0a0a0a] dark:text-[#EDEDEC] dark:border-[#3E3E3A]">
                        <p v-if="!expandedText[`translated-${item.id}`] && item.translated_text.length > 200" class="whitespace-pre-wrap break-words">
                          {{ item.translated_text.substring(0, 200) }}...
                        </p>
                        <p v-else class="whitespace-pre-wrap break-words">{{ item.translated_text }}</p>
                        <button 
                          v-if="item.translated_text.length > 200"
                          @click="toggleTextExpansion(`translated-${item.id}`)"
                          class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mt-1"
                        >
                          {{ expandedText[`translated-${item.id}`] ? 'Show Less' : 'Show More' }}
                        </button>
                      </div>
                    </div>
                    
                    <div v-if="item.audio_file_path" class="flex items-center space-x-2">
                      <label class="block text-xs font-medium text-gray-500 dark:text-[#A1A09A]">Audio:</label>
                      <button
                        @click="playHistoryAudio(item.audio_file_path)"
                        class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-3 py-1 text-xs leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-colors"
                      >
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                        </svg>
                        Play Audio
                      </button>
                      <button
                        @click="downloadAudio(item.audio_file_path, item.id)"
                        :class="[
                          'inline-flex items-center justify-center rounded-sm border border-black px-3 py-1 text-xs leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-all duration-300',
                          downloadedButtons.has(`download-${item.id}`) 
                            ? 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]' 
                            : 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]'
                        ]"
                      >
                        <svg v-if="downloadedButtons.has(`download-${item.id}`)" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <svg v-else class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        {{ downloadedButtons.has(`download-${item.id}`) ? 'Downloaded!' : 'Download' }}
                      </button>
                    </div>
                  </div>
                </div>
                
                <div class="ml-4 flex flex-col space-y-2">
                  <p class="text-xs text-gray-500 dark:text-[#A1A09A]">Copy to clipboard</p>
                  <div class="flex flex-col space-y-2">
                    <button @click="copyToClipboard(item.original_text, `copy-original-${item.id}`)"                     :class="[
                        'flex items-center justify-center rounded-sm border border-black px-3 py-1 text-xs leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-all duration-300 min-w-24',
                        copiedButtons.has(`copy-original-${item.id}`)
                          ? 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]'
                                          : 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]'
                                      ]">
                      <svg v-if="copiedButtons.has(`copy-original-${item.id}`)" class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                          clip-rule="evenodd"></path>
                      </svg>
                      <svg v-else class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"></path>
                        <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"></path>
                      </svg>
                      <span class="truncate">{{ copiedButtons.has(`copy-original-${item.id}`) ? 'Copied!' : 'Original' }}</span>
                    </button>

                    <button
                      @click="copyToClipboard(item.translated_text, `copy-translated-${item.id}`)"
                      :class="[
                        'flex items-center justify-center rounded-sm border border-black px-3 py-1 text-xs leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-all duration-300 min-w-24',
                        copiedButtons.has(`copy-translated-${item.id}`) 
                          ? 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]' 
                          : 'bg-[#1b1b18] dark:bg-[#eeeeec] dark:text-[#1C1C1A]'
                      ]"
                    >
                      <svg v-if="copiedButtons.has(`copy-translated-${item.id}`)" class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                      </svg>
                      <svg v-else class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"></path>
                        <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"></path>
                      </svg>
                      <span class="truncate">{{ copiedButtons.has(`copy-translated-${item.id}`) ? 'Copied!' : 'Translated' }}</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

        <!-- Empty State -->
        <div v-else-if="!loadingHistory" class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-8 text-center dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
          <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-[#706f6c]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-[#EDEDEC]">No translation history</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-[#A1A09A]">Start translating text to see your history here.</p>
          <div class="mt-6">
            <a
              href="/translation"
              class="inline-flex items-center justify-center rounded-sm border border-black bg-[#1b1b18] px-5 py-1.5 text-sm leading-normal text-white hover:border-black hover:bg-black dark:border-[#eeeeec] dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:border-white dark:hover:bg-white cursor-pointer transition-colors"
            >
              <svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
              </svg>
              Start Translating
            </a>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loadingHistory" class="bg-white rounded-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] p-8 text-center dark:bg-[#161615] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
          <div class="flex items-center justify-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-lg text-gray-600 dark:text-[#A1A09A]">Loading translation history...</span>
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
import { ref, onMounted } from 'vue'
import axios from 'axios'

// Component state
const history = ref<any[]>([])
const loadingHistory = ref(false)
const error = ref('')
const historyFilter = ref({
  language: '',
  limit: 25
})

// Copy button feedback state
const copiedButtons = ref<Set<string>>(new Set())

// Download button feedback state
const downloadedButtons = ref<Set<string>>(new Set())

// Text expansion state for long text
const expandedText = ref<Record<string, boolean>>({})

const supportedLanguages = ref<Record<string, { name: string; flag: string }>>({
  es: { name: 'Spanish', flag: '🇪🇸' },
  fr: { name: 'French', flag: '🇫🇷' },
  de: { name: 'German', flag: '🇩🇪' },
  pt: { name: 'Portuguese', flag: '🇵🇹' },
  it: { name: 'Italian', flag: '🇮🇹' }
})

// Methods
const loadHistory = async () => {
  loadingHistory.value = true
  error.value = ''
  
  try {
    const params = new URLSearchParams()
    if (historyFilter.value.language) {
      params.append('language', historyFilter.value.language)
    }
    if (historyFilter.value.limit) {
      params.append('limit', historyFilter.value.limit.toString())
    }

    const response = await axios.get(`/api/translation/history?${params.toString()}`)
    if (response.data.success) {
      history.value = response.data.history
    } else {
      error.value = 'Failed to load history'
    }
  } catch (err) {
    console.error('Error loading history:', err)
    error.value = 'Failed to load translation history'
  } finally {
    loadingHistory.value = false
  }
}

const clearHistory = async () => {
  if (!confirm('Are you sure you want to clear all translation history? This action cannot be undone.')) {
    return
  }

  loadingHistory.value = true
  try {
    const response = await axios.delete('/api/translation/history')
    if (response.data.success) {
      history.value = []
      error.value = ''
    } else {
      error.value = 'Failed to clear history'
    }
  } catch (err) {
    console.error('Error clearing history:', err)
    error.value = 'Failed to clear translation history'
  } finally {
    loadingHistory.value = false
  }
}

const playHistoryAudio = (audioPath: string) => {
  const audio = new Audio(`/storage/${audioPath}`)
  audio.play().catch(err => {
    console.error('Error playing audio:', err)
    error.value = 'Error playing audio'
  })
}

const downloadAudio = async (audioPath: string, itemId: number) => {
  try {
    const response = await fetch(`/storage/${audioPath}`)
    if (!response.ok) {
      throw new Error('Failed to fetch audio file')
    }
    
    const blob = await response.blob()
    const url = window.URL.createObjectURL(blob)
    
    // Create a temporary link element to trigger download
    const link = document.createElement('a')
    link.href = url
    
    // Extract filename from path or create a default name
    const filename = audioPath.split('/').pop() || `audio_${itemId}.mp3`
    link.download = filename
    
    // Append to body, click, and remove
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    
    // Clean up the URL object
    window.URL.revokeObjectURL(url)
    
    // Show success feedback
    downloadedButtons.value.add(`download-${itemId}`)
    
    // Hide success feedback after 2 seconds
    setTimeout(() => {
      downloadedButtons.value.delete(`download-${itemId}`)
    }, 2000)
    
  } catch (err) {
    console.error('Error downloading audio:', err)
    error.value = 'Failed to download audio file'
  }
}

const copyToClipboard = async (text: string, buttonId: string) => {
  try {
    await navigator.clipboard.writeText(text)
    
    // Show success feedback
    copiedButtons.value.add(buttonId)
    
    // Hide success feedback after 2 seconds
    setTimeout(() => {
      copiedButtons.value.delete(buttonId)
    }, 2000)
    
  } catch (err) {
    console.error('Failed to copy text:', err)
    error.value = 'Failed to copy text'
  }
}

const formatDate = (dateString: string) => {
  const date = new Date(dateString)
  return date.toLocaleString()
}

const toggleTextExpansion = (textId: string) => {
  expandedText.value[textId] = !expandedText.value[textId]
}

onMounted(() => {
  loadHistory()
})
</script>
