<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Financial Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function switchTab(tab) {
            document.getElementById('url-form').classList.add('hidden');
            document.getElementById('pdf-form').classList.add('hidden');
            document.getElementById(tab + '-form').classList.remove('hidden');
            
            document.getElementById('btn-url').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('btn-pdf').classList.remove('bg-blue-600', 'text-white');
            document.getElementById('btn-' + tab).classList.add('bg-blue-600', 'text-white');
        }
    </script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex items-center justify-center font-sans">

    <div class="w-full max-w-4xl p-8 bg-gray-800 rounded-xl shadow-2xl border border-gray-700">
        <h1 class="text-3xl font-bold mb-2 text-center text-blue-400">Financial Intelligence Hub</h1>
        <p class="text-gray-400 text-center mb-8">Select your data source to generate AI insights.</p>

        <div class="flex justify-center mb-8 space-x-4">
            <button id="btn-url" onclick="switchTab('url')" class="px-6 py-2 rounded-full border border-gray-600 hover:bg-gray-700 transition {{ session('active_tab') == 'url' || !session('active_tab') ? 'bg-blue-600 text-white' : '' }}">
                🌐 Scrape Web URL
            </button>
            <button id="btn-pdf" onclick="switchTab('pdf')" class="px-6 py-2 rounded-full border border-gray-600 hover:bg-gray-700 transition {{ session('active_tab') == 'pdf' ? 'bg-blue-600 text-white' : '' }}">
                📄 Upload PDF Report
            </button>
        </div>

        <div id="url-form" class="{{ session('active_tab') == 'pdf' ? 'hidden' : '' }}">
            <form action="{{ route('process') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="type" value="url">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">Target URL</label>
                    <input type="url" name="url" placeholder="https://finance.yahoo.com/..." required 
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 text-white placeholder-gray-500 outline-none">
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-3 rounded-lg transition">
                    🚀 Launch Java Scraper
                </button>
            </form>
        </div>

        <div id="pdf-form" class="{{ session('active_tab') == 'pdf' ? '' : 'hidden' }}">
            <form action="{{ route('process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="type" value="pdf">
                <div class="border-2 border-dashed border-gray-600 rounded-lg p-8 text-center hover:border-blue-500 transition cursor-pointer relative">
                    <input type="file" name="pdf_file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="text-gray-400">
                        <svg class="mx-auto h-12 w-12 text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        <span class="block">Drag & Drop PDF or Click to Upload</span>
                    </div>
                </div>
                <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-semibold py-3 rounded-lg transition">
                    📂 Analyze PDF
                </button>
            </form>
        </div>

        @if(session('result'))
        <div class="mt-8 p-6 bg-gray-900 rounded-lg border border-gray-700 animate-fade-in-up">
            <h3 class="text-lg font-semibold text-green-400 mb-2">✅ AI Analysis Result</h3>
            <div class="prose prose-invert max-w-none text-gray-300 whitespace-pre-line">
                {{ session('result') }}
            </div>
        </div>
        @endif
    </div>
</body>
</html>