<aside class="w-64 bg-white dark:bg-zinc-900 dark:text-white border-r dark:border-zinc-700">
    <div class="p-4 border-b dark:border-zinc-700 font-bold text-lg">
        Barangay Information System
    </div>

    <nav class="p-4 space-y-1">
        <a href="<?php echo e(route('dashboard')); ?>" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Dashboard
        </a>

        <a href="<?php echo e(route('residents.index')); ?>"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Residents
        </a>

        <a href="<?php echo e(route('certificates.index')); ?>"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Certificates
        </a>

        <a href="<?php echo e(route('activity-logs.index')); ?>"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Activity Logs
        </a>

        <?php if(auth()->user()->role && auth()->user()->role->name !== 'Staff'): ?>
        <hr class="my-2 border-zinc-300 dark:border-zinc-600">
        <div class="text-xs text-gray-500 dark:text-gray-400 uppercase px-2">
            System Management
        </div>

        <a href="<?php echo e(route('towns.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Towns
        </a>

        <a href="<?php echo e(route('barangays.index')); ?>"
            class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Barangays
        </a>

        <a href="<?php echo e(route('puroks.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Puroks
        </a>

        <a href="<?php echo e(route('users.index')); ?>" class="block py-2 px-2 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
            Users
        </a>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="w-full text-left py-2 px-2 rounded hover:bg-red-100 text-red-600 dark:hover:bg-red-900 dark:text-red-400 mt-4">
                Logout
            </button>
        </form>
    </nav>
</aside><?php /**PATH C:\Users\johnn\bri_system\resources\views/components/layouts/app/sidebar.blade.php ENDPATH**/ ?>