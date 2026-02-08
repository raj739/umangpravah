<!DOCTYPE html>
<html lang="hi" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI सहचर | उमंगप्रवाह</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rozha+One&family=Tiro+Devanagari+Hindi:ital@0;1&family=Noto+Sans+Devanagari:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Noto Sans Devanagari"', 'sans-serif'],
                        serif: ['"Tiro Devanagari Hindi"', 'serif'],
                        display: ['"Rozha One"', 'serif'],
                    },
                    colors: {
                        paper: { 50: '#fdfbf7', 100: '#fcf6e9', 200: '#f5e8c8', 800: '#292524', 900: '#1c1917' },
                        ink: { 400: '#a8a29e', 600: '#57534e', 900: '#0c0a09' },
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f' }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'spin-slow': 'spin 3s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Base Texture */
        body {
            background-color: #fdfbf7;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.03'/%3E%3C/svg%3E");
        }
        .dark body {
            background-color: #0c0a09;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
        }
        
        /* Glass Utilities */
        .glass-nav { background: rgba(253, 251, 247, 0.85); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(217, 119, 6, 0.1); }
        .dark .glass-nav { background: rgba(12, 10, 9, 0.85); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .dark .glass-panel {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Loading Spinner */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid #6366f1;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        /* Toast Animation */
        .toast-enter { transform: translateY(100%); opacity: 0; }
        .toast-enter-active { transform: translateY(0); opacity: 1; transition: all 0.3s ease-out; }
    </style>
</head>

<body class="text-ink-600 dark:text-gray-300 antialiased transition-colors duration-500 flex flex-col min-h-screen">

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-[110] flex flex-col gap-3"></div>

    <!-- Navigation -->
    <nav class="fixed w-full glass-nav z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="index.html" class="flex items-center gap-3 cursor-pointer group">
                    <img src="logo.jpg" alt="Logo" class="w-10 h-10 rounded-lg object-cover border border-brand-200 dark:border-stone-700 shadow-sm">
                    <div>
                        <span class="font-display text-2xl text-ink-900 dark:text-white tracking-wide">उमंगप्रवाह</span>
                    </div>
                </a>

                <!-- Desktop Links -->
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                    <a href="padhya.html" class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">पद्य</a>
                    <a href="stories.html" class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">कहानियाँ</a>
                    <a href="ekanki.html" class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">एकांकी</a>
                    <a href="articles.html" class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">लेख</a>
                    <a href="ai-tools.html" class="text-indigo-600 font-bold border-b-2 border-indigo-600 pb-1 flex items-center gap-1"><i data-lucide="sparkles" class="w-3 h-3"></i> AI सहचर</a>
                    
                    <!-- Tools -->
                    <div class="flex items-center gap-2 border-l border-brand-200 dark:border-stone-700 pl-4 ml-2">
                        <button onclick="document.documentElement.classList.toggle('dark')" class="p-2 hover:bg-brand-50 dark:hover:bg-stone-800 rounded-full transition-colors">
                            <i data-lucide="sun-moon" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-ink-900 dark:text-white focus:outline-none">
                    <i data-lucide="menu" class="h-7 w-7"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-paper-50 dark:bg-stone-900 border-t border-brand-200 dark:border-stone-700 shadow-xl absolute w-full left-0 z-40">
            <div class="p-4 space-y-3">
                <a href="padhya.html" class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800">पद्य</a>
                <a href="stories.html" class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800">कहानियाँ</a>
                <a href="ekanki.html" class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800">एकांकी</a>
                <a href="articles.html" class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800">लेख</a>
                <a href="ai-tools.html" class="block px-4 py-2 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 font-bold">✨ AI सहचर</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-indigo-50 dark:bg-stone-950 border-b border-indigo-100 dark:border-stone-800">
        <!-- Animated Background Elements -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-indigo-200/40 dark:bg-indigo-900/10 rounded-full blur-[100px] animate-float"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-200/40 dark:bg-purple-900/10 rounded-full blur-[100px] animate-float" style="animation-delay: 2s;"></div>

        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <div class="inline-flex items-center justify-center p-3 mb-6 bg-white dark:bg-stone-800 rounded-2xl shadow-sm text-indigo-600">
                <i data-lucide="bot" class="w-8 h-8"></i>
            </div>
            <h1 class="text-5xl md:text-6xl font-display text-ink-900 dark:text-white mb-6">डिजिटल साहित्य सहचर</h1>
            <p class="text-xl text-ink-600 dark:text-gray-300 max-w-2xl mx-auto font-serif leading-relaxed">
                "कृत्रिम बुद्धिमत्ता और मानवीय संवेदनाओं का अनूठा संगम। अपनी कल्पना को शब्दों का रूप दें।"
            </p>
        </div>
    </section>

    <!-- AI Tools Grid -->
    <section class="py-16 flex-grow bg-white dark:bg-stone-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8">
                
                <!-- Tool 1: Sahitya Srijan (Creation) -->
                <div class="glass-panel p-8 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col h-full border-t-4 border-indigo-500">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="p-4 bg-indigo-100 dark:bg-indigo-900/30 rounded-2xl text-indigo-600 dark:text-indigo-400">
                            <i data-lucide="pen-tool" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-ink-900 dark:text-white font-display">साहित्य सृजन</h2>
                            <p class="text-sm text-ink-500 dark:text-gray-400">AI की सहायता से नई रचनाएँ लिखें</p>
                        </div>
                    </div>

                    <div class="space-y-5 flex-grow">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-ink-700 dark:text-gray-300 mb-2">विधा (Genre)</label>
                                <select id="srijanGenre" class="w-full bg-paper-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-xl px-4 py-3 text-ink-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all cursor-pointer appearance-none">
                                    <option value="poem">कविता (Poem)</option>
                                    <option value="story">लघु कथा (Short Story)</option>
                                    <option value="doha">दोहे (Couplets)</option>
                                    <option value="shayari">शायरी (Shayari)</option>
                                    <option value="haiku">हाइकु (Haiku)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-ink-700 dark:text-gray-300 mb-2">विषय (Topic)</label>
                                <input type="text" id="srijanTopic" placeholder="उदा. बारिश, बचपन, प्रेम..." class="w-full bg-paper-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-xl px-4 py-3 text-ink-900 dark:text-white placeholder-ink-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            </div>
                        </div>

                        <!-- Result Area -->
                        <div id="srijanResult" class="hidden p-6 rounded-2xl bg-indigo-50 dark:bg-stone-900 border border-indigo-100 dark:border-stone-800 min-h-[150px]">
                            <div class="font-serif text-lg text-ink-800 dark:text-indigo-100 leading-loose whitespace-pre-wrap"></div>
                        </div>
                    </div>

                    <button onclick="generateLiterature()" id="srijanBtn" class="mt-8 w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 dark:shadow-none transition-all transform active:scale-95 flex items-center justify-center gap-2 group">
                        <span class="group-hover:hidden flex items-center gap-2"><i data-lucide="wand-2" class="w-5 h-5"></i> रचना करें</span>
                        <span class="hidden group-hover:inline">अभी रचना करें</span>
                        <div id="srijanSpinner" class="spinner hidden"></div>
                    </button>
                </div>

                <!-- Tool 2: Shabd Mitr (Meaning) -->
                <div class="glass-panel p-8 rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col h-full border-t-4 border-purple-500">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="p-4 bg-purple-100 dark:bg-purple-900/30 rounded-2xl text-purple-600 dark:text-purple-400">
                            <i data-lucide="book-open-check" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-ink-900 dark:text-white font-display">शब्द मित्र</h2>
                            <p class="text-sm text-ink-500 dark:text-gray-400">कठिन शब्दों के अर्थ और प्रयोग जानें</p>
                        </div>
                    </div>

                    <div class="space-y-5 flex-grow">
                        <div>
                            <label class="block text-sm font-bold text-ink-700 dark:text-gray-300 mb-2">शब्द (Word)</label>
                            <div class="relative">
                                <input type="text" id="shabdInput" placeholder="उदा. जिजीविषा, कृतज्ञ, विडंबना..." class="w-full bg-paper-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-xl px-4 py-3 pl-11 text-ink-900 dark:text-white placeholder-ink-400 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                                <i data-lucide="search" class="absolute left-3.5 top-3.5 w-5 h-5 text-ink-400"></i>
                            </div>
                        </div>

                        <!-- Result Area -->
                        <div id="shabdResult" class="hidden p-6 rounded-2xl bg-purple-50 dark:bg-stone-900 border border-purple-100 dark:border-stone-800 min-h-[150px]">
                            <div class="text-ink-800 dark:text-purple-100 leading-relaxed"></div>
                        </div>
                    </div>

                    <button onclick="explainWord()" id="shabdBtn" class="mt-8 w-full py-4 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold shadow-lg shadow-purple-200 dark:shadow-none transition-all transform active:scale-95 flex items-center justify-center gap-2">
                        <span>🔍 अर्थ खोजें</span>
                        <div id="shabdSpinner" class="spinner hidden"></div>
                    </button>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-paper-100 dark:bg-stone-950 pt-16 pb-8 border-t border-brand-200 dark:border-stone-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="font-display text-2xl text-ink-900 dark:text-white">उमंगप्रवाह</span>
                <p class="text-ink-600 dark:text-gray-400 mt-4 text-sm">साहित्य और तकनीक का संगम।</p>
                <div class="mt-8 pt-8 border-t border-brand-200 dark:border-stone-800 text-sm text-ink-500">
                    &copy; 2024 उमंगप्रवाह. सर्वाधिकार सुरक्षित।
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Logic -->
    <script>
        // Init Icons
        lucide.createIcons();

        // Navbar Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => { menu.classList.toggle('hidden'); });
        }

        // --- GEMINI API INTEGRATION ---
        const apiKey = ""; // API Key will be injected by the environment

        // 1. Generate Literature Logic
        async function generateLiterature() {
            const genre = document.getElementById('srijanGenre').value;
            const topic = document.getElementById('srijanTopic').value;
            const resultBox = document.getElementById('srijanResult');
            const resultText = resultBox.querySelector('div');
            const btn = document.getElementById('srijanBtn');
            const spinner = document.getElementById('srijanSpinner');
            const btnTextSpan = btn.querySelector('span'); // Adjust selector as needed

            if (!topic) {
                showToast("कृपया एक विषय (Topic) लिखें।", "error");
                return;
            }

            // UI Loading
            btn.disabled = true;
            btn.classList.add('opacity-75');
            spinner.classList.remove('hidden');
            resultBox.classList.add('hidden');

            // Construct Prompt
            let systemPrompt = "You are a renowned Hindi literature expert. Respond in pure, evocative Hindi Devanagari script only.";
            let userPrompt = "";

            if (genre === 'poem') userPrompt = `Write a short, beautiful Hindi poem (Kavita) about '${topic}'. Use metaphors. Keep it under 10 lines.`;
            else if (genre === 'story') userPrompt = `Write a very short Hindi story (Laghu Kahani) about '${topic}'. Include a moral. Keep it under 100 words.`;
            else if (genre === 'doha') userPrompt = `Write two Hindi Dohas in the style of Kabir/Rahim about '${topic}' with their meaning.`;
            else if (genre === 'shayari') userPrompt = `Write a soulful Hindi/Urdu Shayari about '${topic}'.`;
            else if (genre === 'haiku') userPrompt = `Write a Hindi Haiku (5-7-5 syllables) about '${topic}'.`;

            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ parts: [{ text: userPrompt }] }],
                        systemInstruction: { parts: [{ text: systemPrompt }] }
                    })
                });

                if (!response.ok) throw new Error('API Error');

                const data = await response.json();
                const generatedText = data.candidates?.[0]?.content?.parts?.[0]?.text || "क्षमा करें, रचना नहीं हो सकी।";

                // Format: Replace **bold** with HTML tags
                const formattedHtml = generatedText.replace(/\*\*(.*?)\*\*/g, '<strong class="text-indigo-700 dark:text-indigo-300">$1</strong>');
                
                resultText.innerHTML = formattedHtml;
                resultBox.classList.remove('hidden');
            } catch (error) {
                console.error(error);
                showToast("कनेक्शन त्रुटि। कृपया पुनः प्रयास करें।", "error");
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-75');
                spinner.classList.add('hidden');
            }
        }

        // 2. Explain Word Logic
        async function explainWord() {
            const word = document.getElementById('shabdInput').value;
            const resultBox = document.getElementById('shabdResult');
            const resultText = resultBox.querySelector('div');
            const btn = document.getElementById('shabdBtn');
            const spinner = document.getElementById('shabdSpinner');

            if (!word) {
                showToast("कृपया एक शब्द (Word) लिखें।", "error");
                return;
            }

            // UI Loading
            btn.disabled = true;
            btn.classList.add('opacity-75');
            spinner.classList.remove('hidden');
            resultBox.classList.add('hidden');

            const prompt = `Explain the Hindi word '${word}' concisely in Hindi. 
            Format exactly as:
            **अर्थ:** [Meaning]
            **पर्याय:** [2 synonyms]
            **वाक्य:** [1 sentence usage]`;

            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        contents: [{ parts: [{ text: prompt }] }]
                    })
                });

                if (!response.ok) throw new Error('API Error');

                const data = await response.json();
                const text = data.candidates?.[0]?.content?.parts?.[0]?.text || "अर्थ नहीं मिला।";

                const formattedHtml = text
                    .replace(/\*\*(.*?)\*\*/g, '<strong class="text-purple-700 dark:text-purple-300">$1</strong>')
                    .replace(/\n/g, '<br>');

                resultText.innerHTML = formattedHtml;
                resultBox.classList.remove('hidden');
            } catch (error) {
                console.error(error);
                showToast("त्रुटि आई।", "error");
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-75');
                spinner.classList.add('hidden');
            }
        }

        // --- UI Utilities ---
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const bgClass = type === 'success' ? 'bg-indigo-50 dark:bg-indigo-900 border-indigo-200' : 'bg-red-50 dark:bg-red-900 border-red-200';
            const textClass = type === 'success' ? 'text-indigo-800 dark:text-indigo-100' : 'text-red-800 dark:text-red-100';
            const iconName = type === 'success' ? 'check-circle' : 'alert-circle';

            toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg backdrop-blur-sm toast-enter ${bgClass}`;
            toast.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5 ${textClass}"></i><span class="font-medium text-sm ${textClass}">${message}</span>`;
            
            container.appendChild(toast);
            lucide.createIcons();

            requestAnimationFrame(() => {
                toast.classList.add('toast-enter-active');
                toast.classList.remove('toast-enter');
            });

            setTimeout(() => {
                toast.style.transform = 'translateY(100%)';
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
</body>
</html>