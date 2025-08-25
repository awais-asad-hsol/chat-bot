<template>
    <div>
      <!-- Floating Bot Button -->
      <button
        @click="toggleChat"
        class="fixed bottom-6 right-6 bg-gradient-to-r from-blue-500 to-indigo-600 hover:scale-110 transform transition p-4 rounded-full shadow-xl text-white text-2xl"
      >
        💬
      </button>
  
      <!-- Chat Window -->
      <div
        v-if="showChat"
        class="fixed bottom-20 right-6 w-96 bg-white text-gray-900 rounded-2xl shadow-2xl flex flex-col overflow-hidden"
      >
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-3 font-semibold flex justify-between items-center">
          <div class="flex items-center gap-2">
            <span class="text-2xl">🤖</span> FAQ Bot
          </div>
          <button @click="toggleChat" class="hover:opacity-80">✖</button>
        </div>
  
        <!-- Messages -->
        <div class="flex-1 p-4 overflow-y-auto max-h-96 space-y-4">
          <div v-for="(m,i) in messages" :key="i" class="flex"
               :class="m.role==='user' ? 'justify-end' : 'justify-start'">
            <div class="flex items-end gap-2 max-w-[80%]">
              <!-- Bot Avatar -->
              <span v-if="m.role==='bot'" class="text-2xl">🤖</span>
              <div
                v-if="m.content !== '__typing__'"
                :class="m.role==='user'
                  ? 'bg-blue-500 text-white rounded-xl px-3 py-2'
                  : 'bg-gray-200 text-black rounded-xl px-3 py-2'"
              >
                {{ m.content }}
              </div>
  
              <!-- Typing indicator -->
              <div v-else class="bg-gray-200 text-black rounded-xl px-3 py-2 typing-indicator">
                Typing
              </div>
  
              <!-- User Avatar -->
              <span v-if="m.role==='user'" class="text-2xl">👤</span>
            </div>
          </div>
        </div>
  
        <!-- Input -->
        <div class="p-3 border-t flex items-center bg-gray-50">
          <input
            v-model="input"
            @keyup.enter="sendMessage"
            class="flex-1 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400"
            placeholder="Type your question..."
          />
          <button
            @click="sendMessage"
            class="ml-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-4 py-2 rounded-lg"
          >
            ➤
          </button>
        </div>
      </div>
    </div>
</template>
  
<script setup>
import { ref } from 'vue'

const showChat = ref(false)
const messages = ref([])
const input = ref('')

function toggleChat() {
showChat.value = !showChat.value
}

async function sendMessage() {
  if (!input.value.trim()) return

  const userMessage = { role: 'user', content: input.value }
  messages.value.push(userMessage)

  const payload = { message: input.value }
  input.value = '' // clear after saving

  // add typing indicator
  const typingMessage = { role: 'bot', content: '__typing__' }
  messages.value.push(typingMessage)

  const chat = 'chat-ollama' // or 'chat' for OpenAI
  try {
    const res = await fetch(`/api/${chat}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })

    const data = await res.json()

    // push real bot response
    messages.value.push({ role: 'bot', content: data.answer || '⚠️ No answer found.' })
  } catch (err) {
    messages.value.push({ role: 'bot', content: '⚠️ Error connecting to server.' })
  } finally {
    // ✅ always remove typing indicator
    messages.value = messages.value.filter(m => m !== typingMessage)
  }
}

</script>

<style>
/* Typing dots animation */
.typing-indicator::after {
content: '...';
animation: dots 1.5s steps(3, end) infinite;
}

@keyframes dots {
0% { content: ''; }
33% { content: '.'; }
66% { content: '..'; }
100% { content: '...'; }
}
</style>
  