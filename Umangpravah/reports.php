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
                        <a href="index.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">होम</a>
                        <a href="padhya.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">कविता</a>
                        <a href="padhya.php"
                            class="text-ink-900 dark:text-gray-200 hover:text-brand-600 transition-colors">संपादक
                            मण्डल</a>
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
                <a href="index.php"
                    class="block px-4 py-2 rounded-lg hover:bg-brand-50 dark:hover:bg-stone-800 font-medium">होम</a>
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

    <!-- Header Hero -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-teal-50 dark:bg-stone-900 border-b border-teal-100 dark:border-stone-800">
        <!-- Background Elements (Teal Theme) -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-teal-100/40 dark:bg-teal-900/10 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-cyan-100/40 dark:bg-stone-800/20 rounded-full blur-3xl animate-float-delayed"></div>

        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <div class="inline-flex items-center justify-center p-3 mb-6 bg-white dark:bg-stone-800 rounded-2xl shadow-sm text-teal-600">
                <i data-lucide="newspaper" class="w-8 h-8"></i>
            </div>
            <h1 class="text-5xl md:text-6xl font-display text-ink-900 dark:text-white mb-6">लेख और रिपोर्ताज</h1>
            <p class="text-xl text-ink-600 dark:text-gray-300 max-w-2xl mx-auto font-serif leading-relaxed">
                "गहराई से उतरें साहित्य के सागर में। समसामयिक लेख और आँखों देखा हाल।"
                <span class="block mt-2 text-sm font-sans text-teal-600 dark:text-teal-400">विश्लेषण • यात्रा-वृत्तांत • संस्मरण</span>
            </p>
        </div>
    </section>

    <!-- Filters -->
    <div class="sticky top-20 z-40 bg-white/80 dark:bg-stone-900/80 backdrop-blur-md border-y border-brand-100 dark:border-stone-800 py-4">
        <div class="max-w-7xl mx-auto px-4 flex gap-3 overflow-x-auto no-scrollbar justify-center">
            <button onclick="filterSelection('all')" class="px-5 py-2 rounded-full bg-teal-600 text-white text-sm font-bold shadow-md hover:bg-teal-700 transition-colors">सभी</button>
            <button onclick="filterSelection('article')" class="px-5 py-2 rounded-full bg-white dark:bg-stone-800 border border-teal-200 dark:border-stone-700 text-ink-600 dark:text-gray-300 text-sm hover:border-teal-500 hover:text-teal-600 transition-colors">आलेख (Articles)</button>
            <button onclick="filterSelection('report')" class="px-5 py-2 rounded-full bg-white dark:bg-stone-800 border border-teal-200 dark:border-stone-700 text-ink-600 dark:text-gray-300 text-sm hover:border-teal-500 hover:text-teal-600 transition-colors">रिपोर्ताज (Reports)</button>
        </div>
    </div>

    <!-- Content Grid -->
    <section class="py-16 flex-grow" id="content-grid">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Article Card 1 -->
                <article class="content-card article bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-stone-200 dark:border-stone-700 hover:border-teal-300 dark:hover:border-teal-600 transition-all group flex flex-col h-full card-hover">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 text-xs font-bold uppercase rounded">आलेख</span>
                        <span class="text-ink-400 dark:text-gray-500 text-xs">• 12 मिनट पढ़ें</span>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3 group-hover:text-teal-700 dark:group-hover:text-teal-400 transition-colors">
                        डिजिटल युग में हिंदी साहित्य
                    </h3>
                    <p class="text-ink-600 dark:text-gray-400 mb-6 flex-grow leading-relaxed font-serif">
                        "क्या इंटरनेट और सोशल मीडिया ने हिंदी साहित्य को नया जीवन दिया है या इसकी गंभीरता को कम किया है? एक विश्लेषणात्मक लेख।"
                    </p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-stone-100 dark:border-stone-700">
                        <span class="text-sm font-bold text-ink-700 dark:text-gray-300">डॉ. नामवर सिंह</span>
                        <button class="text-teal-600 dark:text-teal-400 font-bold hover:underline flex items-center gap-1 text-sm">
                            पढ़ें <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </article>

                <!-- Report Card 1 -->
                <article id="report" class="content-card report bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-stone-200 dark:border-stone-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition-all group flex flex-col h-full card-hover">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-xs font-bold uppercase rounded">रिपोर्ताज</span>
                        <span class="text-ink-400 dark:text-gray-500 text-xs">• 8 मिनट पढ़ें</span>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3 group-hover:text-indigo-700 dark:group-hover:text-indigo-400 transition-colors">
                        विश्व पुस्तक मेला २०२४
                    </h3>
                    <p class="text-ink-600 dark:text-gray-400 mb-6 flex-grow leading-relaxed font-serif">
                        "दिल्ली के प्रगति मैदान में आयोजित विश्व पुस्तक मेले का आँखों देखा हाल। नई किताबों की खुशबू और पाठकों का उत्साह।"
                    </p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-stone-100 dark:border-stone-700">
                        <span class="text-sm font-bold text-ink-700 dark:text-gray-300">संपादक मंडल</span>
                        <button class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline flex items-center gap-1 text-sm">
                            पढ़ें <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </article>

                <!-- Article Card 2 -->
                <article class="content-card article bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-stone-200 dark:border-stone-700 hover:border-teal-300 dark:hover:border-teal-600 transition-all group flex flex-col h-full card-hover">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 text-xs font-bold uppercase rounded">आलेख</span>
                        <span class="text-ink-400 dark:text-gray-500 text-xs">• 10 मिनट पढ़ें</span>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3 group-hover:text-teal-700 dark:group-hover:text-teal-400 transition-colors">
                        छायावाद के चार स्तंभ
                    </h3>
                    <p class="text-ink-600 dark:text-gray-400 mb-6 flex-grow leading-relaxed font-serif">
                        "प्रसाद, पंत, निराला और महादेवी - हिंदी साहित्य के स्वर्ण युग के इन चार महान कवियों का परिचय और योगदान।"
                    </p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-stone-100 dark:border-stone-700">
                        <span class="text-sm font-bold text-ink-700 dark:text-gray-300">हजारी प्रसाद द्विवेदी</span>
                        <button class="text-teal-600 dark:text-teal-400 font-bold hover:underline flex items-center gap-1 text-sm">
                            पढ़ें <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </article>

                <!-- Report Card 2 -->
                <article class="content-card report bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-stone-200 dark:border-stone-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition-all group flex flex-col h-full card-hover">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="px-2 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-xs font-bold uppercase rounded">रिपोर्ताज</span>
                        <span class="text-ink-400 dark:text-gray-500 text-xs">• 14 मिनट पढ़ें</span>
                    </div>
                    <h3 class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-3 group-hover:text-indigo-700 dark:group-hover:text-indigo-400 transition-colors">
                        ऋणजल-धनजल: बाढ़ की विभीषिका
                    </h3>
                    <p class="text-ink-600 dark:text-gray-400 mb-6 flex-grow leading-relaxed font-serif">
                        "पटना की बाढ़ का फणीश्वरनाथ रेणु द्वारा किया गया सजीव और मार्मिक चित्रण। एक रिपोर्ट जो साहित्य बन गई।"
                    </p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-stone-100 dark:border-stone-700">
                        <span class="text-sm font-bold text-ink-700 dark:text-gray-300">फणीश्वरनाथ रेणु</span>
                        <button class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline flex items-center gap-1 text-sm">
                            पढ़ें <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-paper-100 dark:bg-stone-950 pt-16 pb-8 border-t border-brand-200 dark:border-stone-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-brand-600 rounded flex items-center justify-center text-white font-serif">उ</div>
                        <span class="font-display text-2xl text-ink-900 dark:text-white">उमंगप्रवाह</span>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 mb-6 max-w-sm leading-relaxed text-sm">
                        साहित्य की त्रैमासिक ई-पत्रिका। हिंदी साहित्य के प्रचार-प्रसार और संरक्षण के लिए समर्पित एक डिजिटल मंच।
                    </p>
                    <div class="bg-white dark:bg-stone-900 p-4 rounded-xl border border-stone-200 dark:border-stone-800 mt-6 max-w-md shadow-sm">
                        <h5 class="text-ink-900 dark:text-white font-bold mb-2 flex items-center gap-2 text-sm">
                            <i data-lucide="mail" class="w-4 h-4 text-brand-600"></i> साहित्य पत्रिका (Newsletter)
                        </h5>
                        <form class="flex gap-2">
                            <input type="email" placeholder="ईमेल पता लिखें..." class="w-full bg-paper-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 text-ink-900 dark:text-white px-3 py-2 rounded-lg text-sm focus:outline-none focus:border-brand-500 transition-colors">
                            <button type="button" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition-colors whitespace-nowrap">जुड़ें</button>
                        </form>
                    </div>
                </div>

                <div>
                    <h4 class="text-ink-900 dark:text-white font-bold mb-6 font-display tracking-wide">कड़ियाँ</h4>
                    <ul class="space-y-3 text-sm text-ink-600 dark:text-gray-400">
                        <li><a href="padhya.html" class="hover:text-brand-600 transition-colors">पद्य (Poetry)</a></li>
                        <li><a href="stories.html" class="hover:text-brand-600 transition-colors">कहानियाँ (Stories)</a></li>
                        <li><a href="ekanki.html" class="hover:text-brand-600 transition-colors">एकांकी (Plays)</a></li>
                        <li><a href="articles.html" class="hover:text-brand-600 transition-colors">लेख (Articles)</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-ink-900 dark:text-white font-bold mb-6 font-display tracking-wide">संपर्क</h4>
                    <ul class="space-y-3 text-sm text-ink-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-brand-600"></i> नई दिल्ली, भारत</li>
                        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-brand-600"></i> sampark@umangpravah.com</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-brand-200 dark:border-stone-800 pt-8 text-center text-sm text-ink-500 dark:text-gray-500">
                <p>&copy; 2024 उमंगप्रवाह. सर्वाधिकार सुरक्षित।</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Mobile menu toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        // Filtering Logic
        function filterSelection(category) {
            const cards = document.querySelectorAll('.content-card');
            if (category === 'all') {
                cards.forEach(card => card.style.display = 'flex');
            } else {
                cards.forEach(card => {
                    if (card.classList.contains(category)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
        }
    </script>
</body>
</html>