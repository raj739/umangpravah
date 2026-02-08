<!DOCTYPE html>
<html lang="hi" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>प्रशासन | उमंगप्रवाह</title>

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
        
    // Check if user is allowed here
    const role = localStorage.getItem('userRole');
    
    // If not admin, send them back to home
    if (role !== 'admin') {
        // alert("Access Denied: Admins only."); // Optional alert
        window.location.href = 'index.php';
    }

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
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 500: '#f59e0b', 600: '#d97706', 700: '#b45309', 800: '#92400e', 900: '#78350f' },
                        success: { 50: '#f0fdf4', 100: '#dcfce7', 600: '#16a34a', 700: '#15803d' },
                        danger: { 50: '#fef2f2', 100: '#fee2e2', 600: '#dc2626', 700: '#b91c1c' }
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
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d6d3d1; border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb { background: #44403c; }

        /* Sidebar Transition */
        .sidebar { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .content-area { transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        
        /* Toast Animation */
        .toast-enter { transform: translateX(100%); }
        .toast-enter-active { transform: translateX(0); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
    </style>
</head>

<body class="text-ink-600 dark:text-gray-300 antialiased h-screen overflow-hidden flex">

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-[120] flex flex-col gap-3"></div>

    <!-- Mobile Overlay -->
    <div id="mobile-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/50 z-30 lg:hidden hidden backdrop-blur-sm transition-opacity"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white dark:bg-stone-900 border-r border-brand-200 dark:border-stone-800 transform -translate-x-full lg:translate-x-0 sidebar flex flex-col h-full shadow-2xl lg:shadow-none">
        <!-- Logo -->
        <div class="h-20 flex items-center gap-3 px-6 border-b border-brand-100 dark:border-stone-800">
            <div class="w-8 h-8 bg-brand-600 rounded flex items-center justify-center text-white font-serif font-bold">उ</div>
            <span class="font-display text-xl text-ink-900 dark:text-white tracking-wide">प्रशासन कक्ष</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="#" class="flex items-center gap-3 px-4 py-3 bg-brand-50 dark:bg-brand-900/20 text-brand-700 dark:text-brand-400 rounded-xl font-medium shadow-sm border border-brand-100 dark:border-brand-800/50">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> डैशबोर्ड (Dashboard)
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-ink-600 dark:text-gray-400 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-xl font-medium transition-colors">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i> स्वीकृत रचनाएँ
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-ink-600 dark:text-gray-400 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-xl font-medium transition-colors">
                <i data-lucide="users" class="w-5 h-5"></i> लेखक सूची
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-ink-600 dark:text-gray-400 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-xl font-medium transition-colors">
                <i data-lucide="settings" class="w-5 h-5"></i> सेटिंग्स
            </a>
        </nav>

        <!-- User Footer -->
        <div class="p-4 border-t border-brand-100 dark:border-stone-800 bg-brand-50/30 dark:bg-stone-900">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-brand-200 dark:bg-stone-700 flex items-center justify-center text-brand-800 dark:text-white font-bold">A</div>
                <div>
                    <p class="text-sm font-bold text-ink-900 dark:text-white">Admin User</p>
                    <p class="text-xs text-ink-500">super@admin.com</p>
                </div>
            </div>
            <button onclick="window.location.href='index.html'" class="w-full flex items-center justify-center gap-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i data-lucide="log-out" class="w-4 h-4"></i> लॉग आउट
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full relative overflow-hidden">
        
        <!-- Top Bar -->
        <header class="h-20 bg-white/80 dark:bg-stone-900/80 backdrop-blur-md border-b border-brand-200 dark:border-stone-800 flex items-center justify-between px-6 z-20">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 -ml-2 text-ink-600 hover:bg-stone-100 rounded-lg lg:hidden">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h1 class="text-xl font-serif font-bold text-ink-900 dark:text-white">लंबित रचनाएँ (Pending Approval)</h1>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="document.documentElement.classList.toggle('dark')" class="p-2 text-ink-600 dark:text-gray-400 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-full">
                    <i data-lucide="moon" class="w-5 h-5 hidden dark:block"></i>
                    <i data-lucide="sun" class="w-5 h-5 block dark:hidden"></i>
                </button>
            </div>
        </header>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-8">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Card 1 -->
                <div class="bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-brand-100 dark:border-stone-700 flex items-center gap-4">
                    <div class="p-3 bg-brand-100 dark:bg-brand-900/30 rounded-xl text-brand-600"><i data-lucide="hourglass" class="w-6 h-6"></i></div>
                    <div>
                        <p class="text-sm text-ink-500 dark:text-gray-400">लंबित (Pending)</p>
                        <p class="text-2xl font-bold text-ink-900 dark:text-white" id="count-pending">0</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-brand-100 dark:border-stone-700 flex items-center gap-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-xl text-green-600"><i data-lucide="check-circle" class="w-6 h-6"></i></div>
                    <div>
                        <p class="text-sm text-ink-500 dark:text-gray-400">प्रकाशित (Live)</p>
                        <p class="text-2xl font-bold text-ink-900 dark:text-white">1,248</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-brand-100 dark:border-stone-700 flex items-center gap-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-xl text-purple-600"><i data-lucide="feather" class="w-6 h-6"></i></div>
                    <div>
                        <p class="text-sm text-ink-500 dark:text-gray-400">आज की रचनाएँ</p>
                        <p class="text-2xl font-bold text-ink-900 dark:text-white">12</p>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="bg-white dark:bg-stone-800 p-6 rounded-2xl shadow-sm border border-brand-100 dark:border-stone-700 flex items-center gap-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-xl text-blue-600"><i data-lucide="users" class="w-6 h-6"></i></div>
                    <div>
                        <p class="text-sm text-ink-500 dark:text-gray-400">कुल लेखक</p>
                        <p class="text-2xl font-bold text-ink-900 dark:text-white">856</p>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white dark:bg-stone-800 rounded-2xl shadow-sm border border-brand-100 dark:border-stone-700 overflow-hidden">
                <div class="p-6 border-b border-brand-100 dark:border-stone-700 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-ink-900 dark:text-white font-serif">अनुमोदन की प्रतीक्षा (Waiting for Approval)</h2>
                    <div class="flex gap-2">
                        <button class="p-2 text-ink-500 hover:bg-stone-100 dark:hover:bg-stone-700 rounded-lg"><i data-lucide="filter" class="w-4 h-4"></i></button>
                        <button class="p-2 text-ink-500 hover:bg-stone-100 dark:hover:bg-stone-700 rounded-lg"><i data-lucide="refresh-cw" class="w-4 h-4"></i></button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-stone-50 dark:bg-stone-900 text-xs uppercase tracking-wider text-ink-500 dark:text-gray-400 font-semibold">
                                <th class="p-4 border-b dark:border-stone-700">रचना (Title)</th>
                                <th class="p-4 border-b dark:border-stone-700">लेखक (Author)</th>
                                <th class="p-4 border-b dark:border-stone-700">विधा (Type)</th>
                                <th class="p-4 border-b dark:border-stone-700">दिनांक (Date)</th>
                                <th class="p-4 border-b dark:border-stone-700 text-right">कार्य (Actions)</th>
                            </tr>
                        </thead>
                        <tbody id="pending-table-body" class="text-sm text-ink-700 dark:text-gray-300 divide-y divide-brand-50 dark:divide-stone-700">
                            <!-- JS Injects Rows Here -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Empty State (Hidden by default) -->
                <div id="empty-state" class="hidden p-12 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-green-50 dark:bg-green-900/20 rounded-full flex items-center justify-center mb-4 text-green-600">
                        <i data-lucide="check-check" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-lg font-bold text-ink-900 dark:text-white mb-2">सब कुछ अद्यतित है!</h3>
                    <p class="text-ink-500 dark:text-gray-400">कोई नई लंबित रचना नहीं है।</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Review Modal -->
    <div id="reviewModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
        <div class="relative bg-white dark:bg-stone-900 rounded-2xl shadow-2xl w-full max-w-2xl border border-stone-200 dark:border-stone-700 max-h-[90vh] flex flex-col">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-stone-100 dark:border-stone-800 flex justify-between items-start bg-paper-50 dark:bg-stone-900 rounded-t-2xl">
                <div>
                    <span id="modal-type" class="inline-block px-2 py-1 bg-brand-100 text-brand-700 text-xs rounded-md font-bold mb-2">TYPE</span>
                    <h3 id="modal-title" class="text-2xl font-serif font-bold text-ink-900 dark:text-white">Title</h3>
                    <p class="text-sm text-ink-500 mt-1">द्वारा: <span id="modal-author" class="font-semibold text-ink-700 dark:text-gray-300">Author</span></p>
                </div>
                <button onclick="closeModal()" class="p-2 hover:bg-stone-100 dark:hover:bg-stone-800 rounded-full transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <!-- Modal Body (Content) -->
            <div class="flex-1 overflow-y-auto p-6 bg-paper-50 dark:bg-stone-900">
                <div id="modal-content" class="prose dark:prose-invert max-w-none font-serif text-lg leading-loose whitespace-pre-line text-ink-800 dark:text-gray-200">
                    <!-- Content goes here -->
                </div>
            </div>

            <!-- Modal Footer (Actions) -->
            <div class="p-6 border-t border-stone-100 dark:border-stone-800 bg-white dark:bg-stone-900 rounded-b-2xl flex justify-end gap-3">
                <button onclick="rejectCurrent()" class="px-5 py-2.5 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 font-semibold transition-colors flex items-center gap-2">
                    <i data-lucide="x-circle" class="w-4 h-4"></i> अस्वीकार करें
                </button>
                <button onclick="approveCurrent()" class="px-5 py-2.5 rounded-xl bg-green-600 text-white hover:bg-green-700 shadow-lg shadow-green-900/20 font-semibold transition-colors flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i> प्रकाशित करें (Approve)
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- Mock Data (Simulating Database) ---
        let pendingData = [
            { id: 101, title: 'बरसात की एक शाम', author: 'रवि कुमार', type: 'poem', date: '2024-03-20', content: 'बादल घिरे हैं आसमान में,\nमन मेरा भी आज मयूर सा नाचे...\n(यह एक सुंदर कविता है जो वर्षा ऋतु का वर्णन करती है।)' },
            { id: 102, title: 'बदलते रिश्ते', author: 'सुनीता शर्मा', type: 'story', date: '2024-03-19', content: 'शहर की भागदौड़ में अक्सर रिश्ते पीछे छूट जाते हैं। मोहन आज जब अपने पुराने घर पहुँचा...\n(यह कहानी आधुनिक जीवन शैली पर कटाक्ष है।)' },
            { id: 103, title: 'समाज और साहित्य', author: 'डॉ. वर्मा', type: 'article', date: '2024-03-18', content: 'साहित्य केवल मनोरंजन नहीं, बल्कि समाज का दर्पण है। आज के दौर में...' },
            { id: 104, title: 'प्रेमचंद की प्रासंगिकता', author: 'अमित सिंह', type: 'criticism', date: '2024-03-18', content: 'गोदान में होरी की पीड़ा आज भी किसान की पीड़ा है...' },
            { id: 105, title: 'विरह वेदना', author: 'काव्या', type: 'poem', date: '2024-03-17', content: 'नैनों से नीर बहे, तुम बिन जिया न जाए...' }
        ];

        let currentReviewId = null;

        // --- Initialization ---
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            renderTable();
            updateStats();
        });

        // --- Render Functions ---
        function renderTable() {
            const tbody = document.getElementById('pending-table-body');
            const emptyState = document.getElementById('empty-state');
            
            tbody.innerHTML = '';

            if (pendingData.length === 0) {
                emptyState.classList.remove('hidden');
                return;
            } else {
                emptyState.classList.add('hidden');
            }

            pendingData.forEach(item => {
                const tr = document.createElement('tr');
                tr.className = 'hover:bg-brand-50/50 dark:hover:bg-stone-700/30 transition-colors group';
                tr.innerHTML = `
                    <td class="p-4 font-medium text-ink-900 dark:text-white">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                            ${item.title}
                        </div>
                    </td>
                    <td class="p-4">${item.author}</td>
                    <td class="p-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getTypeClass(item.type)}">
                            ${getTypeLabel(item.type)}
                        </span>
                    </td>
                    <td class="p-4 text-ink-500">${formatDate(item.date)}</td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <button onclick="openReview(${item.id})" class="p-2 text-brand-600 hover:bg-brand-50 rounded-lg dark:hover:bg-stone-700" title="Review">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <button onclick="approveItem(${item.id})" class="p-2 text-green-600 hover:bg-green-50 rounded-lg dark:hover:bg-green-900/20" title="Approve">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </button>
                            <button onclick="rejectItem(${item.id})" class="p-2 text-red-600 hover:bg-red-50 rounded-lg dark:hover:bg-red-900/20" title="Reject">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            lucide.createIcons();
        }

        function updateStats() {
            document.getElementById('count-pending').textContent = pendingData.length;
        }

        // --- Helpers ---
        function getTypeClass(type) {
            const classes = {
                'poem': 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                'story': 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300',
                'article': 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                'criticism': 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300'
            };
            return classes[type] || 'bg-gray-100 text-gray-800';
        }

        function getTypeLabel(type) {
            const labels = { 'poem': 'कविता', 'story': 'कहानी', 'article': 'लेख', 'criticism': 'आलोचना' };
            return labels[type] || 'अन्य';
        }

        function formatDate(dateStr) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('hi-IN', options);
        }

        // --- Actions ---
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('mobile-overlay').classList.toggle('hidden');
        }

        // --- Review Modal Logic ---
        function openReview(id) {
            const item = pendingData.find(d => d.id === id);
            if (!item) return;

            currentReviewId = id;
            document.getElementById('modal-title').textContent = item.title;
            document.getElementById('modal-author').textContent = item.author;
            document.getElementById('modal-content').textContent = item.content;
            document.getElementById('modal-type').textContent = getTypeLabel(item.type);
            
            const modal = document.getElementById('reviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            currentReviewId = null;
        }

        // --- Approval/Rejection Logic ---
        function approveCurrent() {
            if(currentReviewId) approveItem(currentReviewId);
            closeModal();
        }

        function rejectCurrent() {
            if(currentReviewId) rejectItem(currentReviewId);
            closeModal();
        }

        async function approveItem(id) {
            // In a real app: await fetch('/api/approve', { method: 'POST', body: JSON.stringify({id}) });
            
            // Simulating API delay
            showToast("प्रक्रिया चल रही है...", "info");
            await new Promise(r => setTimeout(r, 600));

            pendingData = pendingData.filter(item => item.id !== id);
            renderTable();
            updateStats();
            showToast("रचना सफलतापूर्वक प्रकाशित कर दी गई!", "success");
        }

        async function rejectItem(id) {
            if(!confirm("क्या आप सुनिश्चित हैं कि आप इस रचना को अस्वीकार करना चाहते हैं?")) return;

            // In a real app: await fetch('/api/reject', { method: 'POST', body: JSON.stringify({id}) });
            
            pendingData = pendingData.filter(item => item.id !== id);
            renderTable();
            updateStats();
            showToast("रचना अस्वीकार कर दी गई।", "danger");
        }

        // Toast Notification (Reused)
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            let colors = '';
            let icon = '';
            
            if(type === 'success') { colors = 'bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200'; icon = 'check-circle'; }
            else if(type === 'danger') { colors = 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-800 dark:text-red-200'; icon = 'alert-circle'; }
            else { colors = 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-200'; icon = 'info'; }

            toast.className = `flex items-center gap-3 px-4 py-3 rounded-xl border shadow-lg backdrop-blur-sm toast-enter ${colors}`;
            toast.innerHTML = `<i data-lucide="${icon}" class="w-5 h-5"></i><span class="font-medium text-sm">${message}</span>`;
            
            container.appendChild(toast);
            lucide.createIcons();
            
            requestAnimationFrame(() => { 
                toast.classList.add('toast-enter-active'); 
                toast.classList.remove('toast-enter'); 
            });
            
            setTimeout(() => { 
                toast.style.transform = 'translateX(100%)'; 
                toast.style.opacity = '0'; 
                setTimeout(() => toast.remove(), 300); 
            }, 3000);
        }
    </script>
</body>
</html>