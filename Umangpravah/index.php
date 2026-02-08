<!DOCTYPE html>
<html lang="hi" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>उमंगप्रवाह | साहित्य की त्रैमासिक ई-पत्रिका</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Rozha+One&family=Tiro+Devanagari+Hindi:ital@0;1&family=Noto+Sans+Devanagari:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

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
                        paper: {
                            50: '#fdfbf7',
                            100: '#fcf6e9',
                            200: '#f5e8c8',
                            800: '#292524',
                            900: '#1c1917'
                        },
                        ink: { 400: '#a8a29e', 600: '#57534e', 900: '#0c0a09' },
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f' }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'spin-slow': 'spin 12s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Base Texture & Scrollbar */
        body {
            background-color: #fdfbf7;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.03'/%3E%3C/svg%3E");
        }

        .dark body {
            background-color: #0c0a09;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #d6d3d1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a29e;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #44403c;
        }

        /* Utilities */
        .glass-nav {
            background: rgba(253, 251, 247, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(217, 119, 6, 0.1);
        }

        .dark .glass-nav {
            background: rgba(12, 10, 9, 0.85);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Card Hover */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* UI Transitions */
        .toast-enter {
            transform: translateX(100%);
        }

        .toast-enter-active {
            transform: translateX(0);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body id="main-body" class="text-ink-600 dark:text-gray-300 antialiased transition-colors duration-500">

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-[110] flex flex-col gap-3"></div>

    <!-- Navigation -->
    <nav class="fixed w-full glass-nav z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <div class="flex items-center gap-3 cursor-pointer group" onclick="window.scrollTo(0,0)">
                    <img src="logo.jpg" onerror="this.src='https://placehold.co/400x400/orange/white?text=UP'"
                        alt="Logo"
                        class="w-10 h-10 rounded-lg object-cover border border-brand-200 dark:border-stone-700 shadow-sm group-hover:shadow-md transition-shadow">
                    <div>
                        <span class="font-display text-2xl text-ink-900 dark:text-white tracking-wide">उमंगप्रवाह</span>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden xl:flex items-center gap-5">
                    <div class="relative group">
                        <input type="text" placeholder="खोजें..."
                            class="pl-9 pr-3 py-1.5 rounded-full border border-brand-200 dark:border-stone-700 bg-white/50 dark:bg-stone-800/50 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 w-32 focus:w-48 transition-all dark:text-gray-200 placeholder-ink-400">
                        <i data-lucide="search" class="w-4 h-4 absolute left-3 top-2 text-brand-500"></i>
                    </div>

                    <div class="flex items-center gap-4 text-sm font-medium">
                        <a href="padhya.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">कविता</a>
                        <a href="editorial.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">संपादक मण्डल</a>
                        <a href="stories.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">कहानी</a>
                        <a href="ekanki.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">एकांकी</a>
                        <a href="reports.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">लेख/समीक्षा
                        </a>
                        <a href="critism.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">आलोचना</a>
                    </div>

                    <button onclick="document.getElementById('ai-tools').scrollIntoView({behavior: 'smooth'})"
                        class="flex items-center gap-1.5 text-brand-700 dark:text-brand-400 font-bold bg-brand-50 dark:bg-brand-900/30 px-3 py-1.5 rounded-full border border-brand-200 dark:border-brand-800/50 hover:bg-brand-100 dark:hover:bg-brand-900/50 transition-colors text-sm">
                        <i data-lucide="sparkles" class="w-3 h-3"></i> AI
                    </button>

                    <!-- Tools -->
                    <div class="flex items-center gap-1 border-l border-brand-200 dark:border-stone-700 pl-3">
                        <button onclick="changeFontSize(1)"
                            class="p-1.5 hover:bg-brand-50 dark:hover:bg-stone-800 rounded-full text-ink-600 dark:text-gray-400 transition-colors">
                            <i data-lucide="type" class="w-4 h-4"></i>
                        </button>
                        <button onclick="toggleTheme()"
                            class="p-1.5 hover:bg-brand-50 dark:hover:bg-stone-800 rounded-full text-ink-600 dark:text-gray-400 transition-colors">
                            <i data-lucide="moon" class="w-4 h-4 hidden dark:block"></i>
                            <i data-lucide="sun" class="w-4 h-4 block dark:hidden"></i>
                        </button>
                    </div>

                    <!-- Auth Section -->
                    <div id="auth-section" class="flex items-center gap-2">
                        <!-- JS injects auth state here -->
                        <button onclick="openAuthModal()"
                            class="text-ink-900 dark:text-gray-200 font-medium hover:text-brand-600 text-sm">लॉगिन</button>
                    </div>

                    <button onclick="openSubmissionModal()"
                        class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-full shadow-md hover:shadow-brand-500/30 transition-all flex items-center gap-2 font-medium text-sm whitespace-nowrap">
                        <i data-lucide="feather" class="w-3 h-3"></i> रचना भेजें
                    </button>
                </div>

                <!-- Mobile Buttons -->
                <div class="xl:hidden flex items-center gap-4">
                    <button onclick="toggleTheme()" class="p-2 text-ink-600 dark:text-gray-400"><i
                            data-lucide="sun-moon" class="w-6 h-6"></i></button>
                    <button id="mobile-menu-btn" class="text-ink-900 dark:text-white focus:outline-none"><i
                            data-lucide="menu" class="h-7 w-7"></i></button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu"
            class="hidden xl:hidden bg-paper-50 dark:bg-stone-900 border-b border-brand-200 dark:border-stone-800 shadow-xl absolute w-full top-20 left-0 z-40 transition-all origin-top">
            <div class="p-4 space-y-3">
                <div id="mobile-auth-section" class="mb-4 pb-4 border-b border-brand-200 dark:border-stone-700">
                    <button onclick="openAuthModal()"
                        class="w-full text-center py-2 rounded-lg bg-stone-200 dark:bg-stone-800 font-medium">लॉगिन /
                        साइन अप</button>
                </div>
                <input type="text" placeholder="खोजें..."
                    class="w-full p-3 rounded-lg border border-brand-200 dark:border-stone-700 bg-white dark:bg-stone-800 dark:text-white">
                <a href="padhya.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">कविता</a>
                <a href="stories.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">कहानी</a>
                <a href="ekanki.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">एकांकी</a>
                <a href="Reports.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">लेख</a>
                <a href="criticism.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">आलोचना</a>
                <button onclick="document.getElementById('ai-tools').scrollIntoView({behavior: 'smooth'})"
                    class="w-full text-left px-4 py-3 rounded-lg bg-brand-50 dark:bg-stone-800 text-brand-700 font-bold">✨
                    AI सहचर</button>
            </div>
        </div>
    </nav>

    <!-- Auth Modal -->
    <div id="authModal" class="fixed inset-0 z-[105] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity" onclick="closeAuthModal()">
        </div>
        <div
            class="relative bg-white dark:bg-stone-900 rounded-2xl shadow-2xl w-full max-w-md border border-stone-200 dark:border-stone-700 transform transition-all scale-100 overflow-hidden max-h-[90vh] overflow-y-auto">
            <div
                class="flex border-b border-stone-200 dark:border-stone-700 sticky top-0 bg-white dark:bg-stone-900 z-10">
                <button onclick="switchAuthTab('login')" id="tab-login"
                    class="flex-1 py-4 text-center font-bold text-brand-600 border-b-2 border-brand-600 bg-brand-50/50 dark:bg-stone-800 transition-colors">प्रवेश
                    (Login)</button>
                <button onclick="switchAuthTab('register')" id="tab-register"
                    class="flex-1 py-4 text-center font-medium text-ink-500 dark:text-gray-400 hover:bg-stone-50 dark:hover:bg-stone-800 transition-colors">पंजीकरण
                    (Register)</button>
            </div>

            <div class="p-6 sm:p-8 relative">
                <button onclick="closeAuthModal()"
                    class="absolute top-4 right-4 p-2 text-ink-400 hover:text-red-500 transition-colors z-20"><i
                        data-lucide="x" class="w-5 h-5"></i></button>

                <div id="login-form" class="tab-content active space-y-5">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white">स्वागत है!</h3>
                        <p class="text-sm text-ink-500 dark:text-gray-400">अपनी साहित्यिक यात्रा जारी रखें</p>
                    </div>
                    <form onsubmit="handleAuth(event, 'login')">
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">ईमेल</label>
                                <div class="relative"><i data-lucide="mail"
                                        class="absolute left-3 top-3 w-4 h-4 text-ink-400"></i><input type="email"
                                        name="email" required
                                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 pl-10 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">पासवर्ड</label>
                                <div class="relative"><i data-lucide="lock"
                                        class="absolute left-3 top-3 w-4 h-4 text-ink-400"></i><input type="password"
                                        name="password" required
                                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 pl-10 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full mt-6 bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl shadow-md transition-all flex items-center justify-center gap-2">प्रवेश
                            करें</button>
                    </form>
                </div>

                <div id="register-form" class="tab-content hidden space-y-5">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white">नई शुरुआत</h3>
                        <p class="text-sm text-ink-500 dark:text-gray-400">साहित्यिक परिवार का हिस्सा बनें</p>
                    </div>
                    <form onsubmit="handleAuth(event, 'register')">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">पूरा
                                    नाम</label>
                                <div class="relative"><i data-lucide="user"
                                        class="absolute left-3 top-3 w-4 h-4 text-ink-400"></i><input type="text"
                                        name="name" required
                                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 pl-10 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">ईमेल</label>
                                <div class="relative"><i data-lucide="mail"
                                        class="absolute left-3 top-3 w-4 h-4 text-ink-400"></i><input type="email"
                                        name="email" required
                                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 pl-10 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">पासवर्ड</label>
                                <div class="relative"><i data-lucide="lock"
                                        class="absolute left-3 top-3 w-4 h-4 text-ink-400"></i><input type="password"
                                        name="password" required minlength="6"
                                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 pl-10 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full mt-6 bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl shadow-md transition-all flex items-center justify-center gap-2">पंजीकरण
                            करें</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- User Profile Modal -->
    <div id="profileModal" class="fixed inset-0 z-[105] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity" onclick="closeProfileModal()">
        </div>
        <div
            class="relative bg-white dark:bg-stone-900 rounded-2xl shadow-2xl w-full max-w-md border border-stone-200 dark:border-stone-700 transform transition-all scale-100 overflow-hidden">
            <div class="flex justify-between items-center p-6 border-b border-stone-100 dark:border-stone-800">
                <h3 class="text-xl font-bold text-ink-900 dark:text-white">प्रोफ़ाइल (Profile)</h3>
                <button onclick="closeProfileModal()"
                    class="p-2 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-full transition-colors"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-6 space-y-4" id="profileContent">
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 rounded-full bg-brand-100 dark:bg-stone-800 flex items-center justify-center text-brand-600 dark:text-brand-400 text-3xl font-bold"
                        id="profileInitials">
                        U
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="p-3 bg-stone-50 dark:bg-stone-800 rounded-lg">
                        <label class="text-xs text-ink-400 uppercase font-bold tracking-wider">नाम (Name)</label>
                        <p class="text-ink-900 dark:text-white font-medium" id="profileName">Loading...</p>
                    </div>
                    <div class="p-3 bg-stone-50 dark:bg-stone-800 rounded-lg">
                        <label class="text-xs text-ink-400 uppercase font-bold tracking-wider">ईमेल (Email)</label>
                        <p class="text-ink-900 dark:text-white font-medium" id="profileEmail">Loading...</p>
                    </div>
                    <div class="p-3 bg-stone-50 dark:bg-stone-800 rounded-lg">
                        <label class="text-xs text-ink-400 uppercase font-bold tracking-wider">भूमिका (Role)</label>
                        <p class="text-ink-900 dark:text-white font-medium capitalize" id="profileRole">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submission Modal -->
    <div id="submissionModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"
            onclick="closeSubmissionModal()"></div>
        <div
            class="relative bg-white dark:bg-stone-900 rounded-2xl shadow-2xl p-6 sm:p-8 w-full max-w-lg border border-stone-200 dark:border-stone-700 transform transition-all scale-100 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6 border-b border-stone-100 dark:border-stone-800 pb-4">
                <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white">रचना भेजें</h3>
                <button onclick="closeSubmissionModal()"
                    class="p-2 hover:bg-red-50 hover:text-red-500 rounded-full transition-colors dark:hover:bg-stone-800"><i
                        data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form onsubmit="submitComposition(event)" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">लेखक का
                            नाम</label>
                        <input type="text" id="authorName" name="author" required
                            class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <label class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">विधा
                            (Category)</label>
                        <select id="compositionType" name="type"
                            class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                            <option value="padhya">पद्य / कविता (Poetry)</option>
                            <option value="story">कहानी (Stories)</option>
                            <option value="article_report">लेख / रिपोर्ताज (Article/Report)</option>
                            <option value="criticism">आलोचना (Criticism)</option>
                            <option value="other">अन्य (Other)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">रचना का
                        शीर्षक</label>
                    <input type="text" id="compositionTitle" name="title" required
                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-2.5 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-ink-600 dark:text-gray-400 mb-1.5">रचना
                        (Content)</label>
                    <textarea id="compositionContent" name="content" rows="8" required
                        class="w-full rounded-lg border border-stone-300 dark:border-stone-700 p-3 bg-stone-50 dark:bg-stone-800 focus:ring-2 focus:ring-brand-500 outline-none dark:text-white font-serif text-lg leading-relaxed placeholder:text-sm"
                        placeholder="यहाँ लिखें..."></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2"><i
                        data-lucide="send" class="w-4 h-4"></i> प्रकाशित करें</button>
            </form>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-40 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <!-- Background Image Placeholder -->
            <img src="https://placehold.co/1920x1080/orange/white?text=Hindi+Literature"
                class="w-full h-full object-cover opacity-10 dark:opacity-20 blur-[2px]" alt="Background">
            <div
                class="absolute inset-0 bg-gradient-to-b from-paper-50/90 via-paper-50/70 to-paper-50 dark:from-stone-900/90 dark:via-stone-900/70 dark:to-stone-900">
            </div>
        </div>
        <!-- Decorations -->
        <div
            class="absolute top-20 right-[10%] w-64 h-64 bg-brand-200/20 dark:bg-brand-900/10 rounded-full blur-3xl animate-float">
        </div>
        <div
            class="absolute bottom-20 left-[5%] w-72 h-72 bg-orange-200/20 dark:bg-stone-800/20 rounded-full blur-3xl animate-float-delayed">
        </div>
        <div
            class="absolute top-1/3 left-0 text-[12rem] leading-none font-serif text-black/[0.02] dark:text-white/[0.02] pointer-events-none select-none -translate-x-1/4">
            काव्य</div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/60 dark:bg-stone-800/60 border border-brand-200 dark:border-stone-700 backdrop-blur-md text-brand-700 dark:text-brand-400 text-sm font-bold mb-8 shadow-sm animate-float">
                <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span> हिंदी साहित्य का डिजिटल उत्सव
            </div>
            <h1
                class="text-5xl md:text-7xl lg:text-8xl font-display text-ink-900 dark:text-white mb-8 tracking-tight leading-tight">
                <span
                    class="block text-transparent bg-clip-text bg-gradient-to-br from-ink-900 via-ink-800 to-ink-600 dark:from-white dark:via-stone-200 dark:to-stone-400">उमंग<span
                        class="text-brand-600 dark:text-brand-500">प्रवाह</span></span>
            </h1>
            <p
                class="text-xl md:text-2xl text-ink-600 dark:text-gray-300 mb-12 font-serif max-w-2xl mx-auto leading-relaxed">
                जहाँ शब्दों में प्राण बसते हैं, और कहानियाँ जीवित हो उठती हैं।</p>
            <div class="flex flex-col sm:flex-row justify-center gap-5">
                <button onclick="document.getElementById('explore').scrollIntoView({behavior: 'smooth'})"
                    class="px-8 py-4 bg-brand-700 text-white rounded-xl shadow-xl hover:bg-brand-800 transition-all font-semibold text-lg flex items-center justify-center gap-2"><i
                        data-lucide="compass" class="w-5 h-5"></i> अन्वेषण करें</button>
                <button onclick="document.getElementById('ai-tools').scrollIntoView({behavior: 'smooth'})"
                    class="px-8 py-4 bg-white dark:bg-stone-800 text-ink-900 dark:text-white rounded-xl shadow-md border border-stone-200 hover:bg-stone-50 transition-all font-semibold text-lg flex items-center justify-center gap-2 group"><i
                        data-lucide="wand-2"
                        class="w-5 h-5 text-brand-600 group-hover:rotate-12 transition-transform"></i> AI
                    रचनाकार</button>
            </div>
        </div>
    </section>

    <!-- Main Categories -->
    <section id="explore" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-display text-ink-900 dark:text-white mb-4">रचना संसार</h2>
                <div class="w-24 h-1.5 bg-brand-500 mx-auto rounded-full opacity-80"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Cards -->
                <a href="#padhya"
                    class="group relative bg-white dark:bg-stone-800 rounded-2xl p-8 border border-stone-100 dark:border-stone-700 card-hover overflow-hidden">
                    <div
                        class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-2xl flex items-center justify-center mb-6 text-red-600">
                        <i data-lucide="feather" class="w-7 h-7"></i></div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3">पद्य (Poetry)</h3>
                    <p class="text-ink-600 dark:text-gray-400 text-sm">गीत, ग़ज़ल और कविताओं का रसास्वादन।</p>
                </a>

                <a href="#gadhya"
                    class="group relative bg-white dark:bg-stone-800 rounded-2xl p-8 border border-stone-100 dark:border-stone-700 card-hover overflow-hidden">
                    <div
                        class="w-14 h-14 bg-amber-50 dark:bg-amber-900/20 rounded-2xl flex items-center justify-center mb-6 text-amber-600">
                        <i data-lucide="book-open" class="w-7 h-7"></i></div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3">गद्य (Prose)</h3>
                    <p class="text-ink-600 dark:text-gray-400 text-sm">कहानियाँ, नाटक, निबंध और आलोचना।</p>
                </a>

                <a href="#report"
                    class="group relative bg-white dark:bg-stone-800 rounded-2xl p-8 border border-stone-100 dark:border-stone-700 card-hover overflow-hidden">
                    <div
                        class="w-14 h-14 bg-blue-50 dark:bg-blue-900/20 rounded-2xl flex items-center justify-center mb-6 text-blue-600">
                        <i data-lucide="file-text" class="w-7 h-7"></i></div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3">रिपोर्ताज</h3>
                    <p class="text-ink-600 dark:text-gray-400 text-sm">आँखों देखी घटनाओं का सजीव चित्रण।</p>
                </a>

                <a href="#ekanki"
                    class="group relative bg-white dark:bg-stone-800 rounded-2xl p-8 border border-stone-100 dark:border-stone-700 card-hover overflow-hidden">
                    <div
                        class="w-14 h-14 bg-purple-50 dark:bg-purple-900/20 rounded-2xl flex items-center justify-center mb-6 text-purple-600">
                        <i data-lucide="mic-2" class="w-7 h-7"></i></div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3">एकांकी</h3>
                    <p class="text-ink-600 dark:text-gray-400 text-sm">एक अंक वाले नाटकों का मंचन।</p>
                </a>
            </div>
        </div>
    </section>

    <!-- AI Tools Section -->
    <section id="ai-tools"
        class="py-24 bg-gradient-to-br from-ink-900 to-stone-900 text-white relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-600/20 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2">
        </div>
        <div
            class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-300 text-xs font-bold tracking-widest uppercase mb-4">Powered
                    by Gemini AI</span>
                <h2 class="text-4xl md:text-5xl font-display mb-6">डिजिटल साहित्य सहचर</h2>
                <p class="text-gray-300 max-w-2xl mx-auto text-lg leading-relaxed">तकनीक और सृजन का अद्भुत संगम। कृत्रिम
                    बुद्धिमत्ता की मदद से अपनी लेखन यात्रा को नई दिशा दें।</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Tool 1: Creation -->
                <div
                    class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-colors">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-gradient-to-br from-brand-500 to-orange-600 rounded-xl shadow-lg"><i
                                data-lucide="pen-tool" class="w-6 h-6 text-white"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold">साहित्य सृजन</h3>
                            <p class="text-gray-400 text-sm mt-1">AI की सहायता से कविता, कहानी या दोहे लिखें</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <select id="srijanGenre"
                                class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-brand-500 transition-colors">
                                <option value="poem" class="text-black">कविता (Poem)</option>
                                <option value="story" class="text-black">लघु कथा (Story)</option>
                                <option value="doha" class="text-black">दोहे (Couplets)</option>
                                <option value="shayari" class="text-black">शायरी (Shayari)</option>
                            </select>
                            <input type="text" id="srijanTopic" placeholder="विषय (उदा. प्रेम, बारिश)..."
                                class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-brand-500 transition-colors">
                        </div>
                        <div id="srijanResult"
                            class="hidden p-4 rounded-lg bg-black/30 border border-white/5 min-h-[100px] text-gray-200 font-serif leading-relaxed whitespace-pre-wrap">
                        </div>
                        <button onclick="generateLiterature()"
                            class="w-full py-3 bg-brand-600 hover:bg-brand-500 rounded-xl font-bold shadow-lg shadow-brand-900/50 transition-all flex items-center justify-center gap-2 group">
                            <span id="srijanBtnText">✨ रचना करें</span>
                            <div id="srijanSpinner"
                                class="hidden w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin">
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Tool 2: Meaning -->
                <div
                    class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-colors">
                    <div class="flex items-start gap-4 mb-6">
                        <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg"><i
                                data-lucide="book-a" class="w-6 h-6 text-white"></i></div>
                        <div>
                            <h3 class="text-2xl font-bold">शब्द मित्र</h3>
                            <p class="text-gray-400 text-sm mt-1">कठिन हिंदी शब्दों के अर्थ और संदर्भ जानें</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="relative">
                            <input type="text" id="shabdInput" placeholder="शब्द लिखें (उदा. कृतज्ञ)..."
                                class="w-full bg-black/20 border border-white/10 rounded-lg px-4 py-3 pl-11 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 transition-colors">
                            <i data-lucide="search" class="absolute left-3.5 top-3.5 w-5 h-5 text-gray-500"></i>
                        </div>
                        <div id="shabdResult"
                            class="hidden p-4 rounded-lg bg-black/30 border border-white/5 min-h-[100px] text-gray-200 leading-relaxed">
                        </div>
                        <button onclick="explainWord()"
                            class="w-full py-3 bg-blue-600 hover:bg-blue-500 rounded-xl font-bold shadow-lg shadow-blue-900/50 transition-all flex items-center justify-center gap-2 group">
                            <span id="shabdBtnText">🔍 अर्थ खोजें</span>
                            <div id="shabdSpinner"
                                class="hidden w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin">
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-paper-100 dark:bg-stone-950 pt-20 pb-10 border-t border-brand-200 dark:border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-8 h-8 bg-brand-600 rounded flex items-center justify-center text-white font-serif">
                            उ</div>
                        <span class="font-display text-2xl text-ink-900 dark:text-white">उमंगप्रवाह</span>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 mb-8 max-w-sm leading-relaxed">साहित्य की धारा, निरंतर। हम
                        हिंदी साहित्य के संरक्षण और संवर्धन के लिए प्रतिबद्ध हैं।</p>
                </div>
                <div>
                    <h4 class="font-bold text-ink-900 dark:text-white mb-6 uppercase tracking-wider text-sm">विभाग</h4>
                    <ul class="space-y-4 text-ink-600 dark:text-gray-400 text-sm font-medium">
                        <li><a href="#" class="hover:text-brand-600 transition-colors">कविता संग्रह</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">कहानियाँ</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">संपादकीय</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-ink-900 dark:text-white mb-6 uppercase tracking-wider text-sm">संपर्क</h4>
                    <ul class="space-y-4 text-ink-600 dark:text-gray-400 text-sm">
                        <li class="flex gap-3"><i data-lucide="map-pin" class="w-5 h-5 text-brand-600 shrink-0"></i> नई
                            दिल्ली, भारत - 110001</li>
                        <li class="flex gap-3"><i data-lucide="mail" class="w-5 h-5 text-brand-600 shrink-0"></i>
                            sampark@umangpravah.com</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-brand-200 dark:border-stone-800 text-center">
                <p class="text-sm text-ink-500 dark:text-gray-500">&copy; 2024 उमंगप्रवाह. सर्वाधिकार सुरक्षित | प्रेम
                    और साहित्य के साथ निर्मित।</p>
            </div>
        </div>
    </footer>

    <!-- Main Logic Script -->
    <script>


        // --- 1. Global Variables & Initialization ---
        let currentUser = null;
        const apiKey = ""; // Keep empty for user environment

        document.addEventListener('DOMContentLoaded', async () => {
            lucide.createIcons();
            await checkSession(); // Check if user is logged in via PHP
        });

        // --- 2. PHP API Interactions ---

        // Helper to call PHP endpoints
        async function apiRequest(endpoint, formData = null) {
            try {
                const options = { method: 'POST' };
                if (formData) options.body = formData;

                const response = await fetch(`${endpoint}`, options);

                // Handle non-JSON responses (e.g., PHP errors printed to screen)
                const text = await response.text();
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error("Server Error:", text);
                    return { status: 'error', message: 'Server error occurred' };
                }
            } catch (error) {
                console.error("Network Error:", error);
                return { status: 'error', message: 'Connection failed' };
            }
        }

        // Check Login Status on Page Load
        async function checkSession() {
            const formData = new FormData();
            formData.append('action', 'check_session');

            const res = await apiRequest('auth.php', formData);
            if (res.status === 'logged_in') {
                currentUser = res.user;
                updateAuthUI();
            } else {
                currentUser = null;
                updateAuthUI();
            }
        }

        // --- 3. Authentication Logic ---

        async function handleAuth(e, type) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button');
            const originalText = btn.innerHTML;

            btn.innerHTML = 'प्रतीक्षा करें...';
            btn.disabled = true;

            const formData = new FormData(form);
            formData.append('action', type); // 'login' or 'register'

            const response = await apiRequest('auth.php', formData);

            if (response.status === 'success') {
                // --- ADMIN REDIRECT LOGIC ---
                // This checks the role sent from auth.php
                if (response.user && response.user.role === 'admin') {
                    localStorage.setItem('userRole', 'admin');
                    window.location.href = 'admin.html'; // Redirect happens here
                    return;
                }
                // -----------------------------

                currentUser = response.user;
                updateAuthUI();
                showToast(type === 'login' ? "स्वागत है!" : "पंजीकरण सफल!");
                closeAuthModal();
                form.reset();
            } else {
                showToast(response.message || "त्रुटि हुई", "error");
            }

            btn.innerHTML = originalText;
            btn.disabled = false;
        }

        async function handleLogout() {
            // UI Feedback
            showToast("Logging out...", "info");

            // 1. Call logout.php - This is the primary logout script with cookie clearing
            try {
                await fetch('logout.php', { cache: "no-store" });
            } catch (error) {
                console.error("logout.php failed", error);
            }

            // 2. Call auth.php as backup
            try {
                const formData = new FormData();
                formData.append('action', 'logout');
                await fetch('auth.php', {
                    method: 'POST',
                    body: formData,
                    cache: "no-store"
                });
            } catch (error) {
                console.error("auth.php logout failed", error);
            }

            // 3. Clear Frontend Storage
            localStorage.clear();
            sessionStorage.clear();
            currentUser = null;

            // 4. Update UI
            updateAuthUI();

            // 5. Force Reload to clear PHP Session cache
            setTimeout(() => {
                window.location.href = window.location.pathname + "?t=" + new Date().getTime();
            }, 800);
        }

        function updateAuthUI() {
            const container = document.getElementById('auth-section');
            const mobileContainer = document.getElementById('mobile-auth-section');

            if (currentUser) {
                const html = `
                    <div class="relative group">
                         <button class="flex items-center gap-2 text-sm font-medium text-ink-900 dark:text-white hover:text-brand-600">
                             <div class="w-8 h-8 rounded-full bg-brand-100 dark:bg-stone-700 flex items-center justify-center text-brand-600 dark:text-white font-bold">
                                 ${currentUser.name[0].toUpperCase()}
                             </div>
                             <span class="hidden sm:inline">${currentUser.name}</span>
                         </button>
                         <div class="absolute right-0 top-full mt-2 w-48 bg-white dark:bg-stone-800 rounded-xl shadow-xl border border-stone-200 dark:border-stone-700 hidden group-hover:block p-1 z-50 overflow-hidden">
                             <button onclick="fetchProfile()" class="w-full text-left px-4 py-2 hover:bg-stone-100 dark:hover:bg-stone-700 text-sm text-ink-600 dark:text-gray-200">
                                 <i data-lucide="user" class="w-4 h-4 inline mr-2"></i> प्रोफ़ाइल (Profile)
                             </button>
                             <button onclick="handleLogout()" class="w-full text-left px-4 py-2 hover:bg-stone-100 dark:hover:bg-stone-700 text-sm text-red-500">
                                 <i data-lucide="log-out" class="w-4 h-4 inline mr-2"></i> बाहर निकलें
                             </button>
                         </div>
                    </div>
                `;
                container.innerHTML = html;
                if (mobileContainer) mobileContainer.innerHTML = html;
            } else {
                const html = `<button onclick="openAuthModal()" class="text-ink-900 dark:text-gray-200 font-medium hover:text-brand-600 text-sm">लॉगिन</button>`;
                container.innerHTML = html;
                if (mobileContainer) mobileContainer.innerHTML = `<button onclick="openAuthModal()" class="w-full text-center py-2 rounded-lg bg-stone-200 dark:bg-stone-800 font-medium">लॉगिन / साइन अप</button>`;
            }
            lucide.createIcons();
        }

        // --- Profile Logic ---
        const profileModal = document.getElementById('profileModal');
        const profileContent = profileModal.querySelector('div.relative');

        function openProfileModal() {
            profileModal.classList.remove('hidden');
            profileModal.classList.add('flex');
            setTimeout(() => {
                profileContent.classList.remove('scale-95');
                profileContent.classList.add('scale-100');
            }, 10);
        }

        function closeProfileModal() {
            profileContent.classList.remove('scale-100');
            profileContent.classList.add('scale-95');
            setTimeout(() => {
                profileModal.classList.add('hidden');
                profileModal.classList.remove('flex');
            }, 200);
        }

        async function fetchProfile() {
            if (!currentUser) return;

            // Show modal immediately with loading state
            document.getElementById('profileName').textContent = "Loading...";
            document.getElementById('profileEmail').textContent = "Loading...";
            document.getElementById('profileRole').textContent = "Loading...";
            openProfileModal();

            const formData = new FormData();
            formData.append('action', 'get_profile');

            // Fetch latest data from DB
            const response = await apiRequest('auth.php', formData);

            if (response.status === 'success') {
                const user = response.user;
                document.getElementById('profileName').textContent = user.name;
                document.getElementById('profileEmail').textContent = user.email;
                document.getElementById('profileRole').textContent = user.role;
                document.getElementById('profileInitials').textContent = user.name[0].toUpperCase();
            } else {
                showToast("Failed to fetch profile", "error");
                closeProfileModal();
            }
        }

        // --- 4. Submission Logic (PHP Backend) ---

        window.submitComposition = async (e) => {
            e.preventDefault();

            if (!currentUser) {
                showToast("कृपया पहले लॉगिन करें", "error");
                openAuthModal();
                return;
            }

            const btn = e.target.querySelector('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = `<div class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>`;
            btn.disabled = true;

            const formData = new FormData(e.target);

            const response = await apiRequest('submit.php', formData);

            if (response.status === 'success') {
                showToast("रचना सफलतापूर्वक जमा कर दी गई है!");
                e.target.reset();
                closeSubmissionModal();
            } else {
                showToast(response.message || "त्रुटि: कृपया पुनः प्रयास करें", "error");
            }

            btn.innerHTML = originalText;
            btn.disabled = false;
        };

        // --- 5. UI Utilities ---

        // Toast Notification
        window.showToast = (message, type = 'success') => {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgClass = type === 'success' ? 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800' : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800';
            const textClass = type === 'success' ? 'text-emerald-800 dark:text-emerald-200' : 'text-red-800 dark:text-red-200';
            const iconName = type === 'success' ? 'check-circle' : 'alert-circle';

            toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg backdrop-blur-sm toast-enter ${bgClass}`;
            toast.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5 ${textClass}"></i><span class="font-medium text-sm ${textClass}">${message}</span>`;

            container.appendChild(toast);
            lucide.createIcons();
            requestAnimationFrame(() => { toast.classList.add('toast-enter-active'); toast.classList.remove('toast-enter'); });
            setTimeout(() => { toast.style.transform = 'translateX(100%)'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 300); }, 3000);
        };

        // Modal Controls
        const authModal = document.getElementById('authModal');
        const authContent = authModal.querySelector('div.relative');
        window.openAuthModal = () => { authModal.classList.remove('hidden'); authModal.classList.add('flex'); setTimeout(() => { authContent.classList.remove('scale-95'); authContent.classList.add('scale-100'); }, 10); }
        window.closeAuthModal = () => { authContent.classList.remove('scale-100'); authContent.classList.add('scale-95'); setTimeout(() => { authModal.classList.add('hidden'); authModal.classList.remove('flex'); }, 200); }
        window.switchAuthTab = (tab) => {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.getElementById(`${tab}-form`).classList.add('active');
            if (tab === 'login') { document.getElementById('tab-login').classList.add('border-b-2', 'border-brand-600', 'text-brand-600'); document.getElementById('tab-register').classList.remove('border-b-2', 'border-brand-600', 'text-brand-600'); }
            else { document.getElementById('tab-register').classList.add('border-b-2', 'border-brand-600', 'text-brand-600'); document.getElementById('tab-login').classList.remove('border-b-2', 'border-brand-600', 'text-brand-600'); }
        }

        const subModal = document.getElementById('submissionModal');
        const subContent = subModal.querySelector('div.relative');
        window.openSubmissionModal = () => { subModal.classList.remove('hidden'); subModal.classList.add('flex'); setTimeout(() => { subContent.classList.remove('scale-95'); subContent.classList.add('scale-100'); }, 10); }
        window.closeSubmissionModal = () => { subContent.classList.remove('scale-100'); subContent.classList.add('scale-95'); setTimeout(() => { subModal.classList.add('hidden'); subModal.classList.remove('flex'); }, 200); }

        // General UI
        function toggleTheme() { document.documentElement.classList.toggle('dark'); }
        let currentScale = 1;
        function changeFontSize(delta) { currentScale += delta * 0.1; document.getElementById('main-body').style.fontSize = `${currentScale}rem`; }
        const btn = document.getElementById('mobile-menu-btn'); const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => { menu.classList.toggle('hidden'); });

        // --- 6. Gemini AI Logic (Client Side) ---
        async function generateLiterature() {
            const genre = document.getElementById('srijanGenre').value;
            const topic = document.getElementById('srijanTopic').value;
            const resultBox = document.getElementById('srijanResult');
            const btnText = document.getElementById('srijanBtnText');
            const spinner = document.getElementById('srijanSpinner');

            if (!topic) { window.showToast("कृपया एक विषय लिखें", "error"); return; }
            btnText.classList.add('hidden'); spinner.classList.remove('hidden'); resultBox.classList.add('hidden');

            let systemPrompt = "You are a poetic Hindi literature expert. Respond in pure, evocative Hindi Devanagari.";
            let userPrompt = "";
            if (genre === 'poem') userPrompt = `Write a short, heart-touching Hindi poem about '${topic}'. Use metaphors.`;
            else if (genre === 'story') userPrompt = `Write a very short, meaningful Hindi story (Laghu Katha) about '${topic}'.`;
            else if (genre === 'doha') userPrompt = `Write two Hindi Dohas about '${topic}' with meanings.`;
            else if (genre === 'shayari') userPrompt = `Write a deep Urdu/Hindi Shayari about '${topic}'.`;

            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ contents: [{ parts: [{ text: userPrompt }] }], systemInstruction: { parts: [{ text: systemPrompt }] } })
                });
                const data = await response.json();
                const text = data.candidates?.[0]?.content?.parts?.[0]?.text || "क्षमा करें, कोई त्रुटि हुई।";
                resultBox.innerHTML = text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-brand-300">$1</strong>');
                resultBox.classList.remove('hidden');
            } catch (err) { console.error(err); window.showToast("कनेक्शन त्रुटि", "error"); }
            finally { btnText.classList.remove('hidden'); spinner.classList.add('hidden'); }
        }

        async function explainWord() {
            const word = document.getElementById('shabdInput').value;
            const resultBox = document.getElementById('shabdResult');
            const btnText = document.getElementById('shabdBtnText');
            const spinner = document.getElementById('shabdSpinner');

            if (!word) { window.showToast("कृपया एक शब्द लिखें", "error"); return; }
            btnText.classList.add('hidden'); spinner.classList.remove('hidden'); resultBox.classList.add('hidden');

            try {
                const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ contents: [{ parts: [{ text: `Explain Hindi word '${word}' concisely in Hindi with Meaning, Synonyms, and 1 Example sentence.` }] }] })
                });
                const data = await response.json();
                const text = data.candidates?.[0]?.content?.parts?.[0]?.text || "क्षमा करें, अर्थ नहीं मिला।";
                resultBox.innerHTML = text.replace(/\*\*(.*?)\*\*/g, '<strong class="text-blue-300">$1</strong>').replace(/\n/g, '<br>');
                resultBox.classList.remove('hidden');
            } catch (err) { console.error(err); window.showToast("कनेक्शन त्रुटि", "error"); }
            finally { btnText.classList.remove('hidden'); spinner.classList.add('hidden'); }
        }
    </script>
</body>

</html>