

<?php $__env->startSection('title', 'My orders | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container">
        <div class="mb-8">
            <p class="eyebrow">Order history</p>
            <h1 class="section-heading mt-2">My orders</h1>
            <p class="section-copy">Review your recent orders and their current status.</p>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orders->isEmpty()): ?>
            <div class="surface flex flex-col items-center px-6 py-14 text-center">
                <span class="text-4xl text-[#245a38]" aria-hidden="true">▤</span>
                <h2 class="mt-4 text-xl font-bold text-slate-900">No orders yet</h2>
                <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">When you place an order, it will appear here.</p>
                <a href="<?php echo e(route('category.index')); ?>" class="btn-primary mt-6">Browse the menu</a>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <section class="surface overflow-hidden" aria-labelledby="order-<?php echo e($order->id); ?>">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e7ebe5] bg-[#fbfcfa] px-5 py-4 sm:px-6">
                            <div>
                                <h2 id="order-<?php echo e($order->id); ?>" class="font-bold text-slate-900">Order #<?php echo e($order->id); ?></h2>
                                <p class="mt-1 text-sm text-slate-500">Placed <?php echo e($order->created_at->format('M j, Y')); ?></p>
                            </div>
                            <span class="inline-flex rounded-full bg-[#edf4e9] px-3 py-1.5 text-xs font-bold capitalize text-[#245a38]">
                                <?php echo e(str_replace('_', ' ', $order->status)); ?>

                            </span>
                        </div>

                        <div class="divide-y divide-[#f0f2ee] px-5 sm:px-6">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex items-center gap-4 py-4">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product): ?>
                                        <a href="<?php echo e(route('product.show', $item->product)); ?>" class="shrink-0">
                                            <img
                                                src="<?php echo e($item->product->image ? asset('storage/' . $item->product->image) : asset('images/image1.jpg')); ?>"
                                                alt="<?php echo e($item->product->name); ?>"
                                                class="h-16 w-16 rounded-xl object-cover"
                                                loading="lazy"
                                            >
                                        </a>
                                    <?php else: ?>
                                        <div class="h-16 w-16 shrink-0 rounded-xl bg-[#f2f5f0]" aria-hidden="true"></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold text-slate-900"><?php echo e($item->product?->name ?? 'Item unavailable'); ?></p>
                                        <p class="mt-1 text-sm text-slate-500">Quantity: <?php echo e($item->quantity); ?></p>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product): ?>
                                        <form action="<?php echo e(route('cart.add', $item->product->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn-secondary min-h-9 px-3 py-1.5 text-xs">Add again</button>
                                        </form>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <div class="flex justify-between gap-4 border-t border-[#e7ebe5] px-5 py-4 text-sm sm:px-6">
                            <span class="font-medium text-slate-500">Order total</span>
                            <span class="font-bold text-slate-900"><?php echo e(number_format((float) $order->amount, 2)); ?> <?php echo e(strtoupper($order->currency)); ?></span>
                        </div>
                    </section>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/orders/index.blade.php ENDPATH**/ ?>