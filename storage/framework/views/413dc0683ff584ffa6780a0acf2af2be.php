<?php $__env->startSection('title', 'Foodify | Good food, good mood'); ?>

<?php $__env->startSection('content'); ?>
    <div class="home-page">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['heroSlides']->isNotEmpty()): ?>
            <section class="home-hero-slider page-container" aria-label="Foodify featured dishes" data-swiper-section>
                <div class="swiper home-hero-slider__swiper" data-swiper="hero" data-swiper-autoplay="true">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['heroSlides']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <article class="swiper-slide home-hero-slide">
                                <img
                                    class="home-hero-slide__image"
                                    src="<?php echo e(asset($product['image'])); ?>"
                                    alt="<?php echo e($product['alt']); ?>"
                                    <?php if($index === 0): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>
                                    decoding="async"
                                >
                                <div class="home-hero-slide__scrim" aria-hidden="true"></div>
                                <div class="home-hero-slide__content">
                                    <span class="home-hero-slide__eyebrow">
                                        <span class="home-hero-slide__eyebrow-dot"></span>
                                        <?php echo e($product['eyebrow']); ?>

                                    </span>
                                    <p class="home-hero-slide__kicker">FOOD THAT MAKES THE MOMENT</p>
                                    <h1><?php echo e($product['heading']); ?><br><em><?php echo e($product['highlight']); ?></em></h1>
                                    <p class="home-hero-slide__description"><?php echo e($product['description']); ?></p>
                                    <div class="home-hero-slide__actions">
                                        <a href="<?php echo e(route('category.index')); ?>" class="button button--primary home-hero-slide__cta">
                                            Explore the menu <span aria-hidden="true">↗</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="home-hero-slide__dish-tag">
                                    <span class="home-hero-slide__dish-mark" aria-hidden="true">✳</span>
                                    <span>
                                        <small><?php echo e($product['tagline']); ?></small>
                                        <strong><?php echo e($product['dish']); ?></strong>
                                    </span>
                                </div>
                            </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                <div class="home-hero-slider__footer">
                    <p><span data-slide-current>01</span> / <strong><?php echo e(str_pad((string) $data['heroSlides']->count(), 2, '0', STR_PAD_LEFT)); ?></strong> <i>Swipe for a little inspiration</i></p>
                    <div class="home-hero-slider__controls">
                        <div class="swiper-pagination home-hero-slider__pagination" aria-label="Choose featured dish"></div>
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous featured dish">←</button>
                        <button type="button" class="swiper-nav-button swiper-nav-button--dark" data-swiper-next aria-label="Next featured dish">→</button>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <section class="home-empty-hero page-container">
                <p class="eyebrow">Good food, good mood</p>
                <h1>Something delicious is <em>on its way.</em></h1>
                <a href="<?php echo e(route('category.index')); ?>" class="button button--primary">Explore the menu <span aria-hidden="true">↗</span></a>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="home-promises page-container" aria-label="The Foodify difference">
            <div class="home-promise"><span aria-hidden="true">✳</span><div><strong>Made fresh</strong><small>Prepared with care</small></div></div>
            <div class="home-promise"><span aria-hidden="true">♡</span><div><strong>Made to enjoy</strong><small>Food worth slowing down for</small></div></div>
            <div class="home-promise"><span aria-hidden="true">↗</span><div><strong>Easy to order</strong><small>Your favourites in a few taps</small></div></div>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['offers']->isNotEmpty()): ?>
            <section class="page-container home-rail-section offers-section" aria-labelledby="offers-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">A little something extra</p>
                        <h2 id="offers-heading" class="section-title">Good deals taste <em>better.</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <p class="section-intro__aside">Use an available code at checkout and make your next meal a little sweeter.</p>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous offer">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next offer">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper offer-swiper" data-swiper="offers">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['offers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <article class="offer-card swiper-slide">
                                <div class="offer-card__value">
                                    <strong><?php echo e(number_format((float) $offer->value, 0)); ?><?php echo e($offer->type === 'percentage' ? '%' : ''); ?></strong>
                                    <span><?php echo e($offer->type === 'percentage' ? 'OFF' : 'EGP OFF'); ?></span>
                                </div>
                                <div class="offer-card__details">
                                    <span class="offer-card__eyebrow"><?php echo e($offer->name); ?></span>
                                    <h3><?php echo e($offer->description ?: 'A little saving for your next order.'); ?></h3>
                                    <div class="offer-card__code-row">
                                        <code><?php echo e($offer->code); ?></code>
                                        <button type="button" data-copy-text="<?php echo e($offer->code); ?>" class="text-action">Copy code</button>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float) $offer->minimum_order_amount > 0): ?>
                                        <small>On orders over <?php echo e(number_format((float) $offer->minimum_order_amount, 2)); ?> EGP</small>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <span class="offer-card__seal" aria-hidden="true">FOODIFY<br>FAVORITE</span>
                            </article>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Offer pages"></div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['sectionsWithProducts']->isNotEmpty()): ?>
            <section class="page-container home-rail-section categories-section" aria-labelledby="categories-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">Find your kind of delicious</p>
                        <h2 id="categories-heading" class="section-title">What's your <em>food mood?</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <a href="<?php echo e(route('category.index')); ?>" class="underlined-link">All categories <span aria-hidden="true">↗</span></a>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous category">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next category">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper category-swiper" data-swiper="categories">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['sectionsWithProducts']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e(route('category.show', $category)); ?>" class="category-tile swiper-slide">
                                <span class="category-tile__image"><img src="<?php echo e($category->image_url); ?>" alt="" loading="lazy" decoding="async" width="420" height="320"></span>
                                <span class="category-tile__meta">
                                    <strong><?php echo e($category->name); ?></strong>
                                    <small><?php echo e($category->products_count); ?> <?php echo e(\Illuminate\Support\Str::plural('dish', $category->products_count)); ?></small>
                                </span>
                                <span class="category-tile__arrow" aria-hidden="true">↗</span>
                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Category pages"></div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['best_selling']->isNotEmpty()): ?>
            <section class="popular-section" aria-labelledby="popular-heading" data-swiper-section>
                <div class="page-container home-rail-section">
                    <div class="section-intro section-intro--split">
                        <div>
                            <p class="eyebrow">Loved by the regulars</p>
                            <h2 id="popular-heading" class="section-title">The crowd <em>favourites.</em></h2>
                        </div>
                        <div class="rail-heading-actions">
                            <a href="<?php echo e(route('category.index')); ?>" class="underlined-link">See the whole menu <span aria-hidden="true">↗</span></a>
                            <div class="rail-nav">
                                <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous best seller">←</button>
                                <button type="button" class="swiper-nav-button swiper-nav-button--dark" data-swiper-next aria-label="Next best seller">→</button>
                            </div>
                        </div>
                    </div>
                    <div class="swiper food-swiper" data-swiper="products">
                        <div class="swiper-wrapper">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['best_selling']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="swiper-slide"><?php if (isset($component)) { $__componentOriginalecfc721726b8b5798826c96d529d8b59 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalecfc721726b8b5798826c96d529d8b59 = $attributes; } ?>
