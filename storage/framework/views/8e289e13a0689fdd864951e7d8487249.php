<footer class="site-footer">
    <div class="page-container site-footer__top">
        <div class="footer-brand-block">
            <a href="<?php echo e(route('home.index')); ?>" class="brand brand--footer">
                <img src="<?php echo e(asset('images/foodify-mark.svg')); ?>" alt="" width="38" height="38">
                <span>foodify<span class="brand__dot">.</span></span>
            </a>
            <p>Good ingredients. Thoughtful cooking. Food worth slowing down for.</p>
        </div>
        <div class="footer-links">
            <div>
                <span class="footer-links__heading">Discover</span>
                <a href="<?php echo e(route('home.index')); ?>">Home</a>
                <a href="<?php echo e(route('category.index')); ?>">Our menu</a>
            </div>
            <div>
                <span class="footer-links__heading">Your account</span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('profile.showOrders')); ?>">Orders</a>
                    <a href="<?php echo e(route('favorite.showFavorite')); ?>">Saved dishes</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login.show')); ?>">Log in</a>
                    <a href="<?php echo e(route('register.show')); ?>">Create account</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="page-container site-footer__bottom">
        <span>© <?php echo e(date('Y')); ?> Foodify</span>
        <span>Made for the love of good food.</span>
    </div>
</footer>
<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

<?php echo $__env->yieldPushContent('script'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/layout/footer.blade.php ENDPATH**/ ?>