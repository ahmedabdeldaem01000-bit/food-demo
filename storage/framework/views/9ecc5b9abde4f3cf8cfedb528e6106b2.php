

<?php $__env->startSection('title', 'Account | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container max-w-4xl">
        <div class="mb-8">
            <p class="eyebrow">Your account</p>
            <h1 class="section-heading mt-2">Welcome, <?php echo e(auth()->user()->name); ?></h1>
            <p class="section-copy">Manage your details and keep up with your orders.</p>
        </div>

        <div class="surface flex flex-col items-start gap-5 p-5 sm:flex-row sm:items-center sm:p-7">
            <img
                src="<?php echo e(auth()->user()->photo ? asset(auth()->user()->photo) : asset('images/default.png')); ?>"
                alt=""
                class="h-20 w-20 rounded-2xl object-cover ring-1 ring-[#e7ebe5]"
            >
            <div class="min-w-0 flex-1">
                <h2 class="text-lg font-bold text-slate-900"><?php echo e(auth()->user()->name); ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?php echo e(auth()->user()->email); ?></p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->phone): ?>
                    <p class="mt-1 text-sm text-slate-500"><?php echo e(auth()->user()->phone); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <a href="<?php echo e(route('profile.personalEditShow')); ?>" class="btn-secondary w-full sm:w-auto">Edit profile</a>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <a href="<?php echo e(route('profile.showOrders')); ?>" class="surface group flex items-center gap-4 p-5 transition hover:border-[#cbdcc9]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#edf4e9] font-bold text-[#245a38]" aria-hidden="true">01</span>
                <span class="flex-1">
                    <span class="block font-bold text-slate-900 group-hover:text-[#245a38]">My orders</span>
                    <span class="mt-1 block text-sm text-slate-500">See your order history and status</span>
                </span>
                <span class="text-slate-400" aria-hidden="true">→</span>
            </a>
            <a href="<?php echo e(route('get-cart.index')); ?>" class="surface group flex items-center gap-4 p-5 transition hover:border-[#cbdcc9]">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#edf4e9] font-bold text-[#245a38]" aria-hidden="true"><?php echo e($cartCount); ?></span>
                <span class="flex-1">
                    <span class="block font-bold text-slate-900 group-hover:text-[#245a38]">Your cart</span>
                    <span class="mt-1 block text-sm text-slate-500">Continue with the items you selected</span>
                </span>
                <span class="text-slate-400" aria-hidden="true">→</span>
            </a>
        </div>

        <section id="my-coupons" class="mt-10 scroll-mt-24" aria-labelledby="my-coupons-heading">
            <div class="mb-5">
                <p class="eyebrow">Offers for you</p>
                <h2 id="my-coupons-heading" class="section-heading mt-2">My Coupons</h2>
                <p class="section-copy mt-2">Use an available code in your cart before checkout.</p>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupons->isEmpty()): ?>
                <div class="surface px-6 py-10 text-center">
                    <h3 class="font-semibold text-slate-900">No coupons available right now</h3>
                    <p class="mt-2 text-sm text-slate-500">Check back later for new offers.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-4 sm:grid-cols-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $coupon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="surface flex h-full flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900"><?php echo e($coupon->name); ?></h3>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupon->description): ?>
                                        <p class="mt-1 text-sm leading-6 text-slate-600"><?php echo e($coupon->description); ?></p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Available</span>
                            </div>

                            <p class="mt-4 text-xl font-extrabold text-[#245a38]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupon->type === 'percentage'): ?>
                                    <?php echo e(rtrim(rtrim(number_format((float) $coupon->value, 2), '0'), '.')); ?>% off
                                <?php else: ?>
                                    <?php echo e(number_format((float) $coupon->value, 2)); ?> EGP off
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>

                            <dl class="mt-4 space-y-2 border-t border-[#e7ebe5] pt-4 text-sm">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float) $coupon->minimum_order_amount > 0): ?>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate-500">Minimum order</dt>
                                        <dd class="font-medium text-slate-800"><?php echo e(number_format((float) $coupon->minimum_order_amount, 2)); ?> EGP</dd>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupon->ends_at): ?>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate-500">Valid until</dt>
                                        <dd class="font-medium text-slate-800"><?php echo e($coupon->ends_at->format('M j, Y')); ?></dd>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coupon->usage_limit !== null): ?>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-slate-500">Uses remaining</dt>
                                        <dd class="font-medium text-slate-800"><?php echo e(max(0, $coupon->usage_limit - $coupon->usage_count - (int) $coupon->pending_uses_count)); ?></dd>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </dl>

                            <div class="mt-auto pt-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <code class="rounded-lg border border-dashed border-[#cbdcc9] bg-[#f6f7f4] px-3 py-2 font-mono text-sm font-bold tracking-wide text-slate-900"><?php echo e($coupon->code); ?></code>
                                    <button
                                        type="button"
                                        class="btn-secondary min-h-10 px-3 py-2"
                                        data-copy-code="<?php echo e($coupon->code); ?>"
                                        aria-label="Copy coupon code <?php echo e($coupon->code); ?>"
                                    >Copy code</button>
                                </div>
                                <p class="mt-2 min-h-5 text-sm text-emerald-800" data-copy-status aria-live="polite"></p>
                                <a
                                    href="<?php echo e(route('get-cart.index', ['discount_code' => $coupon->code])); ?>"
                                    class="btn-primary mt-2 w-full"
                                >Use coupon</a>
                                <p class="mt-2 text-xs leading-5 text-slate-500">The code is rechecked against your cart total at checkout.</p>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-6">
            <?php echo csrf_field(); ?>
            <button type="submit" class="text-sm font-semibold text-[#a33f34] hover:underline">Log out of your account</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        document.querySelectorAll('[data-copy-code]').forEach((button) => {
            button.addEventListener('click', async () => {
                const status = button.closest('article')?.querySelector('[data-copy-status]');

                try {
                    await navigator.clipboard.writeText(button.dataset.copyCode);
                    if (status) status.textContent = 'Coupon code copied.';
                } catch {
                    if (status) status.textContent = 'Copy failed. Select the code and copy it manually.';
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/profile/index.blade.php ENDPATH**/ ?>