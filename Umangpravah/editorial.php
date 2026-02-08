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

    <!-- Page Header -->
    <header class="relative pt-32 pb-16 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-display text-ink-900 dark:text-white mb-4">संपादक <span
                    class="text-brand-600">मण्डल</span></h1>
            <div class="w-24 h-1.5 bg-brand-500 mx-auto rounded-full mb-6"></div>
            <p class="text-xl text-ink-600 dark:text-gray-400 font-serif max-w-2xl mx-auto leading-relaxed">
                उमंगप्रवाह की साहित्यिक गुणवत्ता और वैचारिक निष्पक्षता को बनाए रखने वाली समर्पित टीम।
            </p>
        </div>
        <!-- Decorative Elements -->
        <div class="absolute top-20 right-0 w-64 h-64 bg-brand-200/10 rounded-full blur-3xl animate-float"></div>
    </header>

    <!-- Chief Editor Section -->
    <section class="py-12 px-4">
        <div class="max-w-4xl mx-auto">
            <div
                class="bg-white dark:bg-stone-900 rounded-3xl p-8 md:p-12 border border-brand-100 dark:border-stone-800 shadow-xl relative overflow-hidden group">
                <div
                    class="absolute top-0 right-0 w-32 h-32 bg-brand-500/5 rounded-bl-full group-hover:bg-brand-500/10 transition-colors">
                </div>

                <div class="flex flex-col md:flex-row items-center gap-10 relative z-10">
                    <div class="shrink-0">
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name=S+Editor&background=d97706&color=fff&size=200"
                                alt="Chief Editor"
                                class="w-40 h-40 md:w-48 md:h-48 rounded-2xl object-cover shadow-2xl border-4 border-white dark:border-stone-800">
                            <div class="absolute -bottom-4 -right-4 bg-brand-600 text-white p-3 rounded-xl shadow-lg">
                                <i data-lucide="pen-tool" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-center md:text-left">
                        <span
                            class="inline-block px-3 py-1 rounded-full bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-400 text-sm font-bold mb-3 uppercase tracking-widest">मुख्य
                            संपादक</span>
                        <h2 class="text-3xl md:text-4xl font-serif font-bold text-ink-900 dark:text-white mb-4">डॉ.
                            सत्यप्रकाश 'सृजन'</h2>
                        <p class="text-ink-600 dark:text-gray-300 leading-relaxed mb-6 font-serif text-lg italic">
                            "साहित्य केवल शब्दों का जाल नहीं, अपितु समाज का दर्पण और मनुष्य की संवेदनाओं का स्पंदन है।
                            उमंगप्रवाह इसी स्पंदन को सहेजने का एक विनम्र प्रयास है।"
                        </p>
                        <div class="flex justify-center md:justify-start gap-4">
                            <a href="#"
                                class="p-2 bg-stone-100 dark:bg-stone-800 rounded-lg hover:text-brand-600 transition-colors"><i
                                    data-lucide="twitter" class="w-5 h-5"></i></a>
                            <a href="#"
                                class="p-2 bg-stone-100 dark:bg-stone-800 rounded-lg hover:text-brand-600 transition-colors"><i
                                    data-lucide="mail" class="w-5 h-5"></i></a>
                            <a href="#"
                                class="p-2 bg-stone-100 dark:bg-stone-800 rounded-lg hover:text-brand-600 transition-colors"><i
                                    data-lucide="book" class="w-5 h-5"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Editors Grid -->
    <section class="py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <h3
                class="text-2xl font-serif font-bold text-ink-900 dark:text-white mb-10 text-center flex items-center justify-center gap-3">
                <span class="w-12 h-[1px] bg-brand-300"></span>
                सम्पादकीय सहयोगी
                <span class="w-12 h-[1px] bg-brand-300"></span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Editor Card 1 -->
                <div
                    class="bg-white dark:bg-stone-800/50 rounded-2xl p-6 border border-stone-100 dark:border-stone-700 card-hover editor-gradient">
                    <div class="flex items-center gap-4 mb-5">
                        <img src="https://ui-avatars.com/api/?name=Anjali+Sharma&background=f59e0b&color=fff"
                            class="w-16 h-16 rounded-xl shadow-md" alt="Editor">
                        <div>
                            <h4 class="font-serif font-bold text-xl text-ink-900 dark:text-white">प्रो. अंजली शर्मा</h4>
                            <p class="text-brand-600 dark:text-brand-400 text-sm font-bold">प्रबंध संपादक</p>
                        </div>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 text-sm leading-relaxed font-serif">
                        विगत 15 वर्षों से हिंदी पत्रकारिता और समीक्षा के क्षेत्र में सक्रिय। पत्रिकाओं के संयोजन और
                        योजना निर्माण में विशेषज्ञ।
                    </p>
                </div>

                <!-- Editor Card 2 -->
                <div
                    class="bg-white dark:bg-stone-800/50 rounded-2xl p-6 border border-stone-100 dark:border-stone-700 card-hover editor-gradient">
                    <div class="flex items-center gap-4 mb-5">
                        <img src="https://ui-avatars.com/api/?name=R+Varma&background=0ea5e9&color=fff"
                            class="w-16 h-16 rounded-xl shadow-md" alt="Editor">
                        <div>
                            <h4 class="font-serif font-bold text-xl text-ink-900 dark:text-white">श्री राजेश वर्मा</h4>
                            <p class="text-brand-600 dark:text-brand-400 text-sm font-bold">संपादक (गद्य विभाग)</p>
                        </div>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 text-sm leading-relaxed font-serif">
                        कथा साहित्य और रिपोर्ताज के मर्मज्ञ। कई प्रतिष्ठित संकलनों का संपादन और प्रकाशन।
                    </p>
                </div>

                <!-- Editor Card 3 -->
                <div
                    class="bg-white dark:bg-stone-800/50 rounded-2xl p-6 border border-stone-100 dark:border-stone-700 card-hover editor-gradient">
                    <div class="flex items-center gap-4 mb-5">
                        <img src="https://ui-avatars.com/api/?name=K+Singh&background=8b5cf6&color=fff"
                            class="w-16 h-16 rounded-xl shadow-md" alt="Editor">
                        <div>
                            <h4 class="font-serif font-bold text-xl text-ink-900 dark:text-white">डॉ. कविता सिंह</h4>
                            <p class="text-brand-600 dark:text-brand-400 text-sm font-bold">संपादक (पद्य विभाग)</p>
                        </div>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 text-sm leading-relaxed font-serif">
                        समकालीन कविता और छंदबद्ध काव्य की शोधार्थी। युवा कवियों के लिए कार्यशालाओं का आयोजन।
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advisory Board -->
    <section class="py-16 px-4 bg-brand-50/30 dark:bg-stone-900/40">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-display text-ink-900 dark:text-white mb-4">परामर्शदाता मण्डल</h3>
                <p class="text-ink-500 dark:text-gray-500 font-serif">अनुभवी साहित्यकारों का मार्गदर्शन</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-4">
                    <h5 class="font-bold text-ink-900 dark:text-white mb-1">श्री विमल कांत</h5>
                    <p class="text-xs text-ink-500 uppercase">वरिष्ठ साहित्यकार</p>
                </div>
                <div class="text-center p-4">
                    <h5 class="font-bold text-ink-900 dark:text-white mb-1">डॉ. नीरजा गुप्ता</h5>
                    <p class="text-xs text-ink-500 uppercase">भाषा वैज्ञानिक</p>
                </div>
                <div class="text-center p-4">
                    <h5 class="font-bold text-ink-900 dark:text-white mb-1">श्री आलोक धन्वा</h5>
                    <p class="text-xs text-ink-500 uppercase">सांस्कृतिक समीक्षक</p>
                </div>
                <div class="text-center p-4">
                    <h5 class="font-bold text-ink-900 dark:text-white mb-1">श्रीमती सुधा मूर्ति</h5>
                    <p class="text-xs text-ink-500 uppercase">मानद सलाहकार</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Consistent with Home) -->
    <footer class="bg-paper-100 dark:bg-stone-950 pt-20 pb-10 border-t border-brand-200 dark:border-stone-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-8 h-8 bg-brand-600 rounded flex items-center justify-center text-white font-serif">
                            उ</div>
                        <span class="font-display text-2xl text-ink-900 dark:text-white">उमंगप्रवाह</span>
                    </div>
                    <p class="text-ink-600 dark:text-gray-400 text-sm leading-relaxed max-w-sm">
                        हिंदी साहित्य की अविरल धारा। हम डिजिटल माध्यम से साहित्य के संरक्षण और नव-लेखन को प्रोत्साहित
                        करने के लिए वचनबद्ध हैं।
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-ink-900 dark:text-white mb-6 uppercase tracking-wider text-xs">त्वरित लिंक
                    </h4>
                    <ul class="space-y-4 text-ink-600 dark:text-gray-400 text-sm">
                        <li><a href="index.html" class="hover:text-brand-600 transition-colors">मुख्य पृष्ठ</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">लेखन दिशा-निर्देश</a></li>
                        <li><a href="#" class="hover:text-brand-600 transition-colors">पुरालेख (Archives)</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-ink-900 dark:text-white mb-6 uppercase tracking-wider text-xs">संपर्क
                        सूत्र</h4>
                    <ul class="space-y-4 text-ink-600 dark:text-gray-400 text-sm">
                        <li class="flex gap-3"><i data-lucide="mail" class="w-5 h-5 text-brand-600"></i>
                            editor@umangpravah.com</li>
                        <li class="flex gap-3"><i data-lucide="map-pin" class="w-5 h-5 text-brand-600"></i> नई दिल्ली,
                            भारत</li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-brand-200 dark:border-stone-800 text-center">
                <p class="text-xs text-ink-500 dark:text-gray-500">&copy; 2024 उमंगप्रवाह | संपादक मण्डल द्वारा संचालित
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
        }

        // Navigation scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('py-2', 'shadow-lg');
                nav.classList.remove('h-20');
            } else {
                nav.classList.remove('py-2', 'shadow-lg');
                nav.classList.add('h-20');
            }
        });
    </script>
</body>

</html>