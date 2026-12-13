

<?php $__env->startSection('content'); ?>

    <h2 class="mb-2">Spotted: The Inner Circle</h2>
    <p class="text-muted mb-4">
        New faces, familiar names, and stories waiting to unfold. 
        Let's see who's on the list.
    </p>

    <!-- Add User Form -->
    <form action="/users" method="POST" class="mb-5">

        <?php echo csrf_field(); ?>

        <h3 class="mb-3">A New Name on the List?</h3>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                placeholder="What's your name, darling?"
                value="<?php echo e(old('name')); ?>">

            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                placeholder="Your little inbox secret..."
                value="<?php echo e(old('email')); ?>">

            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <button type="submit" class="btn btn-pink">
            Add to the Circle
        </button>

    </form>

    <!-- Users Table -->
    <h3 class="mb-2">The Guest List</h3>
    <p class="text-muted mb-3">
        Every name has a story. And darling, we love a good story.
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Blogs</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($user->name); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td>
                            <?php echo e($user->blogs_count); ?>

                            <?php echo e($user->blogs_count == 1 ? 'story' : 'stories'); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Well, well. Looks like nobody's made the list yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\webdev\MyBlog\resources\views/users/users-page.blade.php ENDPATH**/ ?>