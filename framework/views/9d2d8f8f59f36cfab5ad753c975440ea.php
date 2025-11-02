<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['animeMovies' => $animeMovies, 'studios' => $studios]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['animeMovies' => $animeMovies, 'studios' => $studios]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

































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
    <div>
        <div class="flex justify-between">
            <div>
                <!-- Search Bar Section -->
                <?php if (isset($component)) { $__componentOriginal2f222eeb5f9fa0c5e25563a4e711e526 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2f222eeb5f9fa0c5e25563a4e711e526 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.searchbar','data' => ['studios' => $studios,'class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('searchbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['studios' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($studios),'class' => 'mb-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2f222eeb5f9fa0c5e25563a4e711e526)): ?>
<?php $attributes = $__attributesOriginal2f222eeb5f9fa0c5e25563a4e711e526; ?>
<?php unset($__attributesOriginal2f222eeb5f9fa0c5e25563a4e711e526); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2f222eeb5f9fa0c5e25563a4e711e526)): ?>
<?php $component = $__componentOriginal2f222eeb5f9fa0c5e25563a4e711e526; ?>
<?php unset($__componentOriginal2f222eeb5f9fa0c5e25563a4e711e526); ?>
<?php endif; ?>
            </div>
            <?php if(auth()->check()): ?>
                <a href="<?php echo e(route('anime_movies.create')); ?>"
                   class="bg-blue-500 h-9 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Create Anime Movie
                </a>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $animeMovies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $animeMovie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="bg-white rounded-lg shadow-lg p-6 transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <!-- Anime Movie Title -->
                    <h2 class="text-xl font-semibold text-gray-800 mb-3"><?php echo e($animeMovie->name); ?></h2>

                    <!-- Anime Movie Image -->
                    <div class="relative w-full h-60 mb-4">
                        <img src="<?php echo e(Storage::url($animeMovie->image)); ?>" alt="<?php echo e($animeMovie->name); ?>"
                             class="object-cover w-full h-full rounded-lg">
                    </div>

                    <!-- Anime Movie Info -->
                    <div class="text-sm text-gray-700">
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

                    <div class="mt-4 flex justify-between">
                        <?php if(auth()->check() && auth()->id() === $animeMovie->user_id): ?>
                            <div class="flex gap-2 ">
                                <!-- Edit Button -->
                                <a href="<?php echo e(route('anime_movies.edit', $animeMovie->id)); ?>"
                                   class="bg-blue-500 text-white px-2 py-1 rounded-md hover:bg-blue-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    Edit Anime Movie
                                </a>

                                <!-- Delete Button -->
                                <form action="<?php echo e(route('anime_movies.destroy', $animeMovie->id)); ?>" method="POST"
                                      style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="bg-red-500 text-white px-2 py-1 rounded-md hover:bg-red-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-red-500"
                                            onclick="return confirm('Are you sure you want to delete this anime movie?');">
                                        Delete Anime Movie
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <!-- Details Button -->

                        <a href="<?php echo e(route('anime_movies.show', $animeMovie)); ?>"
                           class="bg-white text-black px-2 py-1 rounded-md hover:underline transition duration-300 focus:outline-none focus:ring-2 focus:ring-black"
                        >
                            View Details</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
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

<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/anime_movies/index.blade.php ENDPATH**/ ?>