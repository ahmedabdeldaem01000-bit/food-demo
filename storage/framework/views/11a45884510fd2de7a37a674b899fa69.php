<?php $__env->startSection('title', 'Your cart | Foodify'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-container cart-page">
        <header class="cart-intro">
            <div class="cart-intro__copy">
                <p class="eyebrow">One step closer to delicious</p>
                <h1>Your bag, <em>your favourites.</em></h1>
                <p>Everything you picked, gathered in one happy place. Double-check your dishes and make them yours.</p>
            </div>
            <div class="cart-intro__art" aria-hidden="true">
                <span class="cart-intro__spark cart-intro__spark--one">✳</span>
                <span class="cart-intro__plate"><span>F.</span></span>
                <span class="cart-intro__spark cart-intro__spark--two">✦</span>
                <small>GOOD THINGS<br>ARE ON THE WAY</small>
            </div>
        </header>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cart->isEmpty()): ?>
            <section class="cart-empty" aria-labelledby="cart-empty-heading">
                <div class="cart-empty__art" aria-hidden="true">
                    <span class="cart-empty__plate">♡</span>
                    <span class="cart-empty__spark cart-empty__spark--one">✳</span>
                    <span class="cart-empty__spark cart-empty__spark--two">✦</span>
                </div>
                <div class="cart-empty__copy">
                    <p class="eyebrow">A little space for something delicious</p>
                    <h2 id="cart-empty-heading">Your bag is waiting<br><em>for the good stuff.</em></h2>
                    <p>There are plenty of favourites to discover. Find a dish that makes your day and it will show up here.</p>
                    <a href="<?php echo e(route('category.index')); ?>" class="button button--primary">Explore the menu <span aria-hidden="true">↗</span></a>
                </div>
            </section>
        <?php else: ?>
            <div class="cart-layout">
                <section class="cart-items-panel" aria-labelledby="cart-items-heading">
                    <div class="cart-items-panel__heading">
                        <div>
                            <p class="eyebrow">Your delicious shortlist</p>
                            <h2 id="cart-items-heading">In your bag <span><?php echo e($cart->sum('quantity')); ?> items</span></h2>
                        </div>
                        <a href="<?php echo e(route('category.index')); ?>" class="cart-continue-link">+ Add something else</a>
                    </div>

                    <div class="cart-items-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <article class="cart-line" data-cart-item="<?php echo e($item->product->id); ?>">
                                <a href="<?php echo e(route('product.show', $item->product)); ?>" class="cart-line__image">
                                    <img src="<?php echo e($item->product->image_url); ?>" alt="<?php echo e($item->product->name); ?>" loading="lazy" decoding="async">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->product->category): ?>
                                        <span><?php echo e($item->product->category->name); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </a>

                                <div class="cart-line__details">
                                    <div class="cart-line__title-row">
                                        <div>
                                            <p class="cart-line__eyebrow">Freshly picked for you</p>
                                            <a href="<?php echo e(route('product.show', $item->product)); ?>" class="cart-line__title"><?php echo e($item->product->name); ?></a>
                                        </div>
                                        <form action="<?php echo e(route('cart.remove', $item->product->id)); ?>" method="POST" data-async-form="cart-remove" data-confirm="Remove this item from your cart?">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="cart-remove-button" aria-label="Remove <?php echo e($item->product->name); ?> from cart" title="Remove item">×</button>
                                        </form>
                                    </div>
                                    <p class="cart-line__unit-price"><?php echo e(number_format((float) $item->product->price, 2)); ?> EGP <span>per item</span></p>
                                    <div class="cart-line__bottom">
                                        <div class="cart-quantity" aria-label="Quantity controls">
                                            <form action="<?php echo e(route('cart.decrease', $item->product->id)); ?>" method="POST" data-async-form="cart-adjust">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" aria-label="Decrease <?php echo e($item->product->name); ?> quantity" class="cart-quantity__button">−</button>
                                            </form>
                                            <span class="cart-quantity__value" aria-label="Quantity" data-cart-quantity><?php echo e($item->quantity); ?></span>
                                            <form action="<?php echo e(route('cart.increase', $item->product->id)); ?>" method="POST" data-async-form="cart-adjust">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" aria-label="Increase <?php echo e($item->product->name); ?> quantity" class="cart-quantity__button">+</button>
                                            </form>
                                        </div>
                                        <strong class="cart-line__total" data-item-total><?php echo e(number_format((float) ($item->product->price * $item->quantity), 2)); ?> EGP</strong>
                                    </div>
                                </div>
                            </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <div class="cart-items-panel__footer">
                        <span class="cart-footer-mark" aria-hidden="true">✳</span>
                        <p>Good choice. Your food is prepared fresh when your order is confirmed.</p>
                    </div>
                </section>

                <aside class="cart-summary" aria-labelledby="order-summary">
                    <div class="cart-summary__top">
                        <p class="eyebrow">Almost time to eat</p>
                        <h2 id="order-summary">Order summary</h2>
                        <span class="cart-summary__count"><?php echo e($cart->sum('quantity')); ?> items in your bag</span>
                    </div>

                    <div class="cart-summary__rows">
                        <div><span>Subtotal</span><strong data-cart-subtotal><?php echo e(number_format((float) $total, 2)); ?> EGP</strong></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($discount): ?>
                            <div class="cart-summary__discount"><span>Discount (<?php echo e($discount->code); ?>)</span><strong data-cart-discount>−<?php echo e(number_format((float) $discountAmount, 2)); ?> EGP</strong></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div><span>Delivery</span><strong><?php echo e(number_format((float) $deliveryFee, 2)); ?> EGP</strong></div>
                    </div>

                    <div class="cart-summary__total">
                        <span>Total to pay</span>
                        <strong data-cart-total><?php echo e(number_format((float) $orderTotal, 2)); ?> <small>EGP</small></strong>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($discount): ?>
                        <form action="<?php echo e(route('discount.remove')); ?>" method="POST" class="cart-discount-remove">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <span>Discount code <b><?php echo e($discount->code); ?></b> applied</span>
                            <button type="submit">Remove</button>
                        </form>
                    <?php else: ?>
                        <form action="<?php echo e(route('discount.apply')); ?>" method="POST" class="cart-discount-form">
                            <?php echo csrf_field(); ?>
                            <label for="discount_code">Have a little treat for later?</label>
                            <div class="cart-discount-form__field">
                                <input id="discount_code" name="discount_code" type="text" maxlength="64" value="<?php echo e(old('discount_code', request()->query('discount_code'))); ?>" autocomplete="off" placeholder="Enter promo code">
                                <button type="submit" class="btn-secondary">Apply</button>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['discount_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="cart-discount-form__error" role="alert"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form action="<?php echo e(route('paypal.createPayment')); ?>" method="POST" class="cart-checkout" data-async-form="checkout">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="button button--primary cart-checkout__button">
                            Continue to PayPal <span aria-hidden="true">↗</span>
                        </button>
                    </form>
                    <p class="cart-summary__secure"><span aria-hidden="true">▣</span> Secure payment handled by PayPal</p>
                    <a href="<?php echo e(route('category.index')); ?>" class="cart-summary__continue">Continue browsing <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/cart/index.blade.php ENDPATH**/ ?>