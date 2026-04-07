<div class="">
    <?php if($label): ?>
        <div class="text-sm font-normal text-gray-500">
            <?php echo e($label); ?>

        </div>
    <?php endif; ?>

    <div class="text-sm font-semibold text-gray-900">
        <?php if($link): ?>
            <a href="<?php echo e($link); ?>" class="text-indigo-600 hover:underline font-semibold" target="_blank">
                <?php echo e($value); ?>

            </a>
        <?php else: ?>
            <?php echo e($value); ?>

        <?php endif; ?>
    </div>
</div>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/components/info.blade.php ENDPATH**/ ?>