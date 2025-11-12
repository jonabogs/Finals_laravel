 <?php $__env->startSection('content'); ?>
<div class="bg-white p-6 rounded shadow">
<div class="flex justify-between mb-4"><h1 class="text-2xl">Puroks</h1><a href="<?php echo e(route('puroks.create')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded">Add</a></div>
<table class="w-full"><thead><tr><th>Purok</th><th>Barangay</th><th>Town</th><th>Actions</th></tr></thead><tbody><?php $__currentLoopData = $puroks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-t"><td class="p-2"><?php echo e($p->name); ?></td><td class="p-2"><?php echo e($p->barangay->name); ?></td><td class="p-2"><?php echo e($p->barangay->town->name); ?></td><td class="p-2"><a href="<?php echo e(route('puroks.edit',$p)); ?>" class="text-blue-600">Edit</a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table>
<div class="mt-4"><?php echo e($puroks->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\johnn\bri_system\resources\views/puroks/index.blade.php ENDPATH**/ ?>