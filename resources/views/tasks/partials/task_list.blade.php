@forelse($tasks as $task)
    @php
        $statusClass = '';
        $statusText = '';
        $borderClass = 'border-slate-800/40';
        $bgClass = 'bg-slate-900/60';
        
        if ($task->status === 'completed') {
            $statusClass = 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
            $statusText = 'Selesai';
            $borderClass = 'border-emerald-500/20';
            $bgClass = 'bg-slate-900/30 opacity-75';
        } elseif ($task->is_overdue) {
            $statusClass = 'bg-rose-500/20 text-rose-400 border border-rose-500/30';
            $statusText = 'Terlewat';
            $borderClass = 'border-rose-500/40 glow-rose';
        } elseif ($task->is_due_soon) {
            $statusClass = 'bg-amber-500/20 text-amber-400 border border-amber-500/30';
            $statusText = 'Mendekati Batas';
            $borderClass = 'border-amber-500/40 glow-amber';
        } elseif ($task->status === 'in_progress') {
            $statusClass = 'bg-sky-500/20 text-sky-400 border border-sky-500/30';
            $statusText = 'Dikerjakan';
            $borderClass = 'border-sky-500/20';
        } else {
            $statusClass = 'bg-slate-500/20 text-slate-400 border border-slate-500/30';
            $statusText = 'Belum Mulai';
        }

        // Subjek badge color
        $subject = strtolower($task->subject);
        $subColor = 'bg-indigo-500/10 text-indigo-300 border-indigo-500/20';
        if (str_contains($subject, 'mtk') || str_contains($subject, 'matematika')) {
            $subColor = 'bg-blue-500/10 text-blue-300 border-blue-500/20';
        } elseif (str_contains($subject, 'fis') || str_contains($subject, 'fisika')) {
            $subColor = 'bg-purple-500/10 text-purple-300 border-purple-500/20';
        } elseif (str_contains($subject, 'kim') || str_contains($subject, 'kimia')) {
            $subColor = 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20';
        } elseif (str_contains($subject, 'bio') || str_contains($subject, 'biologi')) {
            $subColor = 'bg-teal-500/10 text-teal-300 border-teal-500/20';
        } elseif (str_contains($subject, 'indo') || str_contains($subject, 'indonesia')) {
            $subColor = 'bg-rose-500/10 text-rose-300 border-rose-500/20';
        } elseif (str_contains($subject, 'ing') || str_contains($subject, 'inggris')) {
            $subColor = 'bg-amber-500/10 text-amber-300 border-amber-500/20';
        }
    @endphp
    
    <div class="task-card flex flex-col justify-between p-6 rounded-2xl border backdrop-blur-md transition-all duration-300 hover:scale-[1.02] {{ $bgClass }} {{ $borderClass }}" data-id="{{ $task->id }}">
        <div>
            <!-- Header Kartu -->
            <div class="flex items-start justify-between gap-4 mb-3">
                <span class="px-3 py-1 text-xs font-semibold rounded-full border {{ $subColor }}">
                    {{ $task->subject }}
                </span>
                
                <span class="px-2.5 py-0.5 text-xs font-medium rounded-full {{ $statusClass }}">
                    {{ $statusText }}
                </span>
            </div>

            <!-- Konten Kartu -->
            <h3 class="text-lg font-bold text-white mb-2 line-clamp-1 {{ $task->status === 'completed' ? 'line-through text-slate-400' : '' }}">
                {{ $task->title }}
            </h3>
            
            <p class="text-sm text-slate-300 mb-4 line-clamp-3 {{ $task->status === 'completed' ? 'text-slate-500' : '' }}">
                {{ $task->description ?: 'Tidak ada deskripsi tambahan.' }}
            </p>
        </div>

        <!-- Footer Kartu -->
        <div class="pt-4 border-t border-slate-800/60 mt-auto">
            <div class="flex items-center gap-2 mb-4 text-xs">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="{{ $task->is_overdue ? 'text-rose-400 font-semibold' : ($task->is_due_soon ? 'text-amber-400 font-semibold' : 'text-slate-300') }}">
                    Tenggat: {{ $task->deadline->translatedFormat('d M Y, H:i') }}
                    @if($task->status !== 'completed')
                        @if($task->is_overdue)
                            <span class="text-rose-500 font-bold block">(Terlewat!)</span>
                        @else
                            <span class="text-slate-400 block text-[10px]">({{ $task->deadline->diffForHumans() }})</span>
                        @endif
                    @endif
                </span>
            </div>

            <div class="flex items-center justify-between gap-2">
                <!-- Dropdown Ganti Status Cepat -->
                <div class="relative inline-block text-left w-full max-w-[140px]">
                    <select class="status-selector w-full bg-slate-950/80 border border-slate-800/80 text-xs text-slate-300 rounded-lg py-1.5 px-2.5 focus:outline-none focus:border-indigo-500 cursor-pointer" data-id="{{ $task->id }}">
                        <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Belum Mulai</option>
                        <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>Dikerjakan</option>
                        <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <!-- Tombol Edit & Hapus -->
                <div class="flex items-center gap-1.5">
                    <button class="edit-btn p-2 rounded-lg bg-slate-800/50 border border-slate-700/30 text-indigo-400 hover:bg-indigo-500/20 hover:text-white transition-all duration-200" title="Edit Tugas" data-id="{{ $task->id }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </button>
                    
                    <button class="delete-btn p-2 rounded-lg bg-slate-800/50 border border-slate-700/30 text-rose-400 hover:bg-rose-500/20 hover:text-white transition-all duration-200" title="Hapus Tugas" data-id="{{ $task->id }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-span-full flex flex-col items-center justify-center py-16 px-4 text-center bg-slate-900/20 border border-slate-800/50 rounded-3xl backdrop-blur-md">
        <div class="w-16 h-16 bg-slate-800/40 text-indigo-400 flex items-center justify-center rounded-2xl border border-slate-700/30 mb-4 animate-bounce">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-1">Semua Beres!</h3>
        <p class="text-sm text-slate-400 max-w-sm">Tidak ada tugas sekolah yang sesuai dengan filter saat ini. Silakan buat tugas baru!</p>
    </div>
@endforelse
