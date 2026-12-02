

<?php $__env->startSection('title', 'Menu categories | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container">
        <div class="mb-8">
            <p class="eyebrow">Explore the menu</p>
            <h1 class="section-heading mt-2">Menu categories</h1>
            <p class="section-copy">Choose a category to see the dishes available.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($categories->isNotEmpty()): ?>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('category.show', $category->id)); ?>" class="group overflow-hidden rounded-2xl border border-[#e7ebe5] bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <img
                            src="<?php echo e($category->image ? asset('storage/' . $category->image) : asset('images/image1.jpg')); ?>"
                            alt=""
                            class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                            loading="lazy"
                        >
                        <div class="flex items-center justify-between gap-2 px-4 py-3">
                            <span class="font-semibold text-slate-800 group-hover:text-[#245a38]"><?php echo e($category->name); ?></span>
                            <span class="text-[#245a38]" aria-hidden="true">→</span>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="surface px-6 py-12 text-center">
                <h2 class="font-semibold text-slate-800">No categories are available yet.</h2>
                <p class="mt-2 text-sm text-slate-500">Please check back soon.</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/category/category.blade.php ENDPATH**/ ?>