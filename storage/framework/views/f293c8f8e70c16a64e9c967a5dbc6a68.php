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
            <span class="font-semibold">Daftar Pengajuan</span>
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

            
            <div class="flex items-center gap-2 mb-4">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-check'); ?>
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
                    Daftar Pengajuan Ketidakhadiran
                </h2>
            </div>

            <?php if($pengajuans->count()): ?>

                
                <div class="md:hidden space-y-4">

                    <?php
                        $statusTextColor = [
                            'pending' => 'text-yellow-600',
                            'approved' => 'text-green-600',
                            'rejected' => 'text-red-600',
                        ];
                    ?>

                    <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white border border-gray-200 rounded-xl p-4">

                            
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-[#0D1B2A]">
                                    <?php echo e($pengajuan->user->name); ?>

                                </h3>

                                <?php if($pengajuan->jenis === 'sakit'): ?>
                                    <span class="text-xs">
                                        Sakit
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs">
                                        Izin
                                    </span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="text-xs text-gray-500">
                                <?php echo e($pengajuan->user->email); ?>

                            </div>

                            
                            <div class="text-sm text-gray-700 py-1">
                                <?php echo e($pengajuan->tgl_mulai->format('d M Y')); ?>

                                –
                                <?php echo e($pengajuan->tgl_selesai->format('d M Y')); ?>

                            </div>

                            
                            <?php
                                $text = $pengajuan->keterangan ?? null;
                            ?>

                            <?php if($text): ?>
                                <div x-data="{ open: false }" class="text-sm text-gray-700 mt-1">

                                    
                                    <div x-show="!open" class="flex justify-between items-baseline gap-2">

                                        <span class="flex-1 truncate">
                                            <?php echo e(strlen($text) > 25 ? \Illuminate\Support\Str::limit($text, 25) : $text); ?>

                                        </span>

                                        <button type="button" @click="open = true"
                                            class="text-xs text-blue-600 hover:underline whitespace-nowrap">
                                            Detail
                                        </button>

                                    </div>

                                    
                                    <div x-show="open" x-transition class="mt-1">

                                        <div class="flex justify-end">
                                            <button type="button" @click="open = false"
                                                class="text-xs text-blue-600 hover:underline">
                                                Tutup
                                            </button>
                                        </div>

                                        <div class="whitespace-pre-line break-words mt-1">
                                            <?php echo e($text); ?>

                                        </div>

                                    </div>

                                </div>
                            <?php else: ?>
                                <div class="text-sm text-gray-700 mt-1">-</div>
                            <?php endif; ?>

                            
                            <div class="flex items-center justify-between text-sm pt-3 border-t border-gray-200">

                                
                                <div class="flex items-center gap-1">
                                    <?php if($pengajuan->bukti): ?>
                                        <a href="<?php echo e(asset('storage/' . $pengajuan->bukti)); ?>" target="_blank"
                                            class="flex items-center gap-1 text-[#123B6E] hover:underline">
                                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-arrow-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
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
                                            <span>File</span>
                                        </a>
                                    <?php else: ?>
                                        <span>-</span>
                                    <?php endif; ?>
                                </div>

                                
                                <div class="font-medium <?php echo e($statusTextColor[$pengajuan->status]); ?>">
                                    <?php echo e(ucfirst($pengajuan->status)); ?>

                                </div>

                                
                                <div>
                                    <?php if($pengajuan->status === 'pending'): ?>
                                        <button type="button"
                                            x-on:click="$dispatch('open-modal', 'status-<?php echo e($pengajuan->id); ?>')"
                                            class="text-blue-600 hover:underline underline font-semibold">
                                            Update
                                        </button>
                                    <?php else: ?>
                                        <span class="text-gray-500">Update</span>
                                    <?php endif; ?>
                                </div>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-12']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-12']); ?>No <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-[120px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-[120px]']); ?>Jenis <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['class' => 'w-[260px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-[260px]']); ?>Keterangan <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-[120px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-[120px]']); ?>File <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-[120px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-[120px]']); ?>Status <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-th','data' => ['align' => 'center','class' => 'w-[120px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-th'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center','class' => 'w-[120px]']); ?>Aksi <?php echo $__env->renderComponent(); ?>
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
                            <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                ?>

                                <tr class="hover:bg-[#0D1B2A1A] even:bg-[#F8FAFC] transition">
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
                                        <?php echo e($pengajuan->user->name); ?>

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
                                        <?php echo e($pengajuan->tgl_mulai->format('d/m/y')); ?>

                                        –
                                        <?php echo e($pengajuan->tgl_selesai->format('d/m/y')); ?>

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
                                        <?php echo e(ucfirst($pengajuan->jenis)); ?>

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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['class' => 'align-top']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'align-top']); ?>

                                        <?php
                                            $text = $pengajuan->keterangan ?? null;
                                        ?>

                                        <?php if($text): ?>
                                            <div x-data="{ open: false }" class="text-sm text-gray-700">

                                                <?php if(strlen($text) > 40): ?>
                                                    <?php
                                                        $shortText = \Illuminate\Support\Str::limit($text, 40);
                                                    ?>

                                                    
                                                    <div x-show="!open" class="flex items-center gap-2">
                                                        <span class="truncate max-w-[240px]">
                                                            <?php echo e($shortText); ?>

                                                        </span>

                                                        <button type="button" @click="open = true"
                                                            class="text-xs text-blue-600 hover:underline whitespace-nowrap">
                                                            Detail
                                                        </button>
                                                    </div>

                                                    
                                                    <div x-show="open" x-transition>
                                                        <div class="flex justify-end">
                                                            <button type="button" @click="open = false"
                                                                class="text-xs text-blue-600 hover:underline">
                                                                Tutup
                                                            </button>
                                                        </div>

                                                        <div class="whitespace-pre-line break-words mt-1">
                                                            <?php echo e($text); ?>

                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="whitespace-pre-line break-words">
                                                        <?php echo e($text); ?>

                                                    </div>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>
                                        <?php if($pengajuan->bukti): ?>
                                            <a href="<?php echo e(asset('storage/' . $pengajuan->bukti)); ?>" target="_blank"
                                                class="inline-flex items-center gap-1 text-[#123B6E] hover:underline">
                                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-arrow-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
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
                                                <span>File</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-400">-</span>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-td','data' => ['align' => 'center']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-td'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'center']); ?>
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold
                                            <?php echo e($statusClasses[$pengajuan->status]); ?>">
                                            <?php echo e(ucfirst($pengajuan->status)); ?>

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
                                        <?php if($pengajuan->status === 'pending'): ?>
                                            <button type="button"
                                                x-on:click="$dispatch('open-modal', 'status-<?php echo e($pengajuan->id); ?>')"
                                                class="text-blue-600 hover:underline font-semibold">
                                                Update
                                            </button>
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
                    Belum ada data pengajuan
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

    
    <?php $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pengajuan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'status-'.e($pengajuan->id).'','maxWidth' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'status-'.e($pengajuan->id).'','maxWidth' => 'lg']); ?>

            <form method="POST" action="<?php echo e(route('admin.pengajuan.updateStatus', $pengajuan->id)); ?>"
                class="p-6 space-y-4">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <h3 class="text-xl font-semibold text-[#0D1B2A]">
                    Update Status Pengajuan
                </h3>

                <?php if(old('pengajuan_id') == $pengajuan->id): ?>
                    <?php if (isset($component)) { $__componentOriginal9b1df53224e42948610ceb30d6d57a7c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9b1df53224e42948610ceb30d6d57a7c = $attributes; } ?>
