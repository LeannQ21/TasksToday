@extends('layout')

@section('title', $task->title)

@section('content')
    <div class="page-heading">
        <h1>{{ $task->title }}</h1>
        <p>Task details</p>
    </div>

    <div class="content-card">
        <p>
            <strong>Description:</strong><br>
            {{ $task->description ?: 'No description provided.' }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($task->status) }}
        </p>

        <p>
            <strong>Task Date:</strong>
            {{ $task->task_date }}
        </p>

        @auth
            <p>
                <a href="{{ route('tasks.edit', $task) }}" class="button">
                    Edit Task
                </a>
            </p>
        @endauth

        <p>
            <a href="{{ route('tasks.index') }}">Back to All Tasks</a>
        </p>
    </div>
@endsection