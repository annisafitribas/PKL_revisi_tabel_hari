<?php if (isset($component)) { $__componentOriginalb143a286fba2d785c473946bdb901dc1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb143a286fba2d785c473946bdb901dc1 = $attributes; } ?>
<?php $component = App\View\Components\AppuserLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('appuser-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppuserLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    
     <?php $__env->slot('header', null, []); ?> 
        <span class="font-semibold text-[#0D1B2A]">Pengajuan Izin</span>
     <?php $__env->endSlot(); ?>

    <?php
        $minDate = now()->format('Y-m-d');
    ?>

    <div x-data="{
        openForm: <?php echo e($errors->any() ? 'true' : 'false'); ?>,
        startDate: '<?php echo e(old('tgl_mulai')); ?>'
    }" class="mb-6 space-y-6">

        
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-0 overflow-hidden']); ?>

            
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2 text-[#123B6E] font-semibold">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-text'); ?>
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
                    Ketidakhadiran
                </div>

                <?php if (isset($component)) { $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button','data' => ['icon' => 'heroicon-o-plus-circle','@click' => '$dispatch(\'open-modal\', \'pengajuan-form\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'heroicon-o-plus-circle','@click' => '$dispatch(\'open-modal\', \'pengajuan-form\')']); ?>
                    Ajukan
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $attributes = $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $component = $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
            </div>

            
            <div class="mt-6">

                
                <div class="md:hidden space-y-4">

                    <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $statusClass = [
                                'pending' => 'text-yellow-600',
                                'approved' => 'text-green-600',
                                'rejected' => 'text-red-600',
                            ];
                        ?>

                        <div x-data="{ open: false }" class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">

                            
                            <div class="text-sm font-semibold text-gray-800">
                                <?php echo e(\Carbon\Carbon::parse($item->tgl_mulai)->format('d M Y')); ?>

                                –
                                <?php echo e(\Carbon\Carbon::parse($item->tgl_selesai)->format('d M Y')); ?>

                            </div>

                            
                            <div class="mt-2 flex justify-between items-center text-sm">
                                <div>
                                    <?php echo e($item->jenis === 'sakit' ? 'Sakit' : 'Izin'); ?>

                                </div>

                                <span
                                    class="text-xs font-semibold capitalize <?php echo e($statusClass[$item->status] ?? 'text-gray-500'); ?>">
                                    <?php echo e($item->status); ?>

                                </span>
                            </div>

                            
                            <div class="mt-3 flex justify-between items-center text-sm">

                                
                                <div>
                                    <?php if($item->bukti): ?>
                                        <a href="<?php echo e(asset('storage/' . $item->bukti)); ?>" target="_blank"
                                            class="inline-flex items-center gap-1 text-xs font-medium text-[#123B6E] hover:underline">
                                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-text'); ?>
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
                                            Lihat Dokumen
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs">-</span>
                                    <?php endif; ?>
                                </div>

                                
                                <button type="button" @click="open = !open"
                                    class="text-xs font-medium text-[#123B6E] hover:underline">
                                    <span x-show="!open">Detail</span>
                                    <span x-show="open">Tutup</span>
                                </button>

                            </div>

                            
                            <div x-show="open" x-transition class="mt-4 pt-3 border-t text-sm space-y-3">

                                
                                <div>
                                    <div class="text-xs text-gray-500 mb-1">
                                        Feedback Admin
                                    </div>
                                    <div class="text-gray-800">
                                        <?php echo e($item->catatan_admin ?? '-'); ?>

                                    </div>
                                </div>

                                
                                <div>
                                    <div class="text-xs text-gray-500 mb-1">
                                        Alasan
                                    </div>
                                    <div class="text-gray-800">
                                        <?php echo e($item->keterangan ?? '-'); ?>

                                    </div>
                                </div>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center text-gray-500 py-10">
                            Belum ada data pengajuan
                        </div>
                    <?php endif; ?>

                </div>
                
                <div class="hidden md:block overflow-x-auto">

                    <table class="w-full text-sm border-collapse">

                        <thead class="bg-gray-100">
                            <tr class="text-xs uppercase tracking-wide text-gray-500 border-b">
                                <th class="px-4 py-3 text-left w-12">No</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-center">Jenis</th>
                                <th class="px-4 py-3 text-left">Keterangan</th>
                                <th class="px-4 py-3 text-left">Feedback Admin</th>
                                <th class="px-4 py-3 text-center">Dokumen</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pengajuans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $statusClass = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'approved' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                    ];
                                ?>

                                <tr class="border-b hover:bg-gray-50">

                                    <td class="px-4 py-4">
                                        <?php echo e($i + 1); ?>

                                    </td>

                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <?php echo e(\Carbon\Carbon::parse($item->tgl_mulai)->format('d M Y')); ?>

                                        –
                                        <?php echo e(\Carbon\Carbon::parse($item->tgl_selesai)->format('d M Y')); ?>

                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <?php if($item->jenis === 'sakit'): ?>
                                            <span class="text-sm">
                                                Sakit
                                            </span>
                                        <?php else: ?>
                                            <span class="text-sm ">
                                                Izin
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-4 py-4">
                                        <?php
                                            $keterangan = $item->keterangan ?? '-';
                                        ?>

                                        <div x-data="{ open: false }" class="max-w-[300px]">

                                            
                                            <div x-show="!open" class="flex items-start gap-2">

                                                <span class="truncate flex-1">
                                                    <?php echo e($keterangan); ?>

                                                </span>

                                                <?php if(strlen($keterangan) > 25): ?>
                                                    <button type="button" @click="open = true"
                                                        class="text-xs text-[#123B6E] hover:underline whitespace-nowrap">
                                                        Detail
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            
                                            <div x-show="open" class="space-y-1">

                                                <div class="flex items-start gap-2">
                                                    <span class="flex-1 break-words">
                                                        <?php echo e($keterangan); ?>

                                                    </span>

                                                    <button type="button" @click="open = false"
                                                        class="text-xs text-[#123B6E] hover:underline whitespace-nowrap">
                                                        Tutup
                                                    </button>
                                                </div>

                                            </div>

                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        <?php echo e($item->catatan_admin ?? '-'); ?>

                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <?php if($item->bukti): ?>
                                            <a href="<?php echo e(asset('storage/' . $item->bukti)); ?>" target="_blank"
                                                class="inline-flex items-center gap-1 text-sm font-medium text-[#123B6E] hover:underline">
                                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-text'); ?>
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
                                                Lihat
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold
                                        <?php echo e($statusClass[$item->status] ?? 'bg-gray-100 text-gray-600'); ?>">
                                            <?php echo e(ucfirst($item->status)); ?>

                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="py-16 text-center text-gray-500">
                                        Belum ada data pengajuan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>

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

        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['name' => 'pengajuan-form','show' => $errors->any() || session('error'),'maxWidth' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'pengajuan-form','show' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->any() || session('error')),'maxWidth' => 'md']); ?>

            <div class="px-5 py-6 sm:px-6 space-y-5">

                
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-lg text-[#123B6E]">
                        Ajukan Izin / Sakit
                    </h3>
                    <button @click="$dispatch('close-modal', 'pengajuan-form')">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-x-mark'); ?>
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
                </div>

                
                <?php if($errors->any()): ?>
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="font-semibold mb-1">
                            Terjadi kesalahan
                        </div>

                        <ul class="list-disc list-inside space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                
                <?php if(session('error')): ?>
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="font-semibold mb-1">
                            Terjadi kesalahan
                        </div>
                        <div>
                            <?php echo e(session('error')); ?>

                        </div>
                    </div>
                <?php endif; ?>

                
                <form method="POST" action="<?php echo e(route('user.pengajuan.store')); ?>" enctype="multipart/form-data"
                    novalidate class="space-y-4">

                    <?php echo csrf_field(); ?>

                    
                    <div>
                        <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Jenis Pengajuan* <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginal053268fbfbcaf25408d135dd7fa91344 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal053268fbfbcaf25408d135dd7fa91344 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.select-box','data' => ['name' => 'jenis','value' => old('jenis'),'options' => [
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                        ],'placeholder' => '-- Pilih Jenis --']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('select-box'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'jenis','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('jenis')),'options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                            'izin' => 'Izin',
                            'sakit' => 'Sakit',
                        ]),'placeholder' => '-- Pilih Jenis --']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal053268fbfbcaf25408d135dd7fa91344)): ?>
