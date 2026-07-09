<?php $__env->startSection('title', 'Parent Profile'); ?>
<?php $__env->startSection('page-title', 'Parent Profile'); ?>

<?php $__env->startSection('sidebar'); ?>
    <a href="<?php echo e(route('teacher.dashboard')); ?>"
       class="<?php echo e(request()->routeIs('teacher.dashboard') ? 'active' : ''); ?>">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>

    <a href="<?php echo e(route('teacher.students.index')); ?>"
       class="<?php echo e(request()->routeIs('teacher.students*') ? 'active' : ''); ?>">
        <i class="bi bi-mortarboard me-2"></i>Students
    </a>

    <a href="<?php echo e(route('teacher.progress.index')); ?>"
       class="<?php echo e(request()->routeIs('teacher.progress*') ? 'active' : ''); ?>">
        <i class="bi bi-graph-up-arrow me-2"></i>Progress
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">

    <div class="col-md-4">
        <div class="card p-4 text-center">

            <?php
                $pic = $parent->profile_picture
                    ? asset('storage/' . $parent->profile_picture)
                    : null;
            ?>

            <?php if($pic): ?>
                <img src="<?php echo e($pic); ?>"
                     class="rounded-circle mx-auto mb-3"
                     style="width:110px;height:110px;object-fit:cover;">
            <?php else: ?>
                <div class="mx-auto mb-3 rounded-circle bg-secondary d-flex align-items-center justify-content-center"
                     style="width:110px;height:110px;font-size:2.5rem;">
                    👤
                </div>
            <?php endif; ?>

            <h5><?php echo e($parent->parent_name); ?></h5>

            <span class="badge bg-primary">Parent</span>

            <div class="mt-3">
                <a href="<?php echo e(route('teacher.students.index')); ?>"
                   class="btn btn-secondary btn-sm">
                    ← Back
                </a>
            </div>

        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">

            <h5 class="mb-3">Account Information</h5>

            <table class="table table-borderless table-sm">

                <tr>
                    <th style="width:180px;">Parent ID</th>
                    <td>P<?php echo e(str_pad($parent->parent_id, 3, '0', STR_PAD_LEFT)); ?></td>
                </tr>

                <tr>
                    <th>Full Name</th>
                    <td><?php echo e($parent->parent_name); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo e($parent->email); ?></td>
                </tr>

                <tr>
                    <th>Phone Number</th>
                    <td><?php echo e($parent->phone_number ?? '-'); ?></td>
                </tr>

                <tr>
                    <th>Relationship</th>
                    <td><?php echo e($parent->relationship ?? '-'); ?></td>
                </tr>

                <tr>
                    <th>Address</th>
                    <td><?php echo e($parent->address ?? '-'); ?></td>
                </tr>

                <tr>
                    <th>Emergency Contact</th>
                    <td>
                        <?php echo e($parent->emergency_contact_name ?? '-'); ?>


                        <?php if($parent->emergency_contact_phone): ?>
                            <br>
                            <small><?php echo e($parent->emergency_contact_phone); ?></small>
                        <?php endif; ?>
                    </td>
                </tr>

                <?php if($parent->children->count()): ?>
                <tr>
                    <th>Children</th>
                    <td>
                        <?php $__currentLoopData = $parent->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('teacher.students.show', $child)); ?>">
                                <?php echo e($child->student_name); ?>

                            </a>
                            (<?php echo e($child->schoolClass->class_name ?? '-'); ?>)
                            <?php if(!$loop->last): ?>
                                <br>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                </tr>
                <?php endif; ?>

            </table>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project DCS\eduTrack\resources\views/teacher/parent_profile.blade.php ENDPATH**/ ?>