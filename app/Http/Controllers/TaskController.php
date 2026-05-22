<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     */
    public function index(Request $request)
    {
        $query = Task::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Subject filter
        if ($request->filled('subject')) {
            $query->where('subject', $request->input('subject'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Sort by deadline
        $tasks = $query->orderBy('deadline', 'asc')->get();

        // Get unique subjects for filter dropdown
        $subjects = Task::select('subject')->distinct()->pluck('subject')->filter()->values();

        // Fetch task summary statistics
        $stats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'completed' => Task::where('status', 'completed')->count(),
            'due_soon' => Task::get()->filter(function($task) {
                return $task->is_due_soon;
            })->count(),
            'overdue' => Task::get()->filter(function($task) {
                return $task->is_overdue;
            })->count(),
        ];

        // Fetch tasks that are due soon or overdue for reminders
        $reminders = Task::get()->filter(function($task) {
            return $task->is_due_soon || $task->is_overdue;
        })->values();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('tasks.partials.task_list', compact('tasks'))->render(),
                'stats' => $stats,
                'reminders' => $reminders
            ]);
        }

        return view('tasks.index', compact('tasks', 'subjects', 'stats', 'reminders'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'nullable|string|max:100',
            'status' => 'required|in:pending,in_progress,completed',
            'deadline' => 'required|date',
            'reminder_hours' => 'required|integer|min:1',
        ]);

        if (empty($validated['subject'])) {
            $validated['subject'] = 'Umum';
        }

        $task = Task::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil ditambahkan!',
            'task' => $task
        ]);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        return response()->json([
            'success' => true,
            'task' => $task
        ]);
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'nullable|string|max:100',
            'status' => 'required|in:pending,in_progress,completed',
            'deadline' => 'required|date',
            'reminder_hours' => 'required|integer|min:1',
        ]);

        if (empty($validated['subject'])) {
            $validated['subject'] = 'Umum';
        }

        $task->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui!',
            'task' => $task
        ]);
    }

    /**
     * Quick toggle/update task status.
     */
    public function toggleStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status tugas berhasil diperbarui!',
            'task' => $task
        ]);
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dihapus!'
        ]);
    }
}
