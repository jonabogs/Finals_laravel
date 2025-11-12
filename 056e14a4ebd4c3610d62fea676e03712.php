<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bri System - Admin</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css','resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r">
            <div class="p-6 font-bold text-lg border-b">Barangay Information System</div>
            <nav class="p-4 space-y-1">
                <a href="<?php echo e(route('dashboard')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Dashboard</a>
                <a href="<?php echo e(route('residents.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Residents</a>
                <a href="<?php echo e(route('certificates.index')); ?>"
                    class="block py-2 px-2 rounded hover:bg-gray-100">Certificates</a>
                <a href="<?php echo e(route('activity-logs.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Activity
                    Logs</a>

                <?php if(auth()->user() && auth()->user()->role && auth()->user()->role->name === 'System Super Admin'): ?>
                <hr class="my-2" />
                <div class="text-xs text-gray-500 uppercase px-2">System</div>
                <a href="<?php echo e(route('towns.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Towns</a>
                <a href="<?php echo e(route('barangays.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Barangays</a>
                <a href="<?php echo e(route('puroks.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Puroks</a>
                <a href="<?php echo e(route('users.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-100">Users</a>
                <?php endif; ?>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="flex items-center justify-between bg-white p-4 border-b">
                <div>Welcome, <?php echo e(auth()->user()->name ?? 'Guest'); ?></div>
                <div>
                    <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                        <button type="submit" class="text-sm text-gray-700">Logout</button>
                    </form>
                    <?php endif; ?>
                </div>
            </header>

            <div class="p-6">
                <?php if(session('success')): ?>
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded border"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>

</html><?php /**PATH C:\Users\johnn\bri_system\resources\views/layouts/app.blade.php ENDPATH**/ ?>