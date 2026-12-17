
<?php $__env->startSection('content'); ?>
<?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    
    <div class="col-12 col-md-10">
        <div class="card mb-3">
            <div class="card-body">
                <div class="card-title fs-5 fw-bolder"> <?php echo e($post->title); ?> </div>
                <div class="card-text"> <?php echo e($post->description); ?> </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\all of projects\php\LARAVEL\Authentication\resources\views/posts/index.blade.php ENDPATH**/ ?>