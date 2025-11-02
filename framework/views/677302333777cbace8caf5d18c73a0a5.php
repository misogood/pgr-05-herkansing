<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['studios' => $studios]));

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

foreach (array_filter((['studios' => $studios]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<form action="<?php echo e(route('search')); ?>" method="GET">

    <!-- Search Input -->
    <input type="text" name="query" placeholder="Search anime movies..."
           value="<?php echo e(request('query')); ?>"
           class="px-4 py-2 w-full md:w-64 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">

    <!-- Studio Filter -->
    <select name="studio" id="studio"
            class="px-4 py-2 w-full md:w-48 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="">All Studios</option>
        <?php $__currentLoopData = $studios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $studio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option
                value="<?php echo e($studio->id); ?>" <?php echo e(request('studio') == $studio->id ? 'selected' : ''); ?>><?php echo e($studio->studio_name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <!-- Search Button -->
    <button type="submit"
            class="bg-blue-500 text-white py-2 px-6 rounded-md hover:bg-blue-600 transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
        Search
    </button>
</form>

<!-- Reset Filters Link -->
<a href="<?php echo e(route('anime_movies.index')); ?>" class="mb-8 text-sm text-blue-500 hover:underline mt-2 block">
    Reset filters
</a>
<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/components/searchbar.blade.php ENDPATH**/ ?>