<?php $__env->startSection('title', 'Verify your account | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal03b6c44728e100ba2673d02906458342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal03b6c44728e100ba2673d02906458342 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-layout','data' => ['eyebrow' => 'One quick check','title' => 'Let\'s make it official.','description' => 'Enter the four-digit code we sent to your email address to finish creating your account.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'One quick check','title' => 'Let\'s make it official.','description' => 'Enter the four-digit code we sent to your email address to finish creating your account.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div class="otp-destination">Code sent to <strong><?php echo e($email); ?></strong></div>
        <form method="POST" action="<?php echo e(route('otp.verify')); ?>" class="auth-form">
            <?php echo csrf_field(); ?>
            <fieldset class="otp-fieldset">
                <legend class="field-label">Your verification code</legend>
                <div class="otp-inputs" data-otp-input>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 4; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <input type="text" name="code[]" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="<?php echo e($i === 0 ? 'one-time-code' : 'off'); ?>" aria-label="Digit <?php echo e($i + 1); ?>" data-otp-digit required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </fieldset>
            <button type="submit" class="button button--primary auth-submit">Verify email <span aria-hidden="true">↗</span></button>
        </form>
        <div class="otp-resend" data-resend-timer>
            <form action="<?php echo e(route('otp.resend')); ?>" method="POST"><?php echo csrf_field(); ?><button type="submit">Send a new code</button></form>
            <span data-resend-countdown></span>
        </div>
        <p class="auth-form__foot"><a href="<?php echo e(route('register.show')); ?>">Back to registration</a></p>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal03b6c44728e100ba2673d02906458342)): ?>
<?php $attributes = $__attributesOriginal03b6c44728e100ba2673d02906458342; ?>
<?php unset($__attributesOriginal03b6c44728e100ba2673d02906458342); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal03b6c44728e100ba2673d02906458342)): ?>
<?php $component = $__componentOriginal03b6c44728e100ba2673d02906458342; ?>
<?php unset($__componentOriginal03b6c44728e100ba2673d02906458342); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/auth/otp.blade.php ENDPATH**/ ?>