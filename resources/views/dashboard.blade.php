@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <h1>Sweet Tasks Dashboard</h1>
        <p>Welcome back to your pastry planning space.</p>
    </div>

    <div class="content-card">
        <h2>Hello, {{ Auth::user()->name ?? Auth::user()->full_name }}!</h2>

        <p>
            Keep your bakery tasks organized, updated, and ready for the day.
        </p>

        <div class="actions">
            <a href="{{ route('home') }}" class="button">
                Today's Tasks
            </a>

            <a href="{{ route('tasks.index') }}" class="button">
                View All Tasks
            </a>

            <a href="{{ route('tasks.create') }}" class="button">
                Create New Task
            </a>
        </div>
    </div>
@endsection