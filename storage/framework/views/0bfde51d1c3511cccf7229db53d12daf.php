<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['eyebrow', 'title', 'description']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['eyebrow', 'title', 'description']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="page-container auth-layout">
    <aside class="auth-story" aria-label="Foodify kitchen">
        <img src="<?php echo e(asset('storage/images/products/image7.jpg')); ?>" alt="Freshly prepared food on a table" loading="lazy">
        <div class="auth-story__shade"></div>
        <a href="<?php echo e(route('home.index')); ?>" class="auth-story__brand">
            <img src="<?php echo e(asset('images/foodify-mark.svg')); ?>" alt="" width="38" height="38">
            <span>foodify<span>.</span></span>
        </a>
        <div class="auth-story__copy">
            <span>GOOD FOOD, GOOD COMPANY</span>
            <p>There is always<br><em>room at our table.</em></p>
        </div>
        <span class="auth-story__bottom">FRESHLY PREPARED · ALWAYS WITH CARE</span>
    </aside>
    <section class="auth-panel" aria-labelledby="auth-heading">
        <a href="<?php echo e(route('home.index')); ?>" class="auth-mobile-brand">
            <img src="<?php echo e(asset('images/foodify-mark.svg')); ?>" alt="" width="36" height="36">
            <span>foodify<span>.</span></span>
        </a>
        <p class="eyebrow"><?php echo e($eyebrow); ?></p>
        <h1 id="auth-heading"><?php echo e($title); ?></h1>
        <p class="auth-panel__description"><?php echo e($description); ?></p>
        <div class="auth-panel__form"><?php echo e($slot); ?></div>
    </section>
</div>
<?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-three\food-demo-phase3\resources\views/components/auth-layout.blade.php ENDPATH**/ ?>