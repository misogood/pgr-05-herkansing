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


    <!-- Title Section -->
    <h1 class="text-3xl font-bold text-center text-black mb-4">For all anime movie lovers!</h1>

    <div class="outline flex flex-col justify-center mx-auto p-6 rounded w-[300px]">
        <h2 class="text-lg font-semibold text-center mb-8">

            Most uploads:
        </h2>
        <!-- Top Users Section -->
        <div class="flex flex-col justify-center ">
            <?php if(count($topUsers) > 0): ?>
                <h2 class="text-l text-black mb-4">Top users:</h2>
                <ul class="">
                    <?php $__currentLoopData = $topUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <section class="self-center w-36 divide-pink-400 text-black p-3 text-center rounded shadow-md">
                            <?php echo e($user->name); ?>


                        </section>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500 text-center mt-4">N0 uploads:(.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Confetti Button Section -->
    <?php if(auth()->check() && auth()->id() === $user->id): ?>
        <?php if (isset($component)) { $__componentOriginale8fa95fe55b04644b347de0b1a3ad2c2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale8fa95fe55b04644b347de0b1a3ad2c2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.confetti','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confetti'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale8fa95fe55b04644b347de0b1a3ad2c2)): ?>
<?php $attributes = $__attributesOriginale8fa95fe55b04644b347de0b1a3ad2c2; ?>
<?php unset($__attributesOriginale8fa95fe55b04644b347de0b1a3ad2c2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale8fa95fe55b04644b347de0b1a3ad2c2)): ?>
<?php $component = $__componentOriginale8fa95fe55b04644b347de0b1a3ad2c2; ?>
<?php unset($__componentOriginale8fa95fe55b04644b347de0b1a3ad2c2); ?>
<?php endif; ?>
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

<?php /**PATH /Users/miso./Downloads/Programmeren-5-main/resources/views/home.blade.php ENDPATH**/ ?>