<?php $__env->startSection('title', 'Saved dishes | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <p class="eyebrow">Keep the good ones close</p>
            <h1 class="section-title">Your saved dishes<em>.</em></h1>
            <p>All the things you want to come back to.</p>
        </div>
        <?php echo $__env->make('web.favorite.partials.results', ['favorites' => $favorites], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/favorite/index.blade.php ENDPATH**/ ?>