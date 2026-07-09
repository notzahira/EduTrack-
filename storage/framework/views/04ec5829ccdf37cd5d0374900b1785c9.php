<?php $__env->startSection('title', "My Child's Progress"); ?>
<?php $__env->startSection('page-title', "My Child's Progress"); ?>

<?php $__env->startSection('sidebar'); ?>
    <a href="<?php echo e(route('parent.dashboard')); ?>"
       class="<?php echo e(request()->routeIs('parent.dashboard') ? 'active' : ''); ?>">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>
    <a href="<?php echo e(route('parent.progress.index')); ?>"
       class="<?php echo e(request()->routeIs('parent.progress*') ? 'active' : ''); ?>">
        <i class="bi bi-graph-up-arrow me-2"></i>Progress
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0"><?php echo e($student->student_name); ?></h5>
                    <small class="text-muted">
                        Class: <?php echo e($student->schoolClass->class_name ?? '-'); ?> &nbsp;|&nbsp;
                        Disability: <?php echo e($student->disability_type); ?>

                    </small>
                </div>
            </div>

            <?php $__empty_2 = true; $__currentLoopData = $student->ieps->sortByDesc('start_date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $iep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <h6 class="mb-0">IEP Goals</h6>
                        <span class="badge <?php echo e($iep->status === 'Active' ? 'bg-success' : 'bg-secondary'); ?>">
                            <?php echo e($iep->status); ?>

                        </span>
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Academic Goal</small>
                            <?php echo e($iep->academic_goal ?? '-'); ?>

                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Behavioural Goal</small>
                            <?php echo e($iep->behavioural_goal ?? '-'); ?>

                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Communication Goal</small>
                            <?php echo e($iep->communication_goal ?? '-'); ?>

                        </div>
                    </div>

                    <small class="text-muted">
                        Start: <?php echo e($iep->start_date); ?> &nbsp;|&nbsp; Review: <?php echo e($iep->review_date); ?>

                    </small>

                    <hr>
                    <h6>Progress Records</h6>

                    <?php $__empty_3 = true; $__currentLoopData = $iep->progressTrackings->sortByDesc('progress_date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_3 = false; ?>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <span class="badge
                                    <?php echo e($p->achievement_level === 'Achieved' ? 'bg-success' :
                                       ($p->achievement_level === 'In Progress' ? 'bg-warning text-dark' :
                                       ($p->achievement_level === 'Not Achieved' ? 'bg-danger' : 'bg-secondary'))); ?>">
                                    <?php echo e($p->achievement_level); ?>

                                </span>
                                &nbsp; <?php echo e($p->remarks); ?>

                            </div>
                            <small class="text-muted"><?php echo e($p->progress_date); ?></small>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_3): ?>
                        <p class="text-muted mb-0">No progress entries yet.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                <p class="text-muted">No IEP records yet for this child.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">No children linked to your account. Please contact the school admin.</div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Final Project DCS\eduTrack\resources\views/parent/progress_index.blade.php ENDPATH**/ ?>