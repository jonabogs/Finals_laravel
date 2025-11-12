 <?php $__env->startSection('content'); ?>
<div class="bg-white p-6 rounded shadow"><h1 class="text-xl mb-4">Add User</h1>
<form method="POST" action="<?php echo e(route('users.store')); ?>"><?php echo csrf_field(); ?>
<label>Name</label><input name="name" class="border p-2 w-full" required>
<label>Email</label><input name="email" class="border p-2 w-full" required>
<label>Role</label><select name="role_id" class="border p-2 w-full"><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($role->id); ?>"><?php echo e($role->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
<label>Password</label><input type="password" name="password" class="border p-2 w-full" required>
<div class="mt-4"><button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button></div>
</form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\johnn\bri_system\resources\views/users/create.blade.php ENDPATH**/ ?>