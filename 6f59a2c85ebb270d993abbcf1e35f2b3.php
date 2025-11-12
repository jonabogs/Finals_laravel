<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Certificates</h1>
        <a href="<?php echo e(route('certificates.create')); ?>"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Issue Certificate
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="mb-4">
            <input wire:model.live="search" type="text" placeholder="Search certificates..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Resident</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Issued Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Purpose</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $certs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo e($cert->resident->first_name); ?> <?php echo e($cert->resident->last_name); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo e($cert->type); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo e($cert->issued_date->format('M d, Y')); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo e($cert->purpose ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No certificates found</td>
                    </tr>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <?php echo e($certs->links()); ?>

        </div>
    </div>
</div><?php /**PATH C:\Users\johnn\bri_system\resources\views/livewire/certificates/certificate-index.blade.php ENDPATH**/ ?>