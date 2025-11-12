 <?php $__env->startSection('content'); ?>
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Issue Certificate</h1>
<form method="POST" action="<?php echo e(route('certificates.store')); ?>"><?php echo csrf_field(); ?>
<label>Resident</label><select name="resident_id" class="border p-2 w-full"><?php $__currentLoopData = $residents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>"><?php echo e($r->last_name); ?>, <?php echo e($r->first_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
<label class="mt-2">Type</label><input name="type" class="border p-2 w-full" required>
<label class="mt-2">Purpose</label><input name="purpose" class="border p-2 w-full">
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Issue</button></div>
</form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\johnn\bri_system\resources\views/certificates/create.blade.php ENDPATH**/ ?>