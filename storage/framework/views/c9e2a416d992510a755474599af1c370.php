<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label' => '',
    'type' => 'text',
    'name',
    'value' => ''
]));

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

foreach (array_filter(([
    'label' => '',
    'type' => 'text',
    'name',
    'value' => ''
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div>
    <label class="block text-sm font-medium text-gray-700">
        <?php echo e($label); ?>

    </label>

    <input
        type="<?php echo e($type); ?>"
        name="<?php echo e($name); ?>"
        value="<?php echo e($value); ?>"
        <?php echo e($attributes->merge([
            'class' => 'mt-1 w-full rounded-lg border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500'
        ])); ?>

    >
</div>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/components/input.blade.php ENDPATH**/ ?>