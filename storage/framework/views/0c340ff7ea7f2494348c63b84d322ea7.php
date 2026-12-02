<?php ($isFavorite = (bool) ($product->is_favorite ?? request()->routeIs('favorite.showFavorite'))); ?>
<article class="food-card">
    <a href="<?php echo e(route('product.show', $product)); ?>" class="food-card__media" tabindex="0">
        <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" loading="lazy" decoding="async" width="640" height="480">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($badge): ?>
            <span class="food-card__badge"><?php echo e($badge); ?></span>
        <?php elseif($product->category): ?>
            <span class="food-card__badge food-card__badge--soft"><?php echo e($product->category->name); ?></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span class="food-card__view" aria-hidden="true">View dish <span>↗</span></span>
    </a>
    <div class="food-card__body">
        <div class="food-card__title-row">
            <a href="<?php echo e(route('product.show', $product)); ?>" class="food-card__title"><?php echo e($product->name); ?></a>
            <span class="food-card__price"><?php echo e(number_format((float) $product->price, 2)); ?> <small>EGP</small></span>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->description): ?>
            <p class="food-card__description"><?php echo e($product->description); ?></p>
        <?php else: ?>
            <p class="food-card__description">Prepared fresh and served just the way you like it.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="food-card__actions">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('favorites.toggle', $product->id)); ?>" method="POST" data-async-form="favorite">
                    <?php echo csrf_field(); ?>
                    <button
                        type="submit"
                        class="favorite-button <?php echo e($isFavorite ? 'is-active' : ''); ?>"
                        data-favorite-button
                        data-favorite-state="<?php echo e($isFavorite ? 'active' : 'inactive'); ?>"
                        aria-label="<?php echo e($isFavorite ? 'Remove from saved dishes' : 'Save this dish'); ?>"
                        aria-pressed="<?php echo e($isFavorite ? 'true' : 'false'); ?>"
                    ><?php echo e($isFavorite ? '♥' : '♡'); ?></button>
                </form>
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" data-async-form="cart" class="food-card__add-form">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="button button--add text-">Add to bag <span aria-hidden="true">+</span></button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login.show')); ?>" class="favorite-button" aria-label="Log in to save this dish">♡</a>
                <a href="<?php echo e(route('login.show')); ?>" class="button button--add">Log in to order <span aria-hidden="true">↗</span></a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</article>
<?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/components/product-card.blade.php ENDPATH**/ ?>