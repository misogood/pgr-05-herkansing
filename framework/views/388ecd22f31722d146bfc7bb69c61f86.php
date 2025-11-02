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
    <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('anime_movies.update', $animeMovie->id)); ?>"
          class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-lg">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- Title -->
        <div class="mb-4">
            <label for="name" class="block text-lg font-semibold text-gray-700">Name</label>
            <input value="<?php echo e($animeMovie->name); ?>" type="text" id="name" name="name"
                   class="w-full p-2 mt-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <!-- Year -->
        <div class="mb-4">
            <label for="year" class="block text-lg font-semibold text-gray-700">Year</label>
            <input value="<?php echo e($animeMovie->year); ?>" type="text" id="year" name="year"
                   class="w-full p-2 mt-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <!-- Studio -->
        <div class="mb-4">
            <label for="studio_id" class="block text-lg font-semibold text-gray-700">Studio</label>
            <select id="studio_id" name="studio_id"
                    class="w-full p-2 mt-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Select a Studio</option>
                <?php $__currentLoopData = $studio; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($index->id); ?>" <?php echo e($index->id == $animeMovie->studio_id ? 'selected' : ''); ?>>
                        <?php echo e($index->studio_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- Categories -->
        <div class="mb-4">
            <label for="categories" class="block text-lg font-semibold text-gray-700">Categories</label>
            <div class="space-y-2 mt-2">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center">
                        <input type="checkbox" id="category-<?php echo e($category->id); ?>" name="categories[]"
                               value="<?php echo e($category->id); ?>"
                               <?php echo e(in_array($category->id, $animeMovie->categories->pluck('id')->toArray()) ? 'checked' : ''); ?> class="mr-2">
                        <label for="category-<?php echo e($category->id); ?>" class="text-gray-600"><?php echo e($category->name); ?></label>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label for="image" class="block text-lg font-semibold text-gray-700">Image</label>
            <input type="file" id="image" name="image" class="w-full p-2 mt-2 border border-gray-300 rounded-md">
        </div>

        <!-- Active -->
        <div class="mb-4">
            <label for="active" class="flex items-center space-x-2 text-gray-700">
                <input type="checkbox" id="active" name="active" value="1"
                       <?php echo e($animeMovie->active ? 'checked' : ''); ?> class="form-checkbox">
                <span class="text-lg font-semibold">Make this anime movie active</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit"
                    class="w-full py-2 mt-4 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Save
            </button>
        </div>
    </form>

    <!-- Error Messages -->
    <?php if($errors->any()): ?>
        <div class="alert alert-danger mt-6 max-w-4xl mx-auto">
            <ul class="list-disc list-inside text-red-600">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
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

<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/anime_movies/edit.blade.php ENDPATH**/ ?>