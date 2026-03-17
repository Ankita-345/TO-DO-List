

<?php $__env->startSection('title', 'Dashboard - To-Do App'); ?>

<?php $__env->startSection('content'); ?>
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-1 opacity-75">Total Tasks</h6>
                        <h3 class="card-title mb-0"><?php echo e($stats['total']); ?></h3>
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
                        <h3 class="card-title mb-0"><?php echo e($stats['pending']); ?></h3>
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
                        <h3 class="card-title mb-0"><?php echo e($stats['completed']); ?></h3>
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
            <a href="<?php echo e(route('dashboard')); ?>" 
               class="btn btn-outline-primary filter-btn <?php echo e(!request('status') ? 'active' : ''); ?>">
                All
            </a>
            <a href="<?php echo e(route('dashboard', ['status' => 'pending'])); ?>" 
               class="btn btn-outline-primary filter-btn <?php echo e(request('status') === 'pending' ? 'active' : ''); ?>">
                Pending
            </a>
            <a href="<?php echo e(route('dashboard', ['status' => 'completed'])); ?>" 
               class="btn btn-outline-primary filter-btn <?php echo e(request('status') === 'completed' ? 'active' : ''); ?>">
                Completed
            </a>
        </div>

        <!-- Add Task Button -->
        <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>New Task
        </a>
    </div>
</div>

<!-- Tasks List -->
<?php if($tasks->count() > 0): ?>
    <div class="row g-3">
        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12">
                <div class="card task-card <?php echo e($task->status); ?>">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <!-- Task Info -->
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <h5 class="card-title mb-0"><?php echo e($task->title); ?></h5>
                                    <span class="status-badge status-<?php echo e($task->status); ?>">
                                        <?php echo e(ucfirst($task->status)); ?>

                                    </span>
                                </div>
                                
                                <?php if($task->description): ?>
                                    <p class="card-text text-muted mb-2"><?php echo e($task->description); ?></p>
                                <?php endif; ?>

                                <div class="d-flex flex-wrap gap-3 text-muted small">
                                    <?php if($task->due_date): ?>
                                        <span>
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Due: <?php echo e($task->due_date->format('M d, Y')); ?>

                                            <?php if($task->due_date->isPast() && $task->status === 'pending'): ?>
                                                <span class="text-danger fw-semibold">(Overdue)</span>
                                            <?php elseif($task->due_date->isToday()): ?>
                                                <span class="text-warning fw-semibold">(Today)</span>
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                    <span>
                                        <i class="fas fa-clock me-1"></i>
                                        Created: <?php echo e($task->created_at->diffForHumans()); ?>

                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <!-- Toggle Status -->
                                <form action="<?php echo e(route('tasks.toggle', $task)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" 
                                            class="btn btn-sm <?php echo e($task->status === 'completed' ? 'btn-warning' : 'btn-success'); ?>"
                                            title="<?php echo e($task->status === 'completed' ? 'Mark as Pending' : 'Mark as Completed'); ?>">
                                        <i class="fas <?php echo e($task->status === 'completed' ? 'fa-undo' : 'fa-check'); ?>"></i>
                                    </button>
                                </form>

                                <!-- Edit -->
                                <a href="<?php echo e(route('tasks.edit', $task)); ?>" 
                                   class="btn btn-sm btn-primary"
                                   title="Edit Task">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="<?php echo e(route('tasks.destroy', $task)); ?>" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <!-- Empty State -->
    <div class="card">
        <div class="card-body empty-state">
            <i class="fas fa-clipboard-check"></i>
            <h4>No tasks found</h4>
            <p class="text-muted">
                <?php if(request('status') === 'pending'): ?>
                    You don't have any pending tasks. Great job!
                <?php elseif(request('status') === 'completed'): ?>
                    You haven't completed any tasks yet.
                <?php else: ?>
                    Get started by creating your first task.
                <?php endif; ?>
            </p>
            <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Your First Task
            </a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ankit\Desktop\TO-DO List\todo-app\resources\views/tasks/index.blade.php ENDPATH**/ ?>