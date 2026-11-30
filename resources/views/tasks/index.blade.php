@extends('layout')

@section('title', 'All Pastry Tasks')

@section('content')
    <div class="page-heading">
        <h1>All Pastry Tasks</h1>
        <p>Keep every sweet task organized and ready for the day.</p>
    </div>

    <div class="content-card">
        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @auth
            <p>
                <a href="{{ route('tasks.create') }}" class="button">
                    Create New Task
                </a>
            </p>
        @else
            <p>
                <a href="{{ route('login') }}">Log in to manage tasks</a>
            </p>
        @endauth

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Task</th>
                    <th>Status</th>
                    <th>Date</th>

                    @auth
                        <th>Actions</th>
                    @endauth
                </tr>
            </thead>

            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>

                        <td>
                            <a href="{{ route('tasks.show', $task) }}">
                                {{ $task->title }}
                            </a>
                        </td>

                        <td>{{ ucfirst($task->status) }}</td>
                        <td>{{ $task->task_date }}</td>

                        @auth
                            <td>
                                <div class="actions">
                                    <a href="{{ route('tasks.edit', $task) }}">
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('tasks.destroy', $task) }}"
                                        onsubmit="return confirm('Archive this task?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="button">
                                            Archive
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endauth
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->check() ? 5 : 4 }}">
                            No tasks found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection