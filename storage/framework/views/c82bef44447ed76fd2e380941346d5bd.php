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
        <div class="flex items-center justify-between">
            <span class="font-semibold text-[#0D1B2A]">
                Detail Presensi
            </span>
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

            
            <div class="flex items-center gap-2 mb-6">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-user'); ?>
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
                <div>
                    <h2 class="text-lg font-semibold text-[#0D1B2A]">
                        <?php echo e($user->name); ?>

                    </h2>
                    <p class="text-xs text-gray-500">
                        Detail presensi peserta
                    </p>
                </div>
            </div>

            <?php if($presensis->count()): ?>

                
                <div class="hidden md:block">
                    <div class="-mx-6 overflow-x-auto">
                        <div class="min-w-[1050px] px-6">

                            <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => ['class' => 'text-sm w-full table-fixed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-sm w-full table-fixed']); ?>
                                <thead>
                                    <tr>
                                        <?php if (isset($component)) { $__componentOriginal215abb4c13efe247e49c1b629be1a8e4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal215abb4c13efe247e49c1b629be1a8e4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-12 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-12 text-center']); ?>No <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-28']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-28']); ?>Tanggal <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-24 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-24 text-center']); ?>Status <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-20 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-20 text-center']); ?>Masuk <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-20 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-20 text-center']); ?>Keluar <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-24 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-24 text-center']); ?>Sumber <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-28 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-28 text-center']); ?>Diubah <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-64']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-64']); ?>Catatan <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-16 text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-16 text-center']); ?>Aksi <?php echo $__env->renderComponent(); ?>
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
                                    <?php $__currentLoopData = $presensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $tanggal = \Carbon\Carbon::parse($p->tanggal)->format('d M Y');
                                            $editable = in_array($p->status, ['alpha', 'hadir']);
                                            $badgeClass = match ($p->status) {
                                                'hadir' => 'bg-green-100 text-green-700',
                                                'sakit' => 'bg-purple-100 text-purple-700',
                                                'izin' => 'bg-blue-100 text-blue-700',
                                                default => 'bg-red-100 text-red-700',
                                            };
                                        ?>

                                        <tr x-data="{ open: false }" class="hover:bg-gray-50 transition">

                                            <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?><?php echo e($tanggal); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-xs font-semibold <?php echo e($badgeClass); ?>">
                                                    <?php echo e($p->status === 'alpha' ? 'Alpha' : ucfirst($p->status)); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                                                <?php echo e($p->jam_masuk ? \Carbon\Carbon::parse($p->jam_masuk)->format('H:i:s') : '-'); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                                                <?php echo e($p->jam_keluar ? \Carbon\Carbon::parse($p->jam_keluar)->format('H:i:s') : '-'); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                                                <?php if(in_array($p->status, ['izin', 'sakit'])): ?>
                                                    <?php echo e($p->pengajuan_id ? 'Pengajuan' : 'Manual'); ?>

                                                <?php else: ?>
                                                    -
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

                                            <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center text-xs']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center text-xs']); ?>
                                                <?php if($p->updated_at && $p->updated_at != $p->created_at): ?>
                                                    <div class="flex flex-col items-center leading-tight">

                                                        
                                                        <span>
                                                            <?php echo e(\Carbon\Carbon::parse($p->updated_at)->format('d M Y H:i')); ?>

                                                        </span>

                                                        
                                                        <?php if($p->updatedBy): ?>
                                                            <span class="text-[10px] text-gray-500 italic">
                                                                oleh <?php echo e($p->updatedBy->name); ?>

                                                            </span>
                                                        <?php endif; ?>

                                                    </div>
                                                <?php else: ?>
                                                    -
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

                                            
                                            <?php if (isset($component)) { $__componentOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d7cdefa54c145bd4c6e0ac8804e8d33 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'w-56 align-middle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-56 align-middle']); ?>
                                                <div class="flex items-center h-full">

                                                    <?php if(!empty($p->keterangan)): ?>
                                                        <?php
                                                            $isLong = strlen($p->keterangan ?? '') > 40;
                                                        ?>

                                                        <div x-data="{ open: false }"
                                                            class="text-sm text-gray-700 w-full">

                                                            <?php if($isLong): ?>
                                                                
                                                                <div x-show="!open" class="flex items-center w-full">

                                                                    
                                                                    <span class="truncate">
                                                                        <?php echo e(\Illuminate\Support\Str::limit($p->keterangan, 40)); ?>

                                                                    </span>

                                                                    
                                                                    <button @click="open = true"
                                                                        class="ml-auto text-xs text-blue-600 hover:underline whitespace-nowrap">
                                                                        Detail
                                                                    </button>

                                                                </div>

                                                                
                                                                <div x-show="open" x-transition>
                                                                    <div class="flex justify-end">
                                                                        <button @click="open = false"
                                                                            class="text-xs text-blue-600 hover:underline">
                                                                            Tutup
                                                                        </button>
                                                                    </div>

                                                                    <div class="whitespace-pre-line break-words">
                                                                        <?php echo e($p->keterangan); ?>

                                                                    </div>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="whitespace-pre-line break-words">
                                                                    <?php echo e($p->keterangan); ?>

                                                                </div>
                                                            <?php endif; ?>

                                                        </div>
                                                    <?php else: ?>
                                                        <span class="text-gray-400">-</span>
                                                    <?php endif; ?>

                                                </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'text-center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center']); ?>
                                                <?php if($editable): ?>
                                                    <button onclick="openEditModal(<?php echo e($p->id); ?>)"
                                                        class="text-blue-600 hover:underline underline text-sm font-semibold">
                                                        Update
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-gray-400 text-sm">Update</span>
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
                    </div>
                </div>

                
                <div class="md:hidden space-y-4">

                    <?php $__currentLoopData = $presensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $tanggal = \Carbon\Carbon::parse($p->tanggal)->format('d M Y');
                            $editable = in_array($p->status, ['alpha', 'hadir']);
                            $badgeClass = match ($p->status) {
                                'hadir' => 'bg-green-100 text-green-700',
                                'sakit' => 'bg-purple-100 text-purple-700',
                                'izin' => 'bg-blue-100 text-blue-700',
                                default => 'bg-red-100 text-red-700',
                            };
                        ?>

                        <div class="bg-white border rounded-2xl p-4 shadow-sm" x-data="{ open: false }">

                            <div class="flex justify-between items-start">
                                <p class="font-semibold text-sm text-[#0D1B2A]">
                                    <?php echo e($tanggal); ?>

                                </p>

                                <?php if($editable): ?>
                                    <button type="button" onclick="openEditModal(<?php echo e($p->id); ?>)"
                                        class="rounded-md text-yellow-500 hover:bg-yellow-500/10" title="Edit Presensi">
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-pencil-square'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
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
                                    </button>
                                <?php else: ?>
                                    <span class="p-1.5 rounded-md text-gray-400">
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-pencil-square'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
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
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="flex justify-between text-sm mt-2">
                                <span>
                                    <?php echo e($p->jam_masuk ? \Carbon\Carbon::parse($p->jam_masuk)->format('H:i:s') : ''); ?>

                                    -
                                    <?php echo e($p->jam_keluar ? \Carbon\Carbon::parse($p->jam_keluar)->format('H:i:s') : ''); ?>

                                </span>

                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold <?php echo e($badgeClass); ?>">
                                    <?php echo e($p->status === 'alpha' ? 'Alpha' : ucfirst($p->status)); ?>

                                </span>
                            </div>

                            <div class="mt-2">
                                <button @click="open=!open" class="text-xs text-blue-600 hover:underline">
                                    <span x-show="!open">Detail</span>
                                    <span x-show="open">Tutup</span>
                                </button>
                            </div>

                            <div x-show="open" x-transition class="mt-3 text-sm text-gray-700">

                                <div class="border-t my-3"></div>

                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-500">Sumber</span>
                                    <span>
                                        <?php if(in_array($p->status, ['izin', 'sakit'])): ?>
                                            <?php echo e($p->pengajuan_id ? 'Pengajuan' : 'Manual'); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </span>
                                </div>

                                <div class="flex justify-between mb-2">
                                    <span class="text-gray-500">Diubah</span>
                                    <span class="text-xs">
                                        <?php if($p->updated_at && $p->updated_at != $p->created_at): ?>
                                            <?php echo e(\Carbon\Carbon::parse($p->updated_at)->format('d M Y H:i')); ?>

                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="border-t my-3"></div>

                                <div class="whitespace-pre-line -mt-6">
                                    <?php echo e($p->keterangan ?? '-'); ?>

                                </div>

                            </div>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            <?php endif; ?>

            <?php $__currentLoopData = $presensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(in_array($p->status, ['alpha', 'hadir'])): ?>
                    <div id="edit-modal-<?php echo e($p->id); ?>"
                        class="fixed inset-0 hidden z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center px-4">

                        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl px-6 py-4">
                            <div class="text-center ">
                                <h3 class="text-lg font-semibold text-[#0D1B2A]">
                                    Edit Presensi
                                </h3>
                                <p class="text-sm text-gray-500">
                                    <?php echo e($user->name); ?> • <?php echo e(\Carbon\Carbon::parse($p->tanggal)->format('d M Y')); ?>

                                </p>
                            </div>

                            <form method="POST" action="<?php echo e(route('admin.presensi.update', $p->id)); ?>"
                                x-data="{ status: '<?php echo e(old('status', $p->status)); ?>' }" class="space-y-4">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <div>

                                    
                                    <?php if($errors->any()): ?>
                                        <div class="bg-red-100 text-red-700 text-sm  p-3 rounded-xl">
                                            <ul class="list-disc list-inside space-y-1">
                                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li><?php echo e($error); ?></li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600">Status</label>
                                    <select name="status" x-model="status"
                                        @change="if(status !== 'hadir'){ $refs.jamMasuk.value=''; $refs.jamKeluar.value='' }"
                                        class="w-full border rounded-xl p-2 mt-1">
                                        <option value="hadir">Hadir</option>
                                        <option value="alpha">Alpha</option>
                                        <option value="izin">Izin (Manual)</option>
                                        <option value="sakit">Sakit (Manual)</option>
                                    </select>
                                </div>

                                
                                <div x-show="status === 'alpha'" class="text-yellow-700 text-xs rounded-lg">
                                    Jam masuk & keluar akan dikosongkan otomatis.
                                </div>

                                <div x-show="status === 'hadir'" class="text-yellow-700 text-xs rounded-lg">
                                    Jam masuk, jam keluar, dan keterangan wajib diisi.
                                </div>

                                <div x-show="status === 'izin' || status === 'sakit'"
                                    class="text-yellow-700 text-xs rounded-lg">
                                    Keterangan wajib diisi.
                                </div>

                                <div class="grid grid-cols-2 gap-3">

                                    
                                    <div>
                                        <label class="text-sm text-gray-600">Jam Masuk</label>
                                        <input type="time" step="1" name="jam_masuk" x-ref="jamMasuk"
                                            :disabled="status !== 'hadir'"
                                            value="<?php echo e(old('jam_masuk', $p->jam_masuk ? \Carbon\Carbon::parse($p->jam_masuk)->format('H:i:s') : '')); ?>"
                                            class="w-full border rounded-xl p-2 mt-1">
                                    </div>

                                    
                                    <div>
                                        <label class="text-sm text-gray-600">Jam Keluar</label>
                                        <input type="time" step="1" name="jam_keluar" x-ref="jamKeluar"
                                            :disabled="status !== 'hadir'"
                                            value="<?php echo e(old('jam_keluar', $p->jam_keluar ? \Carbon\Carbon::parse($p->jam_keluar)->format('H:i:s') : '')); ?>"
                                            class="w-full border rounded-xl p-2 mt-1">
                                    </div>

                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600">Keterangan</label>
                                    <textarea id="keterangan-<?php echo e($p->id); ?>" name="keterangan" rows="3"
                                        class="w-full border rounded-xl p-2 mt-1"><?php echo e(old('keterangan', $p->keterangan)); ?></textarea>
                                </div>

                                <div class="flex justify-end gap-3 pt-4 border-t">
                                    <button type="button" onclick="closeEditModal(<?php echo e($p->id); ?>)"
                                        class="px-4 py-2 bg-gray-200 rounded-xl text-sm">
                                        Batal
                                    </button>

                                    <button type="submit"
                                        class="px-4 py-2 bg-[#0D1B2A] text-white rounded-xl text-sm">
                                        Simpan
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                    
                    <?php if($errors->any()): ?>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                openEditModal(<?php echo e($p->id); ?>);
                            });
                        </script>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const textareas = document.querySelectorAll('textarea[name="keterangan"]');

            textareas.forEach(textarea => {

                textarea.addEventListener('keydown', function(e) {

                    if (e.key === 'Enter') {
                        e.preventDefault();

                        let lines = this.value.split(/\r?\n/).filter(line => line.trim() !== '');

                        if (lines.length === 0) {
                            this.value = "1. ";
                            return;
                        }

                        const isNumbered = /^\d+\.\s/.test(lines[0]);

                        if (!isNumbered) {
                            lines = lines.map((line, index) => {
                                return (index + 1) + '. ' + line.replace(/^\d+\.\s/, '');
                            });

                            this.value = lines.join('\n') + '\n' + (lines.length + 1) + '. ';
                        } else {
                            this.value += '\n' + (lines.length + 1) + '. ';
                        }
                    }

                });

            });

        });

        function openEditModal(id) {
            document.getElementById('edit-modal-' + id).classList.remove('hidden');
        }

        function closeEditModal(id) {
            document.getElementById('edit-modal-' + id).classList.add('hidden');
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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/admin/presensi_show.blade.php ENDPATH**/ ?>