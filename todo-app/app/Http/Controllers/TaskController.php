<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->tasks();

        // Filter by status if provided
        if ($request->has('status') && in_array($request->status, ['pending', 'completed'])) {
            $query->where('status', $request->status);
        }

        // Sort by due date (nulls last) and then by created date
        $tasks = $query->orderByRaw('ISNULL(due_date), due_date ASC')
                       ->orderBy('created_at', 'desc')
                       ->get();

        // Count statistics
        $stats = [
            'total' => Auth::user()->tasks()->count(),
            'pending' => Auth::user()->tasks()->pending()->count(),
            'completed' => Auth::user()->tasks()->completed()->count(),
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Task::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        // Ensure the user can only edit their own tasks
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, Task $task)
    {
        // Ensure the user can only update their own tasks
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        // Ensure the user can only delete their own tasks
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $task->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Toggle the status of the specified task.
     */
    public function toggleStatus(Task $task)
    {
        // Ensure the user can only toggle their own tasks
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $task->status = $task->status === 'pending' ? 'completed' : 'pending';
        $task->save();

        $message = $task->status === 'completed' 
            ? 'Task marked as completed!' 
            : 'Task marked as pending!';

        return redirect()->route('dashboard')
            ->with('success', $message);
    }
}
