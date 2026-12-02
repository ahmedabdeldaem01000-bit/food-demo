<?php $__env->startSection('title', 'Create account | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal03b6c44728e100ba2673d02906458342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal03b6c44728e100ba2673d02906458342 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-layout','data' => ['eyebrow' => 'Join the table','title' => 'Your next favourite meal is closer.','description' => 'Create an account to save dishes, check out easily, and keep your orders in one place.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Join the table','title' => 'Your next favourite meal is closer.','description' => 'Create an account to save dishes, check out easily, and keep your orders in one place.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('register.submit')); ?>" method="POST" class="auth-form">
            <?php echo csrf_field(); ?>
            <div>
                <label for="name" class="field-label">Full name</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" autocomplete="name" required>
            </div>
            <div class="auth-form__two-col">
                <div>
                    <label for="phone" class="field-label">Phone number</label>
                    <input id="phone" type="tel" name="phone" value="<?php echo e(old('phone')); ?>" autocomplete="tel" required>
                </div>
                <div>
                    <label for="email" class="field-label">Email address</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required>
                </div>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                <small class="input-hint">Use at least 8 characters.</small>
            </div>
            <button type="submit" class="button button--primary auth-submit">Continue <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">Already have an account? <a href="<?php echo e(route('login.show')); ?>">Log in</a></p>
        </form>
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

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/auth/register.blade.php ENDPATH**/ ?>