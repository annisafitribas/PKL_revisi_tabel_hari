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
        <div class="flex items-center gap-2 text-[#0D1B2A]">
            <span class="font-semibold">Daftar Telat</span>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="container mx-auto">
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

            
            <div class="flex items-center gap-1 mb-6">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-clock'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6 text-[#0D1B2A]']); ?>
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
                <h2 class="text-lg font-semibold text-[#0D1B2A]">
                    Daftar Presensi Keterlambatan
                </h2>
            </div>

            <?php if($telats->count()): ?>

                
                <div class="md:hidden space-y-4">

                    <?php
                        $statusTextColor = [
                            'pending' => 'text-yellow-600',
                            'approved' => 'text-green-600',
                            'rejected' => 'text-red-600',
                        ];
                    ?>

                    <?php $__currentLoopData = $telats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $telat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white border border-gray-200 rounded-lg p-5 space-y-3 shadow-sm">

                            
                            <div>
                                <h3 class="font-semibold text-[#0D1B2A]">
                                    <?php echo e($telat->user->name); ?>

                                </h3>
                            </div>

                            
                            <div class="grid grid-cols-2 text-sm text-gray-700">
                                <div>
                                    <?php echo e($telat->tanggal->format('d M Y')); ?>

                                </div>
                                <div class="text-right">
                                    <?php echo e($telat->jam_masuk); ?>

                                </div>
                            </div>

                            
                            <div class="grid grid-cols-2 text-sm items-center">
                                <div class="font-medium <?php echo e($statusTextColor[$telat->status]); ?>">
                                    <?php echo e(ucfirst($telat->status)); ?>

                                </div>

                                <div class="text-right">
                                    <?php if($telat->status === 'pending'): ?>
                                        <button type="button"
                                            x-on:click="$dispatch('open-modal', 'status-<?php echo e($telat->id); ?>')"
                                            class="text-blue-600 hover:underline underline text-sm">
                                            Update
                                        </button>
                                    <?php else: ?>
                                        <span class="text-gray-500 text-sm">Update</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="border-t border-gray-200"></div>

                            
                            <div class="text-sm text-gray-700 break-words">
                                <?php echo e($telat->alasan); ?>

                            </div>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>


                
                <div class="hidden md:block">
                    <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['class' => 'w-full table-fixed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-full table-fixed']); ?>
                        <thead>
                            <tr>
                                <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-14']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-14']); ?>No <?php echo $__env->renderComponent(); ?>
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
<?php $component->withAttributes([]); ?>Tanggal <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'left']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'left']); ?>Alasan <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>Jam Masuk <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>Status <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>Aksi <?php echo $__env->renderComponent(); ?>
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

                        <tbody>
                            <?php $__currentLoopData = $telats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $telat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                ?>

                                <tr class="hover:bg-gray-50">

                                    
                                    <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center','class' => 'font-medium text-gray-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'font-medium text-gray-700']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'font-semibold']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'font-semibold']); ?>
                                        <?php echo e($telat->user->name); ?>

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
                                        <?php echo e($telat->tanggal->format('d M Y')); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'left','class' => 'break-words']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'left','class' => 'break-words']); ?>
                                        <?php echo e($telat->alasan); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>
                                        <?php echo e($telat->jam_masuk); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold <?php echo e($statusClasses[$telat->status]); ?>">
                                            <?php echo e(ucfirst($telat->status)); ?>

                                        </span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>
                                        <?php if($telat->status === 'pending'): ?>
                                            <button type="button"
                                                x-on:click="$dispatch('open-modal', 'status-<?php echo e($telat->id); ?>')"
                                                class="text-blue-600 hover:underline underline text-sm font-semibold">
                                                Update
                                            </button>
                                        <?php else: ?>
                                            <span class="text-gray-500">Update</span>
                                        <?php endif; ?>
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
                <div class="text-center py-10 text-gray-500">
                    Belum ada pengajuan telat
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


    
    <?php $__currentLoopData = $telats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $telat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'status-'.e($telat->id).'','maxWidth' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'status-'.e($telat->id).'','maxWidth' => 'lg']); ?>

            <form id="form-status-<?php echo e($telat->id); ?>" method="POST"
                action="<?php echo e(route('admin.telat.updateStatus', $telat->id)); ?>" class="p-6 space-y-4">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <h3 class="text-xl font-semibold text-[#0D1B2A]">
                    Update Peserta Magang Telat
                </h3>

                
                <?php if(old('telat_id') == $telat->id && $errors->any()): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl p-3 space-y-1">
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>• <?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php $__errorArgs = ['catatan_admin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div>• <?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="telat_id" value="<?php echo e($telat->id); ?>">
                <input type="hidden" name="status" id="status-value-<?php echo e($telat->id); ?>">

                
                <div class="border border-gray-200 rounded-xl bg-white text-sm">
                    <div class="p-3 space-y-3">

                        <div>
                            <p class="mt-1 text-base font-semibold text-[#0D1B2A]">
                                <?php echo e($telat->user->name); ?>

                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs font-medium text-gray-500 tracking-wider">
                                    Tanggal
                                </p>
                                <p class="mt-1 font-medium text-gray-800">
                                    <?php echo e($telat->tanggal->format('d M Y')); ?>

                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-500 tracking-wider">
                                    Jam Masuk
                                </p>
                                <p class="mt-1 font-medium text-gray-800">
                                    <?php echo e($telat->jam_masuk); ?>

                                </p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200"></div>

                        <div>
                            <p class="text-xs font-medium text-gray-500 tracking-wider">
                                Alasan Keterlambatan
                            </p>
                            <p class="mt-2 text-gray-700 leading-relaxed break-words">
                                <?php echo e($telat->alasan); ?>

                            </p>
                        </div>

                    </div>
                </div>

                
                <div class="flex gap-3">
                    <button type="button" onclick="setStatus(<?php echo e($telat->id); ?>, 'approved')"
                        class="flex-1 border rounded-xl py-2 text-sm transition
                        border-green-300 text-green-700 hover:bg-green-50"
                        id="btn-approved-<?php echo e($telat->id); ?>">
                        Disetujui
                    </button>

                    <button type="button" onclick="setStatus(<?php echo e($telat->id); ?>, 'rejected')"
                        class="flex-1 border rounded-xl py-2 text-sm transition
                        border-red-300 text-red-700 hover:bg-red-50"
                        id="btn-rejected-<?php echo e($telat->id); ?>">
                        Ditolak
                    </button>
                </div>

                
                <textarea name="catatan_admin" id="catatan-<?php echo e($telat->id); ?>" rows="3" placeholder="Tambahkan catatan admin..."
                    class="w-full border rounded-xl p-3 text-sm
                    <?php if(old('telat_id') == $telat->id && $errors->has('catatan_admin')): ?> border-red-500 focus:border-red-500 focus:ring-red-200 <?php endif; ?>"><?php echo e(old('telat_id') == $telat->id ? old('catatan_admin') : ''); ?></textarea>

                
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['type' => 'button','variant' => 'secondary'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close-modal\', \'status-'.e($telat->id).'\')']); ?>
                        Batal
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $attributes = $__attributesOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $component = $__componentOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__componentOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginale67687e3e4e61f963b25a6bcf3983629 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale67687e3e4e61f963b25a6bcf3983629 = $attributes; } ?>
<?php $component = App\View\Components\Button::resolve(['type' => 'submit','variant' => 'primary'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Button::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                        Simpan
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $attributes = $__attributesOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__attributesOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale67687e3e4e61f963b25a6bcf3983629)): ?>
<?php $component = $__componentOriginale67687e3e4e61f963b25a6bcf3983629; ?>
<?php unset($__componentOriginale67687e3e4e61f963b25a6bcf3983629); ?>
<?php endif; ?>
                </div>

            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


    
    <?php if($errors->any() && old('telat_id')): ?>
        <script>
            window.addEventListener('load', () => {
                window.dispatchEvent(
                    new CustomEvent('open-modal', {
                        detail: 'status-<?php echo e(old('telat_id')); ?>'
                    })
                );
            });
        </script>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'success',
                        message: "<?php echo e(session('success')); ?>"
                    }
                }));
            });
        </script>
    <?php endif; ?>
    
    <script>
        function setStatus(id, status) {
            const statusInput = document.getElementById('status-value-' + id);
            const btnApproved = document.getElementById('btn-approved-' + id);
            const btnRejected = document.getElementById('btn-rejected-' + id);

            statusInput.value = status;

            btnApproved.classList.remove('bg-green-100', 'border-green-500', 'text-green-800');
            btnRejected.classList.remove('bg-red-100', 'border-red-500', 'text-red-800');

            if (status === 'approved') {
                btnApproved.classList.add('bg-green-100', 'border-green-500', 'text-green-800');
            }

            if (status === 'rejected') {
                btnRejected.classList.add('bg-red-100', 'border-red-500', 'text-red-800');
            }
        }
    </script>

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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/admin/telat.blade.php ENDPATH**/ ?>