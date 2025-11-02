<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <!-- Loop through each anime movie -->


    <?php $__currentLoopData = $animeMovies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $animeMovie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex justify-between content-center max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6 mb-6">
            <!-- Anime Movie Name -->
            <h3 class="text-2xl font-semibold text-gray-800 mb-2"><?php echo e($animeMovie->name); ?></h3>


            <!-- Link to Details -->
            <a href="<?php echo e(route('anime_movies.show', $animeMovie)); ?>"
               class="text-blue-500 hover:text-blue-700 transition-colors duration-200">View Details</a>
            <br>

            <!-- Form to toggle active status -->
            <form action="<?php echo e(route('anime_movies.toggleActive', $animeMovie)); ?>" method="POST" class="mt-4">
                <?php echo csrf_field(); ?>
                <!-- Hidden input to determine the action (toggle active status) -->
                <input type="hidden" name="active" value="<?php echo e($animeMovie->active ? 0 : 1); ?>">

                <!-- Active Checkbox -->
                <label for="active" class="flex items-center space-x-2 text-gray-700">
                    <input type="checkbox" id="active" name="active" value="1"
                           class="form-checkbox" <?php echo e($animeMovie->active ? 'checked' : ''); ?>

                           onchange="this.form.submit()"> <!-- Auto-submit when toggled -->
                    <span class="text-lg">Make this anime movie active</span>
                </label>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/admin/index.blade.php ENDPATH**/ ?>