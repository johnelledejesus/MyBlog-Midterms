

<?php $__env->startSection('content'); ?>

    <h2 class="mb-2">You Heard It Here First</h2>
    <p class="text-muted mb-4">Spotted: The latest whispers, stories, and everything worth talking about</p>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Author</th>
                    <th>Created</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($blog->title); ?></td>
                        <td><?php echo e($blog->description); ?></td>
                        <td><?php echo e($blog->user->name); ?></td>
                        <td>
                            <?php echo e($blog->created_at ? $blog->created_at->format('M j, Y') : ''); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No stories yet. How terribly quiet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\webdev\MyBlog\resources\views/blogs/all-blogs.blade.php ENDPATH**/ ?>