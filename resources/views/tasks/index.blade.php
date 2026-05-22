<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TugasKita - Sistem Manajemen Tugas Sekolah</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="TugasKita adalah aplikasi manajemen tugas sekolah interaktif untuk membantu siswa mengelola tugas, memantau tenggat waktu, dan mendapatkan pengingat secara real-time.">
    <meta name="author" content="TugasKita Team">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS & JS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen selection:bg-indigo-500 selection:text-white overflow-x-hidden">

    <!-- Background Gradients (Aesthetic Glassmorphism) -->
    <div class="fixed top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-indigo-500/10 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-emerald-500/10 blur-[120px] pointer-events-none z-0"></div>
    <div class="fixed top-[30%] right-[10%] w-[30%] h-[30%] rounded-full bg-purple-500/5 blur-[100px] pointer-events-none z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <header class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-10 pb-6 border-b border-slate-800/60">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white via-slate-100 to-indigo-300">TugasKita</h1>
                    <p class="text-xs text-slate-400">Sistem Manajemen Tugas Sekolah Premium</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Clock Widget -->
                <div class="hidden md:flex items-center gap-2 bg-slate-900/60 border border-slate-800/80 px-4 py-2 rounded-xl backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span id="digital-clock" class="text-sm font-semibold text-slate-300">00:00:00</span>
                </div>
                
                <!-- Request Notification Button -->
                <button id="enable-notifications" class="hidden flex items-center gap-2 bg-slate-900/60 border border-slate-800/80 hover:bg-slate-800/60 px-4 py-2 rounded-xl text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    Aktifkan Notifikasi
                </button>

                <button id="add-task-btn" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30 hover:shadow-indigo-500/40 hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tugas Baru
                </button>
            </div>
        </header>

        <!-- Stats Section -->
        <section class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <!-- Total Tasks -->
            <div class="stat-card bg-slate-900/40 border border-slate-800/60 p-5 rounded-2xl backdrop-blur-md transition-all duration-300 hover:border-indigo-500/30 group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Total Tugas</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-total" class="text-3xl font-extrabold text-white">{{ $stats['total'] }}</span>
                    <span class="text-xs text-slate-500">tugas</span>
                </div>
                <div class="w-full bg-slate-800 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div class="bg-indigo-500 h-full rounded-full transition-all duration-500" style="width: 100%"></div>
                </div>
            </div>
            
            <!-- Pending Tasks -->
            <div class="stat-card bg-slate-900/40 border border-slate-800/60 p-5 rounded-2xl backdrop-blur-md transition-all duration-300 hover:border-slate-500/30 group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Belum Mulai</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-pending" class="text-3xl font-extrabold text-slate-300">{{ $stats['pending'] }}</span>
                    <span class="text-xs text-slate-500">tugas</span>
                </div>
                <div class="w-full bg-slate-800 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div id="stat-pending-progress" class="bg-slate-500 h-full rounded-full transition-all duration-500" style="width: {{ $stats['total'] > 0 ? ($stats['pending'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>

            <!-- In Progress Tasks -->
            <div class="stat-card bg-slate-900/40 border border-slate-800/60 p-5 rounded-2xl backdrop-blur-md transition-all duration-300 hover:border-sky-500/30 group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sedang Dikerjakan</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-in-progress" class="text-3xl font-extrabold text-sky-400">{{ $stats['in_progress'] }}</span>
                    <span class="text-xs text-slate-500">tugas</span>
                </div>
                <div class="w-full bg-slate-800 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div id="stat-in-progress-progress" class="bg-sky-400 h-full rounded-full transition-all duration-500" style="width: {{ $stats['total'] > 0 ? ($stats['in_progress'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>

            <!-- Completed Tasks -->
            <div class="stat-card bg-slate-900/40 border border-slate-800/60 p-5 rounded-2xl backdrop-blur-md transition-all duration-300 hover:border-emerald-500/30 group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Selesai</p>
                <div class="flex items-baseline gap-2">
                    <span id="stat-completed" class="text-3xl font-extrabold text-emerald-400">{{ $stats['completed'] }}</span>
                    <span class="text-xs text-slate-500">tugas</span>
                </div>
                <div class="w-full bg-slate-800 h-1.5 rounded-full mt-4 overflow-hidden">
                    <div id="stat-completed-progress" class="bg-emerald-400 h-full rounded-full transition-all duration-500" style="width: {{ $stats['total'] > 0 ? ($stats['completed'] / $stats['total']) * 100 : 0 }}%"></div>
                </div>
            </div>

            <!-- Due Soon / Overdue Alerts -->
            <div class="stat-card col-span-2 lg:col-span-1 bg-slate-900/40 border border-slate-800/60 p-5 rounded-2xl backdrop-blur-md transition-all duration-300 hover:border-rose-500/30 group">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Perhatian / Kritis</p>
                <div class="flex items-center gap-4">
                    <div class="flex flex-col">
                        <span class="text-xs text-rose-400">Terlewat</span>
                        <span id="stat-overdue" class="text-2xl font-extrabold text-rose-500">{{ $stats['overdue'] }}</span>
                    </div>
                    <div class="h-8 w-px bg-slate-800"></div>
                    <div class="flex flex-col">
                        <span class="text-xs text-amber-400">Mendekati</span>
                        <span id="stat-due-soon" class="text-2xl font-extrabold text-amber-500">{{ $stats['due_soon'] }}</span>
                    </div>
                </div>
                <div class="text-[10px] text-slate-500 mt-3">Tugas belum selesai yang mendekati tenggat.</div>
            </div>
        </section>

        <!-- Reminders / Urgency Alert Panel -->
        <section id="reminders-panel" class="mb-8 {{ $reminders->isEmpty() ? 'hidden' : '' }}">
            <div class="bg-rose-500/10 border border-rose-500/30 rounded-2xl p-5 backdrop-blur-md flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="p-2 rounded-xl bg-rose-500/20 text-rose-400 border border-rose-500/20 shrink-0">
                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-rose-400">Peringatan Tenggat Waktu Penting!</h2>
                        <p class="text-sm text-slate-300 mt-0.5">Beberapa tugas sekolah Anda sudah melewati batas atau harus dikumpulkan segera:</p>
                        
                        <div id="reminders-list" class="flex flex-wrap gap-2 mt-3">
                            @foreach($reminders as $reminder)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold {{ $reminder->is_overdue ? 'bg-rose-950/80 text-rose-400 border border-rose-500/30' : 'bg-amber-950/80 text-amber-400 border border-amber-500/30' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $reminder->is_overdue ? 'bg-rose-500' : 'bg-amber-500 animate-ping' }}"></span>
                                    {{ $reminder->subject }}: {{ $reminder->title }} 
                                    <span class="text-[10px] opacity-80">({{ $reminder->is_overdue ? 'Terlewat!' : $reminder->deadline->diffForHumans() }})</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filters & Toolbar -->
        <section class="bg-slate-900/30 border border-slate-800/40 p-4 rounded-2xl backdrop-blur-md mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Left: Search and Subject Filter -->
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <!-- Search Input -->
                <div class="relative w-full sm:w-64">
                    <input type="text" id="search-input" placeholder="Cari judul/deskripsi tugas..." class="w-full bg-slate-950/70 border border-slate-800/80 text-sm text-slate-100 rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Subject Dropdown Filter -->
                <div class="relative w-full sm:w-48">
                    <select id="subject-filter" class="w-full bg-slate-950/70 border border-slate-800/80 text-sm text-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 cursor-pointer appearance-none">
                        <option value="">Semua Pelajaran</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub }}">{{ $sub }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Right: Status Tabs -->
            <div class="flex items-center bg-slate-950/60 p-1.5 rounded-xl border border-slate-800/80 overflow-x-auto w-full md:w-auto">
                <button class="status-tab px-4 py-1.5 text-xs font-semibold rounded-lg text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 whitespace-nowrap transition-all duration-200" data-status="">
                    Semua
                </button>
                <button class="status-tab px-4 py-1.5 text-xs font-semibold rounded-lg text-slate-400 hover:text-slate-200 whitespace-nowrap transition-all duration-200" data-status="pending">
                    Belum Mulai
                </button>
                <button class="status-tab px-4 py-1.5 text-xs font-semibold rounded-lg text-slate-400 hover:text-slate-200 whitespace-nowrap transition-all duration-200" data-status="in_progress">
                    Dikerjakan
                </button>
                <button class="status-tab px-4 py-1.5 text-xs font-semibold rounded-lg text-slate-400 hover:text-slate-200 whitespace-nowrap transition-all duration-200" data-status="completed">
                    Selesai
                </button>
            </div>
        </section>

        <!-- Tasks Board/List -->
        <main>
            <div id="tasks-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @include('tasks.partials.task_list')
            </div>
        </main>
        
        <!-- Footer Info -->
        <footer class="mt-20 text-center text-xs text-slate-500 pb-8 border-t border-slate-900 pt-6">
            <p>&copy; 2026 TugasKita. Dibuat dengan cinta untuk mempermudah belajar di sekolah.</p>
        </footer>
    </div>

    <!-- Task CRUD Modal -->
    <div id="task-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm modal-backdrop"></div>
        
        <!-- Modal Content Container -->
        <div class="bg-[#0f1524] border border-slate-800 rounded-3xl w-full max-w-lg mx-4 overflow-hidden shadow-2xl relative z-10 scale-95 opacity-0 transition-all duration-300 transform" id="modal-container">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-slate-800/80 flex items-center justify-between">
                <h3 class="text-lg font-bold text-white flex items-center gap-2" id="modal-title">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tambah Tugas Baru
                </h3>
                <button type="button" class="close-modal-btn p-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-400 hover:text-white transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Modal Form -->
            <form id="task-form" class="p-6 space-y-4">
                <input type="hidden" id="task-id" name="id">
                
                <!-- Judul Tugas -->
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Judul Tugas <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" required placeholder="Contoh: PR Matematika Halaman 42" class="w-full bg-slate-950 border border-slate-800/80 text-sm text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200">
                </div>

                <!-- Deskripsi Tugas -->
                <div>
                    <label for="description" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Deskripsi / Detail Tugas</label>
                    <textarea id="description" name="description" rows="3" placeholder="Jelaskan detail tugas, instruksi guru, atau catatan tambahan..." class="w-full bg-slate-950 border border-slate-800/80 text-sm text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200 resize-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Mata Pelajaran -->
                    <div>
                        <label for="subject" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Mata Pelajaran <span class="text-slate-500">(Opsional)</span></label>
                        <input type="text" id="subject" name="subject" placeholder="Matematika, Fisika, dll." list="subject-list" class="w-full bg-slate-950 border border-slate-800/80 text-sm text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200">
                        <datalist id="subject-list">
                            <option value="Matematika">
                            <option value="Fisika">
                            <option value="Kimia">
                            <option value="Biologi">
                            <option value="Bahasa Indonesia">
                            <option value="Bahasa Inggris">
                            <option value="Sejarah">
                        </datalist>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status Awal</label>
                        <select id="status" name="status" class="w-full bg-slate-950 border border-slate-800/80 text-sm text-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 cursor-pointer appearance-none">
                            <option value="pending">Belum Mulai</option>
                            <option value="in_progress">Sedang Dikerjakan</option>
                            <option value="completed">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Deadline -->
                    <div>
                        <label for="deadline" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Tenggat Waktu (Deadline) <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" id="deadline" name="deadline" required class="w-full bg-slate-950 border border-slate-800/80 text-sm text-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200">
                    </div>

                    <!-- Reminder Hours -->
                    <div>
                        <label for="reminder_hours" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Pengingat (Jam Sebelum) <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="reminder_hours" name="reminder_hours" required min="1" value="24" class="w-full bg-slate-950 border border-slate-800/80 text-sm text-white rounded-xl px-4 py-2.5 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-200">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs text-slate-500 font-semibold">jam</span>
                        </div>
                    </div>
                </div>

                <!-- Footer / Tombol Simpan -->
                <div class="pt-4 border-t border-slate-800/80 flex items-center justify-end gap-3">
                    <button type="button" class="close-modal-btn px-5 py-2.5 rounded-xl border border-slate-800 text-slate-400 hover:text-white hover:bg-slate-900 text-sm font-semibold transition-all duration-200">
                        Batal
                    </button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/20 transition-all duration-200">
                        Simpan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 px-4 py-3.5 rounded-xl border bg-slate-950/95 text-slate-100 shadow-2xl backdrop-blur-md translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div id="toast-icon-success" class="p-1.5 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 hidden">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div id="toast-icon-error" class="p-1.5 rounded-lg bg-rose-500/20 text-rose-400 border border-rose-500/20 hidden">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <span id="toast-message" class="text-sm font-medium">Tugas berhasil ditambahkan!</span>
    </div>

</body>
</html>
