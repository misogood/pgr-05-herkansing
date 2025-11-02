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
    <!-- Anime Movie Name -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo e($animeMovie->name); ?></h1>
        <br>
        <p>Year: <?php echo e($animeMovie->year); ?></p>
        <p>Studio: <?php echo e($animeMovie->studio ? $animeMovie->studio->studio_name : 'No studio assigned'); ?></p>
        <p>Uploaded by: <?php echo e($animeMovie->user->name); ?> </p>
        <br>
        <p class="font-semibold text-black">Categories:</p>
        <ul class="list-disc pl-5 text-black">
            <?php $__empty_1 = true; $__currentLoopData = $animeMovie->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li><?php echo e($category->name); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li>No categories assigned.</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Actions (Edit and Delete) -->
    <?php if(auth()->check() && auth()->id() === $animeMovie->user_id): ?>
        <div class="flex space-x-4">
            <!-- Edit Button -->
            <a href="<?php echo e(route('anime_movies.edit', $animeMovie->id)); ?>"
               class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Edit Anime Movie
            </a>

            <!-- Delete Button -->
            <form action="<?php echo e(route('anime_movies.destroy', $animeMovie->id)); ?>" method="POST" style="display: inline;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-500"
                        onclick="return confirm('Are you sure you want to delete this anime movie?');">
                    Delete Anime Movie
                </button>
            </form>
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

<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/anime_movies/details.blade.php ENDPATH**/ ?>