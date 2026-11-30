<x-mail::message>
# Task Completed

A pastry task has been marked as completed.

**Task:** {{ $task->title }}

**Date:** {{ $task->task_date }}

**Status:** {{ ucfirst($task->status) }}

@if ($task->description)
**Description:**  
{{ $task->description }}
@endif

This task is now complete in the Sweet Tasks management system.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>