

<?php $__env->startSection('title', 'Notifications | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container max-w-4xl">

        
        <div class="mb-8">
            <p class="eyebrow">Updates</p>
            <h1 class="section-heading mt-2">Notifications</h1>
            <p class="section-copy">
                The latest updates available for your account.
            </p>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div
                role="status"
                class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
            >
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->isEmpty()): ?>
            <div class="surface px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        class="h-7 w-7"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1"
                        />
                    </svg>
                </div>

                <h2 class="font-semibold text-slate-900">
                    You’re all caught up
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    New notifications will appear here.
                </p>
            </div>

        <?php else: ?>

            
            <div class="mb-5 flex flex-wrap items-center justify-end gap-3">

                
                <form
                    action="<?php echo e(route('notifications.read-all')); ?>"
                    method="POST"
                >
                    <?php echo csrf_field(); ?>

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#245a38] px-4 py-3 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-[#19452b] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#245a38] focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m5 12 4 4L19 6"
                            />
                        </svg>

                        Mark all as read
                    </button>
                </form>

                
                <form
                    action="<?php echo e(route('notifications.delete-all')); ?>"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete all your notifications? This action cannot be undone.');"
                >
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-semibold text-red-600 shadow-sm transition duration-200 hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                            />
                        </svg>

                        Delete all
                    </button>
                </form>

            </div>

            
            <div class="space-y-3">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>

                    <?php
                        $isRead = in_array(
                            (string) $notification->getKey(),
                            $readIds,
                            true
                        );
                    ?>

                    <article
                        class="surface flex gap-4 rounded-2xl p-4 transition duration-200 hover:shadow-sm sm:p-5"
                    >
                        
                        <img
                            src="<?php echo e($notification->image
                                ? asset('storage/' . $notification->image)
                                : asset('images/image1.jpg')); ?>"
                            alt=""
                            class="h-14 w-14 shrink-0 rounded-xl object-cover"
                            loading="lazy"
                        >

                        
                        <div class="min-w-0 flex-1">

                            
                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="font-semibold text-slate-900">
                                        <?php echo e($notification->title ?? 'Notification'); ?>

                                    </span>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isRead): ?>
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500">
                                            Read
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-[#245a38]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#245a38]"></span>
                                            New
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </div>

                                <time
                                    datetime="<?php echo e($notification->created_at->toIso8601String()); ?>"
                                    class="shrink-0 text-xs text-slate-500"
                                >
                                    <?php echo e($notification->created_at->format('M j, Y · g:i A')); ?>

                                </time>

                            </div>

                            
                            <p class="mt-2 text-sm leading-6 text-slate-800">
                                <?php echo e($notification->body ?? 'New notification'); ?>

                            </p>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->description): ?>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    <?php echo e($notification->description); ?>

                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->product_id): ?>
                                <a
                                    href="<?php echo e(route('product.show', $notification->product_id)); ?>"
                                    class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-[#245a38] hover:underline"
                                >
                                    View item

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        class="h-4 w-4"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M7 17 17 7M7 7h10v10"
                                        />
                                    </svg>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notification->discount_id): ?>
                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">

                                    <a
                                        href="<?php echo e(route('profile.profilePage')); ?>#my-coupons"
                                        class="text-sm font-semibold text-[#245a38] hover:underline"
                                    >
                                        View my coupons
                                    </a>

                                    <a
                                        href="<?php echo e(route('get-cart.index')); ?>"
                                        class="text-sm font-semibold text-[#245a38] hover:underline"
                                    >
                                        Go to cart
                                    </a>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            
                            <div class="mt-4 flex flex-wrap items-center gap-2">

                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($isRead)): ?>
                                    <form
                                        action="<?php echo e(route('notifications.read', $notification->getKey())); ?>"
                                        method="POST"
                                    >
                                        <?php echo csrf_field(); ?>

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-2 rounded-lg border border-[#245a38]/20 bg-[#245a38]/5 px-3.5 py-2 text-xs font-semibold text-[#245a38] transition duration-200 hover:border-[#245a38] hover:bg-[#245a38] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#245a38] focus:ring-offset-2"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                class="h-4 w-4"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="m5 12 4 4L19 6"
                                                />
                                            </svg>

                                            Mark as read
                                        </button>
                                    </form>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                
                                <form
                                    action="<?php echo e(route('notifications.delete', $notification->getKey())); ?>"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this notification?');"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-xs font-semibold text-red-600 transition duration-200 hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            class="h-4 w-4"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                                            />
                                        </svg>

                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    </article>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>

            
            <div class="mt-6">
                <?php echo e($notifications->links()); ?>

            </div>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/profile/notification.blade.php ENDPATH**/ ?>