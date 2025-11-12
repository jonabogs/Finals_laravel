<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Town</label>
        <select wire:model.live="selectedTown" class="w-full border rounded p-2">
            <option value="">-- Choose Town --</option>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $towns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $town): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($town->id); ?>"><?php echo e($town->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Barangay</label>
        <select wire:model.live="selectedBarangay" class="w-full border rounded p-2" <?php if(empty($barangays)): echo 'disabled'; endif; ?>>
            <option value="">-- Choose Barangay --</option>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $barangays; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barangay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($barangay->id); ?>"><?php echo e($barangay->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Purok</label>
        <select wire:model.live="selectedPurok" name="purok_id" class="w-full border rounded p-2"
            <?php if(empty($puroks)): echo 'disabled'; endif; ?>>
            <option value="">-- Choose Purok --</option>
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $puroks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($p->id); ?>"><?php echo e($p->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </select>
    </div>
</div><?php /**PATH C:\Users\johnn\bri_system\resources\views/livewire/location-selector.blade.php ENDPATH**/ ?>