@extends('layouts.app')

@section('title', 'Dashboard - To-Do App')

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total Tasks</h6>
                        <h3 class="card-title mb-0">{{ $stats['total'] }}</h3>
                    </div>
                    <i class="fas fa-tasks fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card pending">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Pending</h6>
                        <h3 class="card-title mb-0">{{ $stats['pending'] }}</h3>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card completed">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Completed</h6>
                        <h3 class="card-title mb-0">{{ $stats['completed'] }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h4 class="mb-0 fw-bold">
            <i class="fas fa-clipboard-list me-2 text-primary"></i>My Tasks
        </h4>
    </div>
    <div class="d-flex gap-2">
        <!-- Filter Buttons -->
        <div class="btn-group" role="group">
            <a href="{{ route('dashboard') }}" 
               class="btn btn-outline-primary filter-btn {{ !request('status') ? 'active' : '' }}">
                All
            </a>
            <a href="{{ route('dashboard', ['status' => 'pending']) }}" 
               class="btn btn-outline-primary filter-btn {{ request('status') === 'pending' ? 'active' : '' }}">
                Pending
            </a>
            <a href="{{ route('dashboard', ['status' => 'completed']) }}" 
               class="btn btn-outline-primary filter-btn {{ request('status') === 'completed' ? 'active' : '' }}">
                Completed
            </a>
        </div>

        <!-- Add Task Button -->
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>New Task
        </a>
    </div>
</div>

<!-- Tasks List -->
@if($tasks->count() > 0)
    <div class="row g-3">
        @foreach($tasks as $task)
            <div class="col-12">
                <div class="card task-card {{ $task->status }}">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <!-- Task Info -->
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title mb-0">{{ $task->title }}</h5>
                                    <span class="status-badge status-{{ $task->status }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </div>
                                
                                @if($task->description)
                                    <p class="card-text text-muted mb-2">{{ $task->description }}</p>
                                @endif

                                <div class="d-flex flex-wrap gap-3 text-muted small">
                                    @if($task->due_date)
                                        <span>
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Due: {{ $task->due_date->format('M d, Y') }}
                                            @if($task->due_date->isPast() && $task->status === 'pending')
                                                <span class="text-danger fw-semibold">(Overdue)</span>
                                            @elseif($task->due_date->isToday())
                                                <span class="text-warning fw-semibold">(Today)</span>
                                            @endif
                                        </span>
                                    @endif
                                    <span>
                                        <i class="fas fa-clock me-1"></i>
                                        Created: {{ $task->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <!-- Toggle Status -->
                                <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn btn-sm {{ $task->status === 'completed' ? 'btn-warning' : 'btn-success' }}"
                                            title="{{ $task->status === 'completed' ? 'Mark as Pending' : 'Mark as Completed' }}">
                                        <i class="fas {{ $task->status === 'completed' ? 'fa-undo' : 'fa-check' }}"></i>
                                    </button>
                                </form>

                                <!-- Edit -->
                                <a href="{{ route('tasks.edit', $task) }}" 
                                   class="btn btn-sm btn-primary"
                                   title="Edit Task">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('tasks.destroy', $task) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            title="Delete Task">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <!-- Empty State -->
    <div class="card">
        <div class="card-body empty-state">
            <i class="fas fa-clipboard-check"></i>
            <h4>No tasks found</h4>
            <p class="text-muted">
                @if(request('status') === 'pending')
                    You don't have any pending tasks. Great job!
                @elseif(request('status') === 'completed')
                    You haven't completed any tasks yet.
                @else
                    Get started by creating your first task.
                @endif
            </p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Your First Task
            </a>
        </div>
    </div>
@endif
@endsection
