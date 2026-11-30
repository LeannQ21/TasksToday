@extends('layout')

@section('title', 'Create Task')

@section('content')
    <div class="page-heading">
        <h1>Create a New Task</h1>
        <p>Add a fresh task to your pastry-day checklist.</p>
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

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <p>
                <label for="title">Task Title</label><br>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    required
                >
            </p>

            <p>
                <label for="description">Description</label><br>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                >{{ old('description') }}</textarea>
            </p>

            <p>
                <label for="task_date">Task Date</label><br>
                <input
                    type="date"
                    id="task_date"
                    name="task_date"
                    value="{{ old('task_date', today()->format('Y-m-d')) }}"
                    required
                >
            </p>

            <p>
                <label for="status">Status</label><br>
                <select id="status" name="status" required>
                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="done" {{ old('status') === 'done' ? 'selected' : '' }}>
                        Done
                    </option>
                </select>
            </p>

            <button type="submit" class="button">
                Save Task
            </button>
        </form>
    </div>
@endsection