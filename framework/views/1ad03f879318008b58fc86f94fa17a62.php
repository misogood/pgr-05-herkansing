<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>

<nav class="bg-pink-500 text-white p-4 flex items-center justify-between">
    <!-- Navigation Links -->
    <div class="flex space-x-4">
        <a href="/" class="text-white hover:text-blue-400  px-3 py-2 rounded-md text-sm font-medium">Home</a>
        <a href="/anime_movies" class="text-white hover:text-blue-400 px-3 py-2 rounded-md text-sm font-medium">Anime Movies
            Overview</a>

    </div>

    <!-- Authentication -->
    <div class="flex row">
        <?php if(auth()->check() && auth()->user()->role == 1): ?>
            <a href="/admin" class="text-white hover:text-blue-400  px-3 py-2 rounded-md text-sm font-medium">
                Admin overview
            </a>

        <?php endif; ?>


        <?php if(auth()->check()): ?>
            <a href="/profile"
               class="text-white hover:text-blue-400  px-3 py-2 rounded-md text-sm font-medium"><?php echo e(Auth::user()->name); ?></a>

            <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                <?php echo csrf_field(); ?>

                <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('logout'),'class' => 'text-white hover:text-black px-3 py-2 rounded-md text-sm font-medium','onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('logout')),'class' => 'text-white hover:text-black px-3 py-2 rounded-md text-sm font-medium','onclick' => 'event.preventDefault(); this.closest(\'form\').submit();']); ?>
                    <?php echo e(__('Log Out')); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
            </form>
        <?php else: ?>
            <a href="/login"
               class="text-white hover:text-white px-3 py-2 rounded-md text-sm font-medium">Login</a>

            <a href="/register"
               class="text-white hover:text-white px-3 py-2 rounded-md text-sm font-medium">Register</a>

        <?php endif; ?>

    </div>

</nav>

<main class="p-8">
    <?php echo e($slot); ?>

</main>

</body>
</html>
<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/components/layout.blade.php ENDPATH**/ ?>