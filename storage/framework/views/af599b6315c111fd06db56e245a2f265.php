<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['id', 'title' => 'Konfirmasi', 'message' => null, 'cancelText' => 'Batal', 'variant' => 'danger']));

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

foreach (array_filter((['id', 'title' => 'Konfirmasi', 'message' => null, 'cancelText' => 'Batal', 'variant' => 'danger']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $colors = [
        'danger' => 'text-red-600 bg-red-500/10',
        'primary' => 'text-blue-600 bg-blue-500/10',
    ];
?>

<div x-data="{ open: false }" x-cloak x-show="open" x-transition.opacity
    x-on:open-confirm.window="
        if ($event.detail.id === '<?php echo e($id); ?>') open = true
    "
    x-on:keydown.escape.window="open = false" class="fixed inset-0 z-50 flex items-center justify-center ">

    
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="open = false">
    </div>

    
    <div x-transition.scale
        class="relative bg-white rounded-2xl shadow-2xl
               w-[85vw] sm:w-[85vw] md:max-w-md
               p-6">

        
        <div class="flex justify-center mb-4">
            <div class="w-12 h-12 flex items-center justify-center rounded-full <?php echo e($colors[$variant]); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-exclamation-triangle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
            </div>
        </div>

        
        <h3 class="text-lg font-semibold text-center text-gray-800">
            <?php echo e($title); ?>

        </h3>

        
        <?php if($message): ?>
            <p class="text-sm text-center text-gray-600 mb-2">
                <?php echo e($message); ?>

            </p>
        <?php endif; ?>
        
        <div class="text-center mb-5 text-sm text-gray-600 leading-relaxed">
            <?php echo e($slot); ?>

        </div>

        
        <div class="flex justify-center items-center gap-3">

            
            <button type="button" @click="open = false"
                class="px-4 py-1.5 rounded-lg text-sm
               bg-gray-100 text-gray-700
               hover:bg-gray-200 transition">
                <?php echo e($cancelText); ?>

            </button>

            
            <button type="submit" form="delete-form-<?php echo e($id); ?>"
                class="px-4 py-1.5 rounded-lg text-sm
               bg-red-600 text-white
               hover:bg-red-700 transition">
                Ya, Hapus
            </button>

        </div>

    </div>
</div>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/components/confirm-modal.blade.php ENDPATH**/ ?>