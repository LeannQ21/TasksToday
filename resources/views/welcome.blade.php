@extends('layout')

@section('title', "Today's Pastry Tasks")

@section('content')
    <div class="page-heading">
        <h1>Today's Pastry Tasks</h1>
        <p>A fresh list of everything that needs to be prepared today.</p>
    </div>

    <div class="content-card">
        @forelse ($tasks as $task)
            <div>
                <h2>
                    <a href="{{ route('tasks.show', $task) }}">
                        {{ $task->title }}
                    </a>
                </h2>

                <p>
                    <strong>Status:</strong>
                    {{ ucfirst($task->status) }}
                </p>

                <p>
                    <strong>Date:</strong>
                    {{ $task->task_date }}
                </p>
            </div>

            @if (!$loop->last)
                <hr>
            @endif
        @empty
            <p>No pastry tasks scheduled for today.</p>
        @endforelse
    </div>
@endsection