<?php $attributes = $__attributesOriginal053268fbfbcaf25408d135dd7fa91344; ?>
<?php unset($__attributesOriginal053268fbfbcaf25408d135dd7fa91344); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal053268fbfbcaf25408d135dd7fa91344)): ?>
<?php $component = $__componentOriginal053268fbfbcaf25408d135dd7fa91344; ?>
<?php unset($__componentOriginal053268fbfbcaf25408d135dd7fa91344); ?>
<?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Tanggal Mulai* <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal786b6632e4e03cdf0a10e8880993f28a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal786b6632e4e03cdf0a10e8880993f28a = $attributes; } ?>
<?php $component = App\View\Components\Input::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'date','name' => 'tgl_mulai','min' => ''.e($minDate).'','x-model' => 'startDate','value' => ''.e(old('tgl_mulai')).'','required' => true,'class' => 'h-9 text-sm px-3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal786b6632e4e03cdf0a10e8880993f28a)): ?>
<?php $attributes = $__attributesOriginal786b6632e4e03cdf0a10e8880993f28a; ?>
<?php unset($__attributesOriginal786b6632e4e03cdf0a10e8880993f28a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal786b6632e4e03cdf0a10e8880993f28a)): ?>
<?php $component = $__componentOriginal786b6632e4e03cdf0a10e8880993f28a; ?>
<?php unset($__componentOriginal786b6632e4e03cdf0a10e8880993f28a); ?>
<?php endif; ?>
                        </div>

                        <div>
                            <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Tanggal Selesai* <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginal786b6632e4e03cdf0a10e8880993f28a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal786b6632e4e03cdf0a10e8880993f28a = $attributes; } ?>
