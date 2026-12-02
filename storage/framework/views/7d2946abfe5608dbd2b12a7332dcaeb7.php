<?php $__env->startSection('title', 'Log in | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginal03b6c44728e100ba2673d02906458342 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal03b6c44728e100ba2673d02906458342 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-layout','data' => ['eyebrow' => 'Welcome back','title' => 'Good to see you again.','description' => 'Sign in to pick up where you left off and get back to the food you love.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Welcome back','title' => 'Good to see you again.','description' => 'Sign in to pick up where you left off and get back to the food you love.']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('login.submit')); ?>" method="POST" class="auth-form">
            <?php echo csrf_field(); ?>
            <div>
                <label for="email" class="field-label">Email address</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="you@example.com" autocomplete="email" required autofocus>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="auth-form__row">
                <label class="auth-check"><input type="checkbox" name="remember" value="1"><span>Remember me</span></label>
                <a href="<?php echo e(route('forget-password.show')); ?>">Forgot password?</a>
            </div>
            <button type="submit" class="button button--primary auth-submit">Log in <span aria-hidden="true">↗</span></button>
            <p class="auth-form__foot">New to Foodify? <a href="<?php echo e(route('register.show')); ?>">Create an account</a></p>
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

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/auth/login.blade.php ENDPATH**/ ?>