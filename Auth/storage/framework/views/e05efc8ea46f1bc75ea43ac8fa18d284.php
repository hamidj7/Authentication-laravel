<?php echo $__env->make('layout.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="container mt-5">
<div class="row justify-content-center">

<?php echo $__env->yieldContent('content'); ?>

</div>
</div>
<?php echo $__env->make('layout.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH C:\xampp\htdocs\all of projects\php\LARAVEL\Authentication\resources\views/layout/master.blade.php ENDPATH**/ ?>