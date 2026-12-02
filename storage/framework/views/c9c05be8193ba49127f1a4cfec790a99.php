<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#245a38">
    <title><?php echo $__env->yieldContent('title', 'Foodify | Fresh from our kitchen'); ?></title>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen bg-[#f6f7f4] text-slate-900 antialiased">
<?php /**PATH C:\xampp\htdocs\Herd\Food-demo-in-production\step-own\resources\views/web/layout/head.blade.php ENDPATH**/ ?>