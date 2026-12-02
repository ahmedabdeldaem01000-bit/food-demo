<?php $__env->startSection('title', 'Our menu | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container category-page">
        <div class="catalog-heading">
            <p class="eyebrow">Made fresh, picked by you</p>
            <h1 class="section-title">A menu for every mood<em>.</em></h1>
            <p>Start with what sounds good. We will take care of the rest.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
            <div class="category-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('category.show', $category)); ?>" class="category-feature">
                        <div class="category-feature__image">
                            <img src="<?php echo e($category->image_url); ?>" alt="" loading="lazy" decoding="async" width="700" height="540">
                            <span aria-hidden="true">↗</span>
                        </div>
                        <div class="category-feature__meta">
                            <div><h2><?php echo e($category->name); ?></h2><p><?php echo e($category->products_count); ?> <?php echo e(\Illuminate\Support\Str::plural('dish', $category->products_count)); ?> to explore</p></div>
                            <span class="category-feature__arrow" aria-hidden="true">↗</span>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><h2>The menu is getting ready.</h2><p>Check back soon for fresh dishes.</p></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/category/category.blade.php ENDPATH**/ ?>