// CSRF Token setup for AJAX
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const addBtn = document.getElementById('add-task-btn');
    const modal = document.getElementById('task-modal');
    const modalContainer = document.getElementById('modal-container');
    const closeModalBtns = document.querySelectorAll('.close-modal-btn');
    const taskForm = document.getElementById('task-form');
    const modalTitle = document.getElementById('modal-title');
    
    // Inputs/Fields
    const taskIdField = document.getElementById('task-id');
    const titleField = document.getElementById('title');
    const descriptionField = document.getElementById('description');
    const subjectField = document.getElementById('subject');
    const statusField = document.getElementById('status');
    const deadlineField = document.getElementById('deadline');
    const reminderHoursField = document.getElementById('reminder_hours');

    // Filters
    const searchInput = document.getElementById('search-input');
    const subjectFilter = document.getElementById('subject-filter');
    const statusTabs = document.querySelectorAll('.status-tab');
    
    // Statistics Elements
    const statTotal = document.getElementById('stat-total');
    const statPending = document.getElementById('stat-pending');
    const statInProgress = document.getElementById('stat-in-progress');
    const statCompleted = document.getElementById('stat-completed');
    const statDueSoon = document.getElementById('stat-due-soon');
    const statOverdue = document.getElementById('stat-overdue');
    const pendingProgress = document.getElementById('stat-pending-progress');
    const inProgressProgress = document.getElementById('stat-in-progress-progress');
    const completedProgress = document.getElementById('stat-completed-progress');
    
    // Reminders
    const remindersPanel = document.getElementById('reminders-panel');
    const remindersList = document.getElementById('reminders-list');
    
    // Toast Elements
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');
    const toastIconSuccess = document.getElementById('toast-icon-success');
    const toastIconError = document.getElementById('toast-icon-error');

    // Active state tracking
    let currentStatusFilter = '';
    let searchTimeout = null;

    // --- 1. DIGITAL CLOCK ---
    const updateClock = () => {
        const clockEl = document.getElementById('digital-clock');
        if (clockEl) {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
        }
    };
    setInterval(updateClock, 1000);
    updateClock();

    // --- 2. NOTIFICATIONS SYSTEM ---
    const notificationBtn = document.getElementById('enable-notifications');
    
    const checkNotificationPermission = () => {
        if ('Notification' in window) {
            if (Notification.permission === 'default') {
                notificationBtn.classList.remove('hidden');
            } else {
                notificationBtn.classList.add('hidden');
            }
        }
    };

    if (notificationBtn) {
        notificationBtn.addEventListener('click', () => {
            if ('Notification' in window) {
                Notification.requestPermission().then(permission => {
                    if (permission === 'granted') {
                        showToast('Notifikasi desktop aktif!', false);
                        checkNotificationPermission();
                        // Trigger test notification
                        new Notification('TugasKita', {
                            body: 'Sistem pengingat tugas sekolah telah diaktifkan.',
                            icon: '/favicon.ico'
                        });
                    }
                });
            }
        });
    }
    checkNotificationPermission();

    const triggerDesktopNotification = (title, body) => {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, {
                body: body,
                icon: '/favicon.ico'
            });
        }
    };

    // --- 3. TOAST NOTIFICATION ---
    const showToast = (message, isError = false) => {
        toastMessage.textContent = message;
        if (isError) {
            toastIconError.classList.remove('hidden');
            toastIconSuccess.classList.add('hidden');
            toast.classList.add('border-rose-500/30', 'bg-rose-950/95');
            toast.classList.remove('border-emerald-500/30', 'bg-slate-950/95');
        } else {
            toastIconSuccess.classList.remove('hidden');
            toastIconError.classList.add('hidden');
            toast.classList.add('border-emerald-500/30', 'bg-slate-950/95');
            toast.classList.remove('border-rose-500/30', 'bg-rose-950/95');
        }
        
        toast.classList.remove('translate-y-20', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        
        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-20', 'opacity-0');
        }, 3500);
    };

    // --- 4. MODAL TRANSITIONS ---
    const openModal = (title = 'Tambah Tugas Baru', isEdit = false) => {
        modalTitle.innerHTML = isEdit ? `
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg> Edit Tugas Sekolah
        ` : `
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg> Tambah Tugas Baru
        `;
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContainer.classList.remove('scale-95', 'opacity-0');
            modalContainer.classList.add('scale-100', 'opacity-100');
        }, 10);
    };

    const closeModal = () => {
        modalContainer.classList.remove('scale-100', 'opacity-100');
        modalContainer.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            taskForm.reset();
            taskIdField.value = '';
        }, 300);
    };

    if (addBtn) addBtn.addEventListener('click', () => openModal('Tambah Tugas Baru', false));
    closeModalBtns.forEach(btn => btn.addEventListener('click', closeModal));
    
    // Close modal on click outside content
    modal.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-backdrop')) {
            closeModal();
        }
    });

    // --- 5. AJAX FETCH & RENDER REFRESH ---
    const refreshTasks = () => {
        const search = searchInput.value;
        const subject = subjectFilter.value;
        const status = currentStatusFilter;

        const url = new URL(window.location.origin + '/');
        if (search) url.searchParams.append('search', search);
        if (subject) url.searchParams.append('subject', subject);
        if (status) url.searchParams.append('status', status);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            // Update Grid
            document.getElementById('tasks-grid').innerHTML = data.html;
            
            // Update Stats
            statTotal.textContent = data.stats.total;
            statPending.textContent = data.stats.pending;
            statInProgress.textContent = data.stats.in_progress;
            statCompleted.textContent = data.stats.completed;
            statOverdue.textContent = data.stats.overdue;
            statDueSoon.textContent = data.stats.due_soon;

            // Update Progress bars
            const total = data.stats.total;
            pendingProgress.style.width = total > 0 ? `${(data.stats.pending / total) * 100}%` : '0%';
            inProgressProgress.style.width = total > 0 ? `${(data.stats.in_progress / total) * 100}%` : '0%';
            completedProgress.style.width = total > 0 ? `${(data.stats.completed / total) * 100}%` : '0%';

            // Update Reminders Panel
            if (data.reminders.length > 0) {
                remindersPanel.classList.remove('hidden');
                
                // Build new list
                let html = '';
                data.reminders.forEach(reminder => {
                    const isOverdue = new Date(reminder.deadline) < new Date();
                    const badgeClass = isOverdue ? 
                        'bg-rose-950/80 text-rose-400 border border-rose-500/30' : 
                        'bg-amber-950/80 text-amber-400 border border-amber-500/30';
                    const dotClass = isOverdue ? 'bg-rose-500' : 'bg-amber-500 animate-ping';
                    const relativeText = isOverdue ? 'Terlewat!' : 'Segera dikumpulkan!';
                    
                    html += `
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold ${badgeClass}">
                            <span class="w-1.5 h-1.5 rounded-full ${dotClass}"></span>
                            ${reminder.subject}: ${reminder.title}
                            <span class="text-[10px] opacity-80">(${relativeText})</span>
                        </span>
                    `;
                });
                remindersList.innerHTML = html;
            } else {
                remindersPanel.classList.add('hidden');
            }

            // Re-bind listeners on dynamic cards
            bindCardListeners();
        })
        .catch(err => {
            console.error('Terjadi kesalahan refresh:', err);
            showToast('Gagal memuat daftar tugas.', true);
        });
    };

    // --- 6. FORM CRUD SUBMISSION ---
    taskForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const id = taskIdField.value;
        const isEdit = !!id;
        const url = isEdit ? `/tasks/${id}` : '/tasks';
        const method = isEdit ? 'PUT' : 'POST';

        const data = {
            title: titleField.value,
            description: descriptionField.value,
            subject: subjectField.value,
            status: statusField.value,
            deadline: deadlineField.value,
            reminder_hours: parseInt(reminderHoursField.value)
        };

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(errData => { throw errData; });
            }
            return res.json();
        })
        .then(resData => {
            closeModal();
            showToast(resData.message, false);
            refreshTasks();

            // Trigger desktop notification if it's due soon
            const task = resData.task;
            if (task.status !== 'completed') {
                const deadline = new Date(task.deadline);
                const hoursLeft = (deadline - new Date()) / (1000 * 60 * 60);
                if (hoursLeft > 0 && hoursLeft <= task.reminder_hours) {
                    triggerDesktopNotification(
                        `Pengingat Tugas: ${task.title}`,
                        `Tugas ${task.subject} memiliki tenggat dalam ${Math.ceil(hoursLeft)} jam!`
                    );
                }
            }
        })
        .catch(err => {
            console.error('Error saat menyimpan tugas:', err);
            if (err.errors) {
                const firstError = Object.values(err.errors)[0][0];
                showToast(firstError, true);
            } else {
                showToast('Gagal menyimpan tugas. Periksa inputan Anda.', true);
            }
        });
    });

    // --- 7. BIND INTERACTIVE LISTENERS ON CARDS ---
    const bindCardListeners = () => {
        // Edit Button click
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = btn.getAttribute('data-id');
                
                fetch(`/tasks/${id}`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const task = data.task;
                        taskIdField.value = task.id;
                        titleField.value = task.title;
                        descriptionField.value = task.description || '';
                        subjectField.value = task.subject || '';
                        statusField.value = task.status;
                        
                        // Format ISO datetime-local input (YYYY-MM-DDTHH:mm)
                        if (task.deadline) {
                            const date = new Date(task.deadline);
                            // Adjusted to local time offset for datetime-local
                            const pad = (num) => String(num).padStart(2, '0');
                            const localString = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
                            deadlineField.value = localString;
                        }
                        
                        reminderHoursField.value = task.reminder_hours;
                        
                        openModal('Edit Tugas Sekolah', true);
                    }
                })
                .catch(err => {
                    console.error('Error fetching task details:', err);
                    showToast('Gagal mengambil data tugas.', true);
                });
            });
        });

        // Delete Button click
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = btn.getAttribute('data-id');
                if (confirm('Apakah Anda yakin ingin menghapus tugas ini?')) {
                    fetch(`/tasks/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, false);
                            refreshTasks();
                        } else {
                            showToast('Gagal menghapus tugas.', true);
                        }
                    })
                    .catch(err => {
                        console.error('Error deleting task:', err);
                        showToast('Gagal menghapus tugas.', true);
                    });
                }
            });
        });

        // Change Status Quick Selector
        document.querySelectorAll('.status-selector').forEach(select => {
            select.addEventListener('change', (e) => {
                const id = select.getAttribute('data-id');
                const newStatus = select.value;

                fetch(`/tasks/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, false);
                        refreshTasks();
                    } else {
                        showToast('Gagal memperbarui status tugas.', true);
                    }
                })
                .catch(err => {
                    console.error('Error toggling status:', err);
                    showToast('Gagal memperbarui status tugas.', true);
                });
            });
        });
    };

    // --- 8. FILTERS & SEARCH EVENT LISTENERS ---
    
    // Status tabs toggle
    statusTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            statusTabs.forEach(t => {
                t.classList.remove('text-indigo-400', 'bg-indigo-500/10', 'border-indigo-500/20');
                t.classList.add('text-slate-400', 'hover:text-slate-200');
                t.removeAttribute('style'); // Clear any style
            });
            tab.classList.add('text-indigo-400', 'bg-indigo-500/10', 'border-indigo-500/20');
            tab.classList.remove('text-slate-400', 'hover:text-slate-200');
            
            currentStatusFilter = tab.getAttribute('data-status');
            refreshTasks();
        });
    });

    // Subject selection dropdown
    subjectFilter.addEventListener('change', refreshTasks);

    // Search input typing with debounce
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            refreshTasks();
        }, 400); // 400ms debounce
    });

    // Initial binding
    bindCardListeners();
});
