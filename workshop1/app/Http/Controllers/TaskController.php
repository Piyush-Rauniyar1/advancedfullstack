<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->role === 'admin'
            ? Task::latest()
            : $request->user()->tasks()->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        $tasks = $query->get();

        if ($request->ajax()) {
            if ($request->header('Accept') === 'text/html') {
                return view('tasks.partials.grid', compact('tasks'));
            }

            return response()->json($tasks);
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $request->user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully!');
    }

    public function delete(Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        return view('tasks.partials.delete-confirmation', compact('task'));
    }

    public function destroy(Request $request, Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        $task->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
