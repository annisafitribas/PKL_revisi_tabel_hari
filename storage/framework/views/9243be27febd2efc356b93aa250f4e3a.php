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
        <span class="font-semibold text-[#0D1B2A]">Konfigurasi</span>
     <?php $__env->endSlot(); ?>

    <div class="space-y-4 mb-6">
        <?php
            $konfigurasi = $konfigurasi->first();
        ?>

        <?php if($konfigurasi): ?>

            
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
                <div class="flex items-center gap-4">

                    
                    <div
                        class="w-14 h-14 rounded-xl flex items-center justify-center overflow-hidden
            <?php echo e($konfigurasi->logo ? '' : 'bg-blue-50 border'); ?>">

                        <?php if($konfigurasi->logo): ?>
                            <img src="<?php echo e(asset('storage/' . $konfigurasi->logo)); ?>"
                                class="max-w-full max-h-full object-contain">
                        <?php else: ?>
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-building-office'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-7 h-7 text-blue-600']); ?>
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
                        <?php endif; ?>

                    </div>

                    
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            <?php echo e($konfigurasi->nama_apk ?? 'Nama Kantor Belum Diatur'); ?>

                        </h2>
                        <p class="text-sm text-gray-500">
                            Informasi operasional kantor
                        </p>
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
<?php $component->withAttributes(['class' => 'space-y-4']); ?>

                <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-clock'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-blue-600']); ?>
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
                    Jam Operasional
                </h3>
                <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Hari Kerja','value' => is_array($konfigurasi->hari_kerja)
                    ? collect($konfigurasi->hari_kerja)->map(fn($hari) => ucfirst($hari))->implode(', ')
                    : 'Tidak diatur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Hari Kerja','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(is_array($konfigurasi->hari_kerja)
                    ? collect($konfigurasi->hari_kerja)->map(fn($hari) => ucfirst($hari))->implode(', ')
                    : 'Tidak diatur')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>

                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                    
                    <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Jam Kerja','value' => ($konfigurasi?->jam_masuk
                        ? \Carbon\Carbon::parse($konfigurasi->jam_masuk)->format('H:i')
                        : '07:45') .
                        ' - ' .
                        ($konfigurasi?->jam_keluar
                            ? \Carbon\Carbon::parse($konfigurasi->jam_keluar)->format('H:i')
                            : '17:00') .
                        ' WITA']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Jam Kerja','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($konfigurasi?->jam_masuk
                        ? \Carbon\Carbon::parse($konfigurasi->jam_masuk)->format('H:i')
                        : '07:45') .
                        ' - ' .
                        ($konfigurasi?->jam_keluar
                            ? \Carbon\Carbon::parse($konfigurasi->jam_keluar)->format('H:i')
                            : '17:00') .
                        ' WITA')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>

                    
                    <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Jam Istirahat','value' => $konfigurasi?->mulai_istirahat && $konfigurasi?->selesai_istirahat
                        ? \Carbon\Carbon::parse($konfigurasi->mulai_istirahat)->format('H:i') .
                            ' - ' .
                            \Carbon\Carbon::parse($konfigurasi->selesai_istirahat)->format('H:i') .
                            ' WITA'
                        : 'Tidak diatur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Jam Istirahat','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($konfigurasi?->mulai_istirahat && $konfigurasi?->selesai_istirahat
                        ? \Carbon\Carbon::parse($konfigurasi->mulai_istirahat)->format('H:i') .
                            ' - ' .
                            \Carbon\Carbon::parse($konfigurasi->selesai_istirahat)->format('H:i') .
                            ' WITA'
                        : 'Tidak diatur')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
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

            
            <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-4']); ?>
                <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-identification'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-blue-600']); ?>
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
                    Identitas Kantor
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Alamat','value' => $konfigurasi->alamat ?? '-']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Alamat','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($konfigurasi->alamat ?? '-')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Koordinat','value' => $konfigurasi->kantor_lat && $konfigurasi->kantor_lng
                        ? $konfigurasi->kantor_lat . ', ' . $konfigurasi->kantor_lng
                        : '-']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Koordinat','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($konfigurasi->kantor_lat && $konfigurasi->kantor_lng
                        ? $konfigurasi->kantor_lat . ', ' . $konfigurasi->kantor_lng
                        : '-')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal43721b2dc50f0e44e77553fa73f72f23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.show-item','data' => ['label' => 'Radius Absen','value' => $konfigurasi->radius ? $konfigurasi->radius . ' meter' : 'WFA']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('show-item'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Radius Absen','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($konfigurasi->radius ? $konfigurasi->radius . ' meter' : 'WFA')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $attributes = $__attributesOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__attributesOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23)): ?>
<?php $component = $__componentOriginal43721b2dc50f0e44e77553fa73f72f23; ?>
<?php unset($__componentOriginal43721b2dc50f0e44e77553fa73f72f23); ?>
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

            
            <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'space-y-4']); ?>
                <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-map'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-blue-600']); ?>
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
                    Lokasi & Kontak
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm ">

                    <?php if (isset($component)) { $__componentOriginale33db55ffc78c370cba05ed53b5d13a3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3 = $attributes; } ?>
<?php $component = App\View\Components\Info::resolve(['label' => 'Google Maps','value' => $konfigurasi->link_maps ? 'Klik untuk melihat maps' : '-','link' => $konfigurasi->link_maps] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('info'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Info::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $attributes = $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $component = $__componentOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginale33db55ffc78c370cba05ed53b5d13a3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3 = $attributes; } ?>
<?php $component = App\View\Components\Info::resolve(['label' => 'WhatsApp','value' => $konfigurasi->wa_link ? str_replace('https://wa.me/', '', $konfigurasi->wa_link) : '-','link' => $konfigurasi->wa_link] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('info'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Info::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $attributes = $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $component = $__componentOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginale33db55ffc78c370cba05ed53b5d13a3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3 = $attributes; } ?>
<?php $component = App\View\Components\Info::resolve(['label' => 'Instagram','value' => $konfigurasi->ig_link ? '@' . basename($konfigurasi->ig_link) : '-','link' => $konfigurasi->ig_link] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('info'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Info::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $attributes = $__attributesOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__attributesOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3)): ?>
<?php $component = $__componentOriginale33db55ffc78c370cba05ed53b5d13a3; ?>
<?php unset($__componentOriginale33db55ffc78c370cba05ed53b5d13a3); ?>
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
                <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-document-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-blue-600']); ?>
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
                    Aturan Presensi
                </h3>

                <?php if($konfigurasi->aturan_presensi): ?>
                    <div class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">
                        <?php echo e($konfigurasi->aturan_presensi); ?>

                    </div>
                <?php else: ?>
                    <div class="text-sm text-gray-400">
                        Aturan presensi belum diatur.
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
        <?php else: ?>
            
            <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-center py-10']); ?>
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-building-office'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-14 h-14 text-gray-300 mx-auto mb-4']); ?>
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
                <p class="text-gray-500 text-sm">
                    Informasi kantor belum tersedia.<br>
                    Silakan hubungi admin untuk detail lebih lanjut.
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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/user/konfigurasi.blade.php ENDPATH**/ ?>