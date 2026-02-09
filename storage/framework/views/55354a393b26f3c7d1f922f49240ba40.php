  <table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
    </thead>
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
        <td><?php echo e($user->id); ?></td>
        <td><?php echo e($user->name); ?></td>
        <td><?php echo e($user->email); ?></td>
        <td><?php echo e($user->created_at->format('d M Y')); ?></td>
        <td><?php echo e($user->updated_at->format('d M Y')); ?></td> 
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="5" class="text-center">No Users Found!!</td>
    </tr>
    <?php endif; ?>
</table>
    <!-- Pagination -->
<?php echo $users->withQueryString()->links('pagination::bootstrap-5'); ?><?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/pagination.blade.php ENDPATH**/ ?>