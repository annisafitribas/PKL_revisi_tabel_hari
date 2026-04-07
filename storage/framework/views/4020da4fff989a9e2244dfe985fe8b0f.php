<?php if (isset($component)) { $__componentOriginal1340a54fa1e54268cb28788a33cb7851 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1340a54fa1e54268cb28788a33cb7851 = $attributes; } ?>
<?php $component = App\View\Components\AppadminLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('appadmin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppadminLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-semibold text-[#0D1B2A]">
                Dashboard Admin
            </h1>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="space-y-8">

        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-6']); ?>

            <h2 class="text-lg font-semibold text-[#0D1B2A]">
                Ringkasan Data Sistem
            </h2>

            
            <div class="hidden md:flex gap-4">

                <div class="flex-1 bg-white border rounded-2xl py-6 text-center shadow-sm">
                    <p class="text-xs text-gray-500">Admin</p>
                    <p class="text-2xl font-bold text-gray-700 mt-2">
                        <?php echo e($totalAdmin); ?>

                    </p>
                </div>

                <div class="flex-1 bg-white border rounded-2xl py-6 text-center shadow-sm">
                    <p class="text-xs text-gray-500">Pembimbing</p>
                    <p class="text-2xl font-bold text-gray-700 mt-2">
                        <?php echo e($totalPembimbing); ?>

                    </p>
                </div>

                <div class="flex-1 bg-white border rounded-2xl py-6 text-center shadow-sm">
                    <p class="text-xs text-gray-500">Peserta</p>
                    <p class="text-2xl font-bold text-gray-700 mt-2">
                        <?php echo e($totalPeserta); ?>

                    </p>
                </div>

                <div class="flex-1 bg-white border rounded-2xl py-6 text-center shadow-sm">
                    <p class="text-xs text-gray-500">Bidang</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">
                        <?php echo e($totalBidang); ?>

                    </p>
                </div>

            </div>


            
            <div class="md:hidden">
                <div class="bg-white rounded-2xl border flex divide-x text-center">

                    <div class="flex-1 py-4">
                        <p class="text-xs text-gray-500">Admin</p>
                        <p class="text-lg font-bold mt-1">
                            <?php echo e($totalAdmin); ?>

                        </p>
                    </div>

                    <div class="flex-1 py-4">
                        <p class="text-xs text-gray-500">Mentor</p>
                        <p class="text-lg font-bold mt-1">
                            <?php echo e($totalPembimbing); ?>

                        </p>
                    </div>

                    <div class="flex-1 py-4">
                        <p class="text-xs text-gray-500">Peserta</p>
                        <p class="text-lg font-bold mt-1">
                            <?php echo e($totalPeserta); ?>

                        </p>
                    </div>

                    <div class="flex-1 py-4">
                        <p class="text-xs text-gray-500">Bidang</p>
                        <p class="text-lg font-bold mt-1">
                            <?php echo e($totalBidang); ?>

                        </p>
                    </div>

                </div>
            </div>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>

        
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-6']); ?>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <h2 class="text-lg font-semibold text-[#0D1B2A]">
                    Belum Presensi
                    <span class="text-gray-500 font-medium">
                        Total: <?php echo e($belumPresensi->count()); ?>

                    </span>
                </h2>

                <a href="<?php echo e(route('admin.presensi.harian')); ?>"
                    class="text-sm font-semibold text-blue-600 underline hover:text-blue-800">
                    Detail
                </a>

            </div>

            <?php if($belumPresensi->isNotEmpty()): ?>

                <div class="overflow-x-auto">
                    <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['class' => 'w-full text-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-full text-sm']); ?>
                        <thead>
                            <tr>
                                <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-14 text-center hidden sm:table-cell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-14 text-center hidden sm:table-cell']); ?>
                                    No
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $attributes = $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $component = $__componentOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Nama <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $attributes = $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $component = $__componentOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Bidang <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $attributes = $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $component = $__componentOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
                                <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'hidden sm:table-cell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'hidden sm:table-cell']); ?>
                                    Pembimbing
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $attributes = $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__attributesOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4)): ?>
<?php $component = $__componentOriginal215abb4c13efe247e49c1b629be1a8e4; ?>
<?php unset($__componentOriginal215abb4c13efe247e49c1b629be1a8e4); ?>
<?php endif; ?>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <?php $__currentLoopData = $belumPresensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition">

                                    <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center w-14 hidden sm:table-cell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center w-14 hidden sm:table-cell']); ?>
                                        <?php echo e($loop->iteration); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $attributes = $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $component = $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>

                                    <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'font-medium']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'font-medium']); ?>
                                        <?php echo e($user->name); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $attributes = $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $component = $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>

                                    <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                                        <?php echo e(optional(optional($user->profile)->bidang)->nama ?? '-'); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $attributes = $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $component = $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>

                                    <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'hidden sm:table-cell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'hidden sm:table-cell']); ?>
                                        <?php echo e(optional(optional($user->profile)->pembimbing)->user->name ?? '-'); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $attributes = $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33)): ?>
<?php $component = $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33; ?>
<?php unset($__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33); ?>
<?php endif; ?>

                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $attributes = $__attributesOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $component = $__componentOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__componentOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-6 text-gray-400 italic">
                    Tidak ada data peserta yang belum presensi
                </div>

            <?php endif; ?>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $attributes = $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64)): ?>
<?php $component = $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64; ?>
<?php unset($__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64); ?>
<?php endif; ?>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1340a54fa1e54268cb28788a33cb7851)): ?>
<?php $attributes = $__attributesOriginal1340a54fa1e54268cb28788a33cb7851; ?>
<?php unset($__attributesOriginal1340a54fa1e54268cb28788a33cb7851); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1340a54fa1e54268cb28788a33cb7851)): ?>
<?php $component = $__componentOriginal1340a54fa1e54268cb28788a33cb7851; ?>
<?php unset($__componentOriginal1340a54fa1e54268cb28788a33cb7851); ?>
<?php endif; ?>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>