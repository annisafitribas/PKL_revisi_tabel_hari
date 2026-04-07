<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo e($appName ?? config('app.name')); ?></title>

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    
    <?php if(!empty($appLogo)): ?>
        <link rel="icon" type="image/png" href="<?php echo e(asset('storage/' . $appLogo)); ?>">
    <?php else: ?>
        <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">
    <?php endif; ?>

    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="min-h-screen font-sans antialiased relative overflow-hidden">

    
    <div class="absolute inset-0 bg-gray-100"></div>

    
    <div class="absolute -top-48 -left-48 w-[520px] h-[520px]
                bg-[#0D47A1]/10 rounded-full blur-3xl"></div>

    <div class="absolute top-1/3 -right-40 w-[420px] h-[420px]
                bg-[#FBC02D]/10 rounded-full blur-3xl"></div>

    
    <main class="relative z-10 min-h-screen flex items-center justify-center p-4">
        <?php echo e($slot); ?>

    </main>

</body>
</html>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/layouts/guest.blade.php ENDPATH**/ ?>