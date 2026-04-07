<?php if (isset($component)) { $__componentOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.apppembimbing-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('apppembimbing-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="text-xl font-semibold text-gray-800">
            Dashboard
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="space-y-6">

        
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-3']); ?>

            <h3 class="font-semibold text-gray-800">
                Rekap Presensi Hari Ini
            </h3>

            
            <div class="hidden lg:grid grid-cols-6 gap-3">

                <?php $__currentLoopData = [['Hadir', $hadir, 'text-green-600'], ['Telat', $telat, 'text-yellow-600'], ['Izin', $izin, 'text-blue-600'], ['Sakit', $sakit, 'text-purple-600'], ['Alpha', $alphaHariIni, 'text-red-600'], ['Belum', $belumPresensi, 'text-gray-700']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center py-3']); ?>
                        <p class="text-sm text-gray-500">
                            <?php echo e($label); ?>

                        </p>
                        <p class="text-2xl font-semibold <?php echo e($color); ?>">
                            <?php echo e($value); ?>

                        </p>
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            
            <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'lg:hidden px-2 py-3']); ?>
                <div class="flex text-sm text-center divide-x">

                    <div class="flex-1">
                        <p class="text-gray-400">Hadir</p>
                        <p class="text-green-700"><?php echo e($hadir); ?></p>
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-400">Telat</p>
                        <p class="text-yellow-700"><?php echo e($telat); ?></p>
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-400">Izin</p>
                        <p class="text-blue-700"><?php echo e($izin); ?></p>
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-400">Sakit</p>
                        <p class="text-purple-700"><?php echo e($sakit); ?></p>
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-400">Alpha</p>
                        <p class="text-red-700"><?php echo e($alphaHariIni); ?></p>
                    </div>

                    <div class="flex-1">
                        <p class="text-gray-400">Belum</p>
                        <p class="text-gray-700"><?php echo e($belumPresensi); ?></p>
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
<?php $component->withAttributes([]); ?>

            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-gray-800">
                    Presensi Hari Ini
                </h3>

                <span class="text-sm font-semibold text-gray-600">
                    Total Peserta: <?php echo e($peserta->count()); ?>

                </span>
            </div>


            
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full table-fixed text-sm">

                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="px-4 py-2 text-center w-[50px]">No</th>
                            <th class="px-4 py-2 text-left">Nama</th>
                            <th class="px-4 py-2 text-center">Masuk</th>
                            <th class="px-4 py-2 text-center">Keluar</th>
                            <th class="px-4 py-2 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        <?php $__empty_1 = true; $__currentLoopData = $peserta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $pHariIni = $presensiHariIni[$user->id] ?? null;
                            ?>

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-2 text-center font-medium text-gray-600">
                                    <?php echo e($index + 1); ?>

                                </td>

                                <td class="px-4 py-2 font-semibold text-gray-800">
                                    <?php echo e($user->name); ?>

                                </td>

                                <td class="px-4 py-2 text-center">
                                    <?php echo e($pHariIni?->jam_masuk ?? '-'); ?>

                                </td>

                                <td class="px-4 py-2 text-center">
                                    <?php echo e($pHariIni?->jam_keluar ?? '-'); ?>

                                </td>

                                <td class="px-4 py-2 text-center">

                                    <?php if(!$pHariIni): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-gray-200 text-gray-700">
                                            Belum Presensi
                                        </span>
                                    <?php elseif($pHariIni->status === 'pending'): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-orange-100 text-orange-700">
                                            Belum Verifikasi
                                        </span>
                                    <?php elseif($pHariIni->status === 'izin'): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-700">
                                            Izin
                                        </span>
                                    <?php elseif($pHariIni->status === 'sakit'): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-purple-100 text-purple-700">
                                            Sakit
                                        </span>
                                    <?php elseif($pHariIni->status === 'alpha'): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-700">
                                            Alpha
                                        </span>
                                    <?php elseif($pHariIni->status === 'hadir' && $pHariIni->is_late): ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700">
                                            Telat
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700">
                                            Hadir
                                        </span>
                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500">
                                    Tidak ada data peserta
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

            
            <div class="lg:hidden space-y-3">

                <?php $__empty_1 = true; $__currentLoopData = $peserta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $pHariIni = $presensiHariIni[$user->id] ?? null;
                    ?>

                    <div class="border rounded-xl px-4 py-3 shadow-sm bg-white">

                        
                        <div class="flex justify-between items-center mb-1">

                            <p class="font-semibold text-gray-800 text-sm">
                                <?php echo e($user->name); ?>

                            </p>

                            <?php if(!$pHariIni): ?>
                                <span class="text-gray-500 text-sm">Belum presensi</span>
                            <?php elseif($pHariIni->status === 'pending'): ?>
                                <span class="text-orange-500 text-sm">Belum Verifikasi</span>
                            <?php elseif($pHariIni->status === 'izin'): ?>
                                <span class="text-blue-600 text-sm font-semibold">Izin</span>
                            <?php elseif($pHariIni->status === 'sakit'): ?>
                                <span class="text-purple-600 text-sm font-semibold">Sakit</span>
                            <?php elseif($pHariIni->status === 'alpha'): ?>
                                <span class="text-red-600 text-sm font-semibold">Alpha</span>
                            <?php elseif($pHariIni->status === 'hadir' && $pHariIni->is_late): ?>
                                <span class="text-yellow-600 text-sm font-semibold">Telat</span>
                            <?php else: ?>
                                <span class="text-green-600 text-sm font-semibold">Hadir</span>
                            <?php endif; ?>

                        </div>

                        
                        <p class="text-sm text-gray-600">
                            <?php echo e($pHariIni?->jam_masuk ?? '-'); ?>

                            -
                            <?php echo e($pHariIni?->jam_keluar ?? '-'); ?>

                        </p>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-6 text-gray-500">
                        Tidak ada data
                    </div>
                <?php endif; ?>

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

    </div>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d)): ?>
<?php $attributes = $__attributesOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d; ?>
<?php unset($__attributesOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d)): ?>
<?php $component = $__componentOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d; ?>
<?php unset($__componentOriginal9d0159fc0ab0af95f9eeac40d8fb3f8d); ?>
<?php endif; ?>
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/pembimbing/dashboard.blade.php ENDPATH**/ ?>