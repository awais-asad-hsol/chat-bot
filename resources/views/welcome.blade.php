<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>FAQ Bot</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 to-slate-700 text-white min-h-screen flex flex-col">

  <!-- Header -->
  <header class="py-6 text-center">
    <h1 class="text-4xl font-bold">🤖 Welcome to Your AI FAQ Bot</h1>
    <p class="mt-2 text-lg opacity-80">Built with Laravel 12 + Vue 3 + Redis + OpenAI</p>
  </header>

  <!-- Hero Section -->
  <div class="flex-1 flex items-center justify-center px-6">
    <div class="grid md:grid-cols-2 gap-8 max-w-6xl items-center">
      <!-- Left Content -->
      <div>
        <h2 class="text-3xl font-semibold mb-4">Ask Questions. Get Instant Answers.</h2>
        <p class="opacity-80 mb-6">
          This chatbot uses modern <span class="font-bold">RAG AI</span> techniques.
          It fetches answers from your FAQs stored in MySQL, searches with Redis vectors,
          and delivers precise replies via GPT.
        </p>
        <ul class="space-y-3 text-lg">
          <li>✅ Smart FAQ Retrieval</li>
          <li>✅ Lightning-fast Redis Search</li>
          <li>✅ Powered by OpenAI</li>
        </ul>
      </div>

      <!-- Right Image -->
      <div class="flex justify-center">
        <img src="https://cdn-icons-png.flaticon.com/512/4712/4712035.png"
             alt="AI Bot"
             class="w-72 h-72 drop-shadow-xl animate-bounce-slow">
      </div>
    </div>
  </div>

  <!-- Vue Mount -->
  <div id="app"></div>

  <!-- Footer -->
  <footer class="text-center py-4 border-t border-white/10 text-sm">
    &copy; {{ date('Y') }} FAQ Bot Demo. All rights reserved.
  </footer>
</body>
</html>
