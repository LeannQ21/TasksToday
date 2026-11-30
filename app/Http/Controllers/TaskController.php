<?php

namespace App\Http\Controllers;

use App\Mail\TaskCompletedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function today(): View
    {
        $tasks = Task::whereDate('task_date', today())
            ->where('is_archived', false)
            ->orderBy('status')
            ->get();

        return view('welcome', compact('tasks'));
    }

    public function index(): View
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date')
            ->orderBy('id')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'task_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,done'],
        ]);

        $validated['is_archived'] = false;

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'task_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,done'],
        ]);

        $wasAlreadyDone = $task->status === 'done';

        $task->update($validated);

        if (!$wasAlreadyDone && $task->status === 'done') {
            Mail::to(env('TASK_NOTIFICATION_EMAIL'))
                ->send(new TaskCompletedMail($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->update([
            'is_archived' => true,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully.');
    }
}