<?php $component = App\View\Components\ProductCard::resolve(['product' => $product,'badge' => 'Best seller'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ProductCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $attributes = $__attributesOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__attributesOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $component = $__componentOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__componentOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <div class="swiper-pagination rail-pagination" aria-label="Best seller pages"></div>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="food-story page-container" aria-labelledby="food-story-heading">
            <div class="food-story__visual">
                <img src="<?php echo e(asset('storage/images/products/image9.jpg')); ?>" alt="Freshly prepared pizza ready to share" loading="lazy" decoding="async">
                <span class="food-story__sticker"><strong>GOOD</strong><small>food<br>good mood</small></span>
                <span class="food-story__caption">A little more flavour in your everyday.</span>
            </div>
            <div class="food-story__copy">
                <p class="eyebrow">Not just another meal</p>
                <h2 id="food-story-heading">Bring a little <em>happiness</em> to the table.</h2>
                <p>From quick bites between plans to the meal everyone gathers around, find something that turns an ordinary moment into a better one.</p>
                <div class="food-story__notes">
                    <span><b>01</b> Thoughtful picks</span>
                    <span><b>02</b> Big, happy flavours</span>
                    <span><b>03</b> Simple ordering</span>
                </div>
                <a href="<?php echo e(route('category.index')); ?>" class="button button--primary">Find your next favourite <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['top_rated']->isNotEmpty()): ?>
            <section class="page-container home-rail-section rated-section" aria-labelledby="rated-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">A little extra love</p>
                        <h2 id="rated-heading" class="section-title">Dishes worth <em>talking about.</em></h2>
                    </div>
                    <div class="rail-nav">
                        <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous top rated dish">←</button>
                        <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next top rated dish">→</button>
                    </div>
                </div>
                <div class="swiper food-swiper" data-swiper="products">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['top_rated']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="swiper-slide"><?php if (isset($component)) { $__componentOriginalecfc721726b8b5798826c96d529d8b59 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalecfc721726b8b5798826c96d529d8b59 = $attributes; } ?>
<?php $component = App\View\Components\ProductCard::resolve(['product' => $product,'badge' => 'Top rated'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ProductCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $attributes = $__attributesOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__attributesOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $component = $__componentOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__componentOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Top rated pages"></div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($data['latest']->isNotEmpty()): ?>
            <section class="page-container home-rail-section latest-section" aria-labelledby="latest-heading" data-swiper-section>
                <div class="section-intro section-intro--split">
                    <div>
                        <p class="eyebrow">Just made it to the menu</p>
                        <h2 id="latest-heading" class="section-title">Something new <em>to try.</em></h2>
                    </div>
                    <div class="rail-heading-actions">
                        <span class="section-intro__aside">Fresh ideas, familiar comfort.</span>
                        <div class="rail-nav">
                            <button type="button" class="swiper-nav-button" data-swiper-prev aria-label="Previous new dish">←</button>
                            <button type="button" class="swiper-nav-button" data-swiper-next aria-label="Next new dish">→</button>
                        </div>
                    </div>
                </div>
                <div class="swiper food-swiper" data-swiper="products">
                    <div class="swiper-wrapper">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data['latest']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="swiper-slide"><?php if (isset($component)) { $__componentOriginalecfc721726b8b5798826c96d529d8b59 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalecfc721726b8b5798826c96d529d8b59 = $attributes; } ?>
<?php $component = App\View\Components\ProductCard::resolve(['product' => $product,'badge' => 'New on the menu'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ProductCard::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $attributes = $__attributesOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__attributesOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalecfc721726b8b5798826c96d529d8b59)): ?>
<?php $component = $__componentOriginalecfc721726b8b5798826c96d529d8b59; ?>
<?php unset($__componentOriginalecfc721726b8b5798826c96d529d8b59); ?>
<?php endif; ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <div class="swiper-pagination rail-pagination" aria-label="Latest dishes pages"></div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <section class="closing-note page-container" aria-label="Foodify promise">
            <span class="closing-note__ornament" aria-hidden="true">✳</span>
            <p class="eyebrow">A good meal changes the day</p>
            <h2>Come hungry.<br><em>Leave happy.</em></h2>
            <a href="<?php echo e(route('category.index')); ?>" class="underlined-link">Find your next favourite <span aria-hidden="true">↗</span></a>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('web.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/web/home/index.blade.php ENDPATH**/ ?>