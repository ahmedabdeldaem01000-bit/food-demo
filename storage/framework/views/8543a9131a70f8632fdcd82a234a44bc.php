<footer class="border-t border-[#e7ebe5] bg-white">
    <div class="page-container grid gap-8 py-8 sm:grid-cols-2 sm:items-center">
        <div>
            <a href="<?php echo e(route('home.index')); ?>" class="text-lg font-extrabold tracking-tight text-[#245a38]">Foodify</a>
            <p class="mt-2 max-w-md text-sm leading-6 text-slate-500">Browse the menu, save your favorites, and keep track of your orders.</p>
        </div>
        <nav aria-label="Footer navigation" class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium text-slate-600 sm:justify-end">
            <a href="<?php echo e(route('home.index')); ?>" class="hover:text-[#245a38]">Home</a>
            <a href="<?php echo e(route('category.index')); ?>" class="hover:text-[#245a38]">Menu</a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('profile.showOrders')); ?>" class="hover:text-[#245a38]">My orders</a>
                <a href="<?php echo e(route('profile.profilePage')); ?>" class="hover:text-[#245a38]">Account</a>
            <?php else: ?>
                <a href="<?php echo e(route('login.show')); ?>" class="hover:text-[#245a38]">Log in</a>
                <a href="<?php echo e(route('register.show')); ?>" class="hover:text-[#245a38]">Create account</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>
    </div>
    <div class="border-t border-[#f0f2ee] py-4 text-center text-xs text-slate-500">
        © <?php echo e(date('Y')); ?> Foodify
    </div>
</footer>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

<?php echo $__env->yieldPushContent('script'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/layout/footer.blade.php ENDPATH**/ ?>