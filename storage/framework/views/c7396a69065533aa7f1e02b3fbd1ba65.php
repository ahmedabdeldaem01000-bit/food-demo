<?php $__env->startSection('title', $category->name . ' | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container catalog-page">
        <div class="catalog-heading">
            <a href="<?php echo e(route('category.index')); ?>" class="back-link">← All categories</a>
            <p class="eyebrow">A good place to start</p>
            <h1 class="section-title"><?php echo e($category->name); ?><em>.</em></h1>
            <p>Find something made for your kind of day.</p>
        </div>
        <?php echo $__env->make('web.shop.partials.product-results', ['products' => $products], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/shop/index.blade.php ENDPATH**/ ?>