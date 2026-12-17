
<?php $__env->startSection('content'); ?>
    <div class="col-12 col-md-10">
        <div class="card">
            <div class="card-body text-center">
                <h2 class="mb-4">
                    Authentication
                </h2>
                <?php if(auth()->check()): ?>
                <h1 class="fw-light">
                    <?php echo e(auth()->user()->name); ?>

                </h1>
                <?php endif; ?>
                <p class="fw-bold lh-lg">
                    Greetings and greetings, this is my first project in the Laravel framework on the topic of
                    authentication. It includes sections for login, registration, forgotten password, and password recovery
                    by sending an email.
                    And it has been implemented using a MySQL database.
                </p>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\all of projects\php\LARAVEL\Authentication\resources\views/home.blade.php ENDPATH**/ ?>