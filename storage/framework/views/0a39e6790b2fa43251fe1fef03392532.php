

<?php $__env->startSection('title', 'Verify your account | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container flex justify-center">
        <section class="surface w-full max-w-md p-5 sm:p-8" aria-labelledby="otp-heading">
            <p class="eyebrow">Account verification</p>
            <h1 id="otp-heading" class="section-heading mt-2">Enter your verification code</h1>
            <p class="section-copy">Enter the 4-digit code sent to your registered phone number.</p>
            <form method="POST" action="<?php echo e(route('otp.verify')); ?>" class="mt-6">
                <?php echo csrf_field(); ?>
                <fieldset>
                    <legend class="field-label">One-time code</legend>
                    <div class="flex justify-between gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 4; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <input
                                type="text"
                                name="code[]"
                                maxlength="1"
                                inputmode="numeric"
                                pattern="[0-9]"
                                autocomplete="<?php echo e($i === 0 ? 'one-time-code' : 'off'); ?>"
                                aria-label="Digit <?php echo e($i + 1); ?>"
                                required
                                class="h-14 w-14 text-center text-xl font-bold sm:h-16 sm:w-16"
                            >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </fieldset>
                <button type="submit" class="btn-primary mt-6 w-full">Verify code</button>
            </form>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/auth/otp.blade.php ENDPATH**/ ?>