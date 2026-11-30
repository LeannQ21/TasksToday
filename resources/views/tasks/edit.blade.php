@extends('layout')

@section('title', 'Edit Task')

@section('content')
    <div class="page-heading">
        <h1>Edit Task</h1>
        <p>Update the details of this pastry task.</p>
    </div>

    <div class="content-card">
        @if ($errors->any())
            <div class="success-message">
                <strong>Please correct the following:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')

            <p>
                <label for="title">Task Title</label><br>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $task->title) }}"
                    required
                >
            </p>

            <p>
                <label for="description">Description</label><br>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                >{{ old('description', $task->description) }}</textarea>
            </p>

            <p>
                <label for="task_date">Task Date</label><br>
                <input
                    type="date"
                    id="task_date"
                    name="task_date"
                    value="{{ old('task_date', $task->task_date) }}"
                    required
                >
            </p>

            <p>
                <label for="status">Status</label><br>
                <select id="status" name="status" required>
                    <option
                        value="pending"
                        {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}
                    >
                        Pending
                    </option>

                    <option
                        value="done"
                        {{ old('status', $task->status) === 'done' ? 'selected' : '' }}
                    >
                        Done
                    </option>
                </select>
            </p>

            <button type="submit" class="button">
                Update Task
            </button>
        </form>

        <br>

        <form
            method="POST"
            action="{{ route('tasks.destroy', $task) }}"
            onsubmit="return confirm('Archive this task?');"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="button">
                Archive Task
            </button>
        </form>
    </div>
@endsection