<?php $__env->startSection('title', $user ? 'Edit User' : 'Add User'); ?>
<?php $__env->startSection('page-title', 'User Management'); ?>

<?php $__env->startSection('sidebar'); ?>
    <a href="<?php echo e(route('admin.dashboard')); ?>"
       class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    <a href="<?php echo e(route('admin.users.index')); ?>"
       class="<?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
        <i class="bi bi-people me-2"></i>Manage Users
    </a>
    <a href="<?php echo e(route('admin.classes.index')); ?>"
       class="<?php echo e(request()->routeIs('admin.classes*') ? 'active' : ''); ?>">
        <i class="bi bi-building me-2"></i>Classes
    </a>
    <a href="<?php echo e(route('admin.students.index')); ?>"
       class="<?php echo e(request()->routeIs('admin.students*') ? 'active' : ''); ?>">
        <i class="bi bi-mortarboard me-2"></i>Students
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card mx-auto" style="max-width:480px; padding:2rem;">
    <h4 class="text-center mb-4">User Information</h4>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="<?php echo e($user ? route('admin.users.update', ['role' => $role, 'id' => $user->getKey()]) : route('admin.users.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($user): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?php echo e(old('name', $user->teacher_name ?? $user->parent_name ?? '')); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?php echo e(old('email', $user->email ?? '')); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password <?php echo e($user ? '(leave blank to keep unchanged)' : ''); ?></label>
            <input type="password" name="password" class="form-control" <?php echo e($user ? '' : 'required'); ?>>
        </div>

        <?php if(!$user): ?>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="">Select Role</option>
                    <option value="Teacher">Teacher</option>
                    <option value="Parent">Parent</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Phone No.</label>
            <input type="text" name="phone_number" class="form-control"
                   value="<?php echo e(old('phone_number', $user->phone_number ?? '')); ?>">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project DCS\eduTrack\resources\views/admin/users/form.blade.php ENDPATH**/ ?>