<?php $component = App\View\Components\Input::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'date','name' => 'tgl_selesai','x-bind:min' => 'startDate || \''.e($minDate).'\'','value' => ''.e(old('tgl_selesai')).'','required' => true,'class' => 'h-9 text-sm px-3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal786b6632e4e03cdf0a10e8880993f28a)): ?>
<?php $attributes = $__attributesOriginal786b6632e4e03cdf0a10e8880993f28a; ?>
<?php unset($__attributesOriginal786b6632e4e03cdf0a10e8880993f28a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal786b6632e4e03cdf0a10e8880993f28a)): ?>
<?php $component = $__componentOriginal786b6632e4e03cdf0a10e8880993f28a; ?>
<?php unset($__componentOriginal786b6632e4e03cdf0a10e8880993f28a); ?>
<?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Keterangan* <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                        <textarea placeholder="Masukkan detail keterangan/alasan" name="keterangan"
                            class="w-full rounded-lg border-gray-300"><?php echo e(old('keterangan')); ?></textarea>
                    </div>

                    <div>
                        <div x-data="{ preview: null }">

                            <div class="flex justify-between items-center">
                                <?php if (isset($component)) { $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-label','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Dokumen* <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $attributes = $__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__attributesOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581)): ?>
<?php $component = $__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581; ?>
<?php unset($__componentOriginale3da9d84bb64e4bc2eeebaafabfb2581); ?>
<?php endif; ?>
                                <p class="text-xs text-gray-500">
                                    PDF / JPG / PNG • Maks 2MB
                                </p>
                            </div>

                            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf"
                                class="mt-2 block w-full text-sm border rounded-lg p-2"
                                @change="
                                    const file = $event.target.files[0];
                                    if (file && file.type.startsWith('image/')) {
                                        preview = URL.createObjectURL(file);
                                    } else {
                                        preview = null;
                                    }
                                ">
                        </div>
                    </div>

                    <div class="flex gap-2 pt-4 border-t">
                        <?php if (isset($component)) { $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button','data' => ['type' => 'button','variant' => 'secondary','class' => 'flex-1','@click' => '$dispatch(\'close-modal\', \'pengajuan-form\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => 'secondary','class' => 'flex-1','@click' => '$dispatch(\'close-modal\', \'pengajuan-form\')']); ?>
                            Batal
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $attributes = $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $component = $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>

                        <?php if (isset($component)) { $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button','data' => ['type' => 'submit','class' => 'flex-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','class' => 'flex-1']); ?>
                            Kirim
                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $attributes = $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $component = $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
                    </div>

                </form>

            </div>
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

    </div>
    
    <?php if (isset($component)) { $__componentOriginal57592a9bad454b6e164e7131f75173b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal57592a9bad454b6e164e7131f75173b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-confirm-modal','data' => ['id' => 'confirm-pengajuan','title' => 'Kirim Pengajuan','message' => 'Apakah Anda yakin ingin mengirim pengajuan izin/sakit ini?']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-confirm-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'confirm-pengajuan','title' => 'Kirim Pengajuan','message' => 'Apakah Anda yakin ingin mengirim pengajuan izin/sakit ini?']); ?>
        <?php if (isset($component)) { $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button','data' => ['type' => 'button','@click' => '
                    openForm = false;
                    $dispatch(\'close-user-confirm\', { id: \'confirm-pengajuan\' });
                    $dispatch(\'submit-pengajuan\');
                ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','@click' => '
                    openForm = false;
                    $dispatch(\'close-user-confirm\', { id: \'confirm-pengajuan\' });
                    $dispatch(\'submit-pengajuan\');
                ']); ?>
            Ya, Kirim
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $attributes = $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68)): ?>
<?php $component = $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68; ?>
<?php unset($__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68); ?>
<?php endif; ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal57592a9bad454b6e164e7131f75173b9)): ?>
<?php $attributes = $__attributesOriginal57592a9bad454b6e164e7131f75173b9; ?>
<?php unset($__attributesOriginal57592a9bad454b6e164e7131f75173b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal57592a9bad454b6e164e7131f75173b9)): ?>
<?php $component = $__componentOriginal57592a9bad454b6e164e7131f75173b9; ?>
<?php unset($__componentOriginal57592a9bad454b6e164e7131f75173b9); ?>
<?php endif; ?>

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb143a286fba2d785c473946bdb901dc1)): ?>
<?php $attributes = $__attributesOriginalb143a286fba2d785c473946bdb901dc1; ?>
<?php unset($__attributesOriginalb143a286fba2d785c473946bdb901dc1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb143a286fba2d785c473946bdb901dc1)): ?>
<?php $component = $__componentOriginalb143a286fba2d785c473946bdb901dc1; ?>
<?php unset($__componentOriginalb143a286fba2d785c473946bdb901dc1); ?>
<?php endif; ?>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/user/pengajuan.blade.php ENDPATH**/ ?>