
<?php $__env->startSection('content'); ?>
<div class="bg-white p-6 rounded shadow">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Towns</h1>
    <a href="<?php echo e(route('towns.create')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded">Add</a>
  </div>
  <table class="w-full">
    <thead><tr><th class="p-2">Name</th><th class="p-2">Actions</th></tr></thead>
    <tbody><?php $__currentLoopData = $towns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr class="border-t"><td class="p-2"><?php echo e($t->name); ?></td><td class="p-2"><a href="<?php echo e(route('towns.edit',$t)); ?>" class="text-blue-600">Edit</a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
  </table>
  <div class="mt-4"><?php echo e($towns->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\johnn\bri_system\resources\views/towns/index.blade.php ENDPATH**/ ?>