<?php $component = App\View\Components\AlertError::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AlertError::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9b1df53224e42948610ceb30d6d57a7c)): ?>
<?php $attributes = $__attributesOriginal9b1df53224e42948610ceb30d6d57a7c; ?>
<?php unset($__attributesOriginal9b1df53224e42948610ceb30d6d57a7c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9b1df53224e42948610ceb30d6d57a7c)): ?>
<?php $component = $__componentOriginal9b1df53224e42948610ceb30d6d57a7c; ?>
<?php unset($__componentOriginal9b1df53224e42948610ceb30d6d57a7c); ?>
<?php endif; ?>
                <?php endif; ?>

                <input type="hidden" name="pengajuan_id" value="<?php echo e($pengajuan->id); ?>">
                <input type="hidden" name="status" id="status-value-<?php echo e($pengajuan->id); ?>">
                
                <div class="border border-gray-200 rounded-xl bg-white text-sm">
                    <div class="p-4 space-y-4">

                        
                        <div>
                            <p class="text-base font-semibold text-[#0D1B2A]">
                                <?php echo e($pengajuan->user->name); ?>

                            </p>
                            <p class="text-xs text-gray-500">
                                <?php echo e($pengajuan->user->email); ?>

                            </p>
                        </div>

                        
                        <div>
                            <p class="text-xs font-medium text-gray-500 tracking-wider">
                                Tanggal
                            </p>

                            <p class="mt-1 font-medium text-gray-800">
                                <?php if($pengajuan->tgl_mulai->equalTo($pengajuan->tgl_selesai)): ?>
                                    <?php echo e($pengajuan->tgl_mulai->format('d M Y')); ?>

                                <?php else: ?>
                                    <?php echo e($pengajuan->tgl_mulai->format('d M Y')); ?>

                                    –
                                    <?php echo e($pengajuan->tgl_selesai->format('d M Y')); ?>

                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="border-t border-gray-200"></div>

                        
                        <div>
                            <p class="text-xs font-medium text-gray-500 tracking-wider">
                                Jenis Pengajuan
                            </p>
                            <p class="mt-1 font-medium text-gray-800">
                                <?php echo e(ucfirst($pengajuan->jenis)); ?>

                            </p>
                        </div>

                        
                        <div>
                            <p class="text-xs font-medium text-gray-500 tracking-wider">
                                Keterangan
                            </p>
                            <p class="mt-2 text-gray-700 leading-relaxed break-words">
                                <?php echo e($pengajuan->keterangan ?? '-'); ?>

                            </p>
                        </div>

                        
                        <?php if($pengajuan->bukti): ?>
                            <div>
                                <p class="text-xs font-medium text-gray-500 tracking-wider">
                                    File Bukti
                                </p>

                                <a href="<?php echo e(asset('storage/' . $pengajuan->bukti)); ?>" target="_blank"
                                    class="inline-flex items-center gap-2 mt-1 text-blue-600 hover:underline">
                                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-arrow-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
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
                                    Lihat File
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" id="btn-approved-<?php echo e($pengajuan->id); ?>"
                        onclick="setStatus(<?php echo e($pengajuan->id); ?>, 'approved')"
                        class="flex-1 border rounded-xl py-2 text-sm border-green-300 text-green-700">
                        Disetujui
                    </button>

                    <button type="button" id="btn-rejected-<?php echo e($pengajuan->id); ?>"
                        onclick="setStatus(<?php echo e($pengajuan->id); ?>, 'rejected')"
                        class="flex-1 border rounded-xl py-2 text-sm border-red-300 text-red-700">
                        Ditolak
                    </button>
                </div>

                
                <textarea name="catatan_admin" rows="3" placeholder="Tambahkan catatan..."
                    class="w-full border rounded-xl p-3 text-sm
                    <?php if(old('pengajuan_id') == $pengajuan->id && $errors->has('catatan_admin')): ?> border-red-500 focus:border-red-500 focus:ring-red-200 <?php endif; ?>"><?php echo e(old('pengajuan_id') == $pengajuan->id ? old('catatan_admin') : ''); ?></textarea>

                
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
<?php $component->withAttributes(['x-on:click' => '$dispatch(\'close-modal\', \'status-'.e($pengajuan->id).'\')']); ?>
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

    
    <?php if($errors->any() && old('pengajuan_id')): ?>
        <script>
            window.addEventListener('load', () => {
                window.dispatchEvent(
                    new CustomEvent('open-modal', {
                        detail: 'status-<?php echo e(old('pengajuan_id')); ?>'
                    })
                );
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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/admin/pengajuan.blade.php ENDPATH**/ ?>