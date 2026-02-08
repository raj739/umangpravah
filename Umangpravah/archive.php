<!DOCTYPE html>
<html lang="hi" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>गद्य (Prose) | उमंगप्रवाह</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Tiro+Devanagari+Hindi:ital@0;1&family=Noto+Sans+Devanagari:wght@400;500;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { brand: { 50: '#fff8f1', 600: '#ea580c', 700: '#c2410c' } } } } }
    </script>
    <style>
        h1,
        h2,
        h3,
        .brand-font {
            font-family: 'Tiro Devanagari Hindi', serif;
        }

        body {
            font-family: 'Noto Sans Devanagari', sans-serif;
        }

        .paper-bg {
            background-color: #fdfbf7;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .dark .paper-bg {
            background-color: #0f172a;
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
        }
    </style>
</head>

<body class="paper-bg text-slate-800 dark:text-slate-100 transition-colors duration-300">

    <!-- Navbar -->
    <nav
        class="fixed w-full bg-[#fdfbf7]/95 dark:bg-slate-900/95 backdrop-blur-md shadow-sm z-50 border-b border-orange-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="index.html" class="flex-shrink-0 flex items-center gap-3">
                    <i data-lucide="arrow-left" class="w-6 h-6 text-brand-600"></i>
                    <span class="brand-font text-2xl text-slate-900 dark:text-white">उमंगप्रवाह</span>
                </a>
                <div class="hidden md:flex space-x-8">
                    <a href="padhya.html"
                        class="text-slate-600 dark:text-slate-300 hover:text-brand-600 transition-colors">पद्य</a>
                    <a href="gadhya.html" class="text-brand-600 font-bold border-b-2 border-brand-600">गद्य</a>
                    <a href="archive.html"
                        class="text-slate-600 dark:text-slate-300 hover:text-brand-600 transition-colors">अभिलेखागार</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <section class="pt-32 pb-12 bg-amber-50 dark:bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <i data-lucide="book-open" class="w-12 h-12 text-amber-600 mx-auto mb-4"></i>
            <h1 class="text-5xl font-bold text-slate-900 dark:text-white mb-4">गद्य संसार</h1>
            <p class="text-xl text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                कहानियाँ, संस्मरण और विचारों का विस्तृत कैनवास।
            </p>
        </div>
    </section>

    <!-- Content List -->
    <section class="py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-8">

                <!-- Story Item 1 -->
                <article
                    class="flex flex-col md:flex-row gap-6 bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 hover:border-amber-300 transition-all">
                    <div
                        class="w-full md:w-48 h-32 bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center text-slate-400 flex-shrink-0">
                        <i data-lucide="image" class="w-8 h-8"></i>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <span
                                class="text-xs font-bold text-amber-600 bg-amber-50 dark:bg-amber-900/20 px-2 py-1 rounded mb-2 inline-block">कहानी</span>
                            <span class="text-sm text-slate-400">15 min read</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2 brand-font">बड़े घर की बेटी
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-3 line-clamp-2">
                            बेनीमाधव सिंह गौरीपुर गाँव के जमींदार और नंबरदार थे। उनके पितामह किसी समय बड़े धन-धान्य
                            संपन्न थे...
                        </p>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">मुंशी प्रेमचंद</span>
                            <button class="text-amber-600 font-bold hover:underline text-sm ml-auto">पढ़ना जारी रखें
                                &rarr;</button>
                        </div>
                    </div>
                </article>

                <!-- Essay Item 2 -->
                <article
                    class="flex flex-col md:flex-row gap-6 bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 hover:border-amber-300 transition-all">
                    <div
                        class="w-full md:w-48 h-32 bg-slate-200 dark:bg-slate-700 rounded-lg flex items-center justify-center text-slate-400 flex-shrink-0">
                        <i data-lucide="pen-tool" class="w-8 h-8"></i>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start">
                            <span
                                class="text-xs font-bold text-teal-600 bg-teal-50 dark:bg-teal-900/20 px-2 py-1 rounded mb-2 inline-block">निबंध</span>
                            <span class="text-sm text-slate-400">10 min read</span>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2 brand-font">आचरण की सभ्यता
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400 mb-3 line-clamp-2">
                            विद्या, कला, कविता, साहित्य, धन और राजश्री से भी आचरण की सभ्यता अधिक ज्योतिषमती है...
                        </p>
                        <div class="flex items-center gap-4 mt-2">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">सरदार पूर्ण
                                सिंह</span>
                            <button class="text-amber-600 font-bold hover:underline text-sm ml-auto">पढ़ना जारी रखें
                                &rarr;</button>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-8 text-center border-t border-slate-800">
        <p>&copy; 2024 उमंगप्रवाह. सर्वाधिकार सुरक्षित।</p>
    </footer>

    <script>lucide.createIcons();</script>
</body>

</html>