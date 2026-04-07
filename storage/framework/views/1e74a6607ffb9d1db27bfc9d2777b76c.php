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
        <span class="font-semibold text-[#0D1B2A]">Dashboard</span>
     <?php $__env->endSlot(); ?>
    <div class="space-y-4 mb-6">

        
        <div
            class="bg-gradient-to-r from-[#0F2F57] via-[#123B6E] to-[#1E4F8F] text-white p-6 rounded-xl shadow space-y-3">

            <h2 class="text-xl font-semibold flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-hand-raised'); ?>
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
                Halo, <?php echo e($user->name); ?>

            </h2>

            <p class="text-sm opacity-90">
                Peserta Magang di <?php echo e($konfigurasi?->nama_pt ?? 'Perusahaan'); ?>

            </p>
        </div>

        <?php
            $aktif = $user->profile?->status_magang === 'Aktif';
            $hariKerjaFinal = $konfigurasi->isHariKerjaFinal();
            $isHariKerja = $konfigurasi->isHariKerja();
            $isHariLibur = $konfigurasi->isHariLibur();
        ?>
        <?php if(session('auto_alpha')): ?>
            <div class="mb-4 rounded-xl border border-orange-300 bg-orange-50 p-6 text-sm text-orange-800 shadow">
                <div class="font-semibold mb-1 flex items-center gap-2">
                    Informasi Sistem
                </div>
                <div>
                    <?php echo e(session('auto_alpha')); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if(isset($presensiHariIni) && $presensiHariIni?->status === 'alpha'): ?>
            <div class="mb-4 rounded-xl border border-red-300 bg-red-50 p-6 text-sm text-red-800 shadow">
                <div class="font-semibold mb-1 flex items-center gap-2">
                    Status kehadiran hari ini
                </div>
                <div>
                    <?php echo e($presensiHariIni->keterangan ?? 'Anda tercatat tidak hadir hari ini.'); ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if(!$aktif): ?>

            <div class="bg-red-50 border border-red-300 rounded-xl p-6 shadow space-y-3">

                <div class="flex items-center gap-3 text-red-600 font-semibold text-lg">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-lock-closed'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-7 h-7']); ?>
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
                    Status Magang Tidak Aktif
                </div>

                <p class="text-sm text-red-500">
                    Presensi tidak tersedia karena masa magang telah berakhir.
                </p>

            </div>
        <?php elseif(!$hariKerjaFinal): ?>
            <div class="bg-yellow-50 border border-yellow-300 rounded-xl p-6 shadow space-y-3">

                <div class="flex items-center gap-3 text-yellow-700 font-semibold text-lg">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-calendar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-7 h-7']); ?>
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
                    Hari Ini Tidak Ada Presensi
                </div>

                <ul class="list-disc list-inside text-sm text-yellow-700 space-y-1">

                    <?php if(!$isHariKerja): ?>
                        <li>Bukan hari kerja sesuai jadwal kantor.</li>
                    <?php endif; ?>

                    <?php if($isHariLibur): ?>
                        <li>
                            Hari libur nasional:
                            <b><?php echo e($konfigurasi->hariLiburDetail()?->nama ?? 'Tanggal Merah'); ?></b>
                        </li>
                    <?php endif; ?>

                </ul>

            </div>
        <?php else: ?>
            
            <?php if($telatPending): ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 text-sm text-yellow-900 space-y-1">

                    <p class="font-semibold flex items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-exclamation-triangle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-yellow-600']); ?>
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
                        Presensi Masuk Menunggu Approval
                    </p>

                    <p>
                        Presensi masuk pukul <b><?php echo e($telatPending->jam_masuk); ?></b>, menunggu approval admin.
                    </p>
                    <p>
                        Alasan terlambat "<?php echo e($telatPending->alasan); ?>"
                    </p>
                    <?php if($adminWa && $telatPending): ?>
                        <?php
                            $pesan =
                                "Halo Admin

Saya ingin konfirmasi presensi telat saya.
Nama      : {$user->name}
Tanggal   : " .
                                \Carbon\Carbon::parse($telatPending->tanggal)->format('d-m-Y') .
                                "
Jam Masuk : {$telatPending->jam_masuk}

Alasan saya terlambar dikarenakan {$telatPending->alasan}
                          
Mohon bantuannya untuk approval
Terima kasih.";
                        ?>

                        <a href="https://wa.me/<?php echo e($adminWa); ?>?text=<?php echo e(urlencode($pesan)); ?>" target="_blank"
                            class="inline-flex items-center gap-2 text-green-600 hover:text-green-700 px-42 rounded-lg text-sm font-semibold w-fit">

                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chat-bubble-left-right'); ?>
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
                            Hubungi Admin via WhatsApp
                        </a>
                    <?php endif; ?>


                </div>
            <?php endif; ?>

            
            <div class="bg-white p-4 rounded-xl shadow flex min-h-[96px]">

                <div class="w-1/2 flex flex-col items-center justify-center border-r">
                    <p class="text-sm text-gray-500">Jam Masuk</p>
                    <p class="font-bold text-lg text-[#123B6E]">
                        <?php echo e($jamMasuk); ?>

                    </p>
                </div>

                <div class="w-1/2 flex flex-col items-center justify-center">
                    <p class="text-sm text-gray-500">Jam Keluar</p>
                    <p class="font-bold text-lg text-[#123B6E]">
                        <?php echo e($jamKeluar); ?>

                    </p>
                </div>

            </div>


            
            <div class="flex rounded-xl shadow overflow-hidden">

                <div class="flex-1 p-4 flex flex-col items-center justify-center text-center bg-[#123B6E]/10">
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="font-bold mt-1 text-[#123B6E]">
                        <?php if($presensiHariIni?->status): ?>
                            <?php echo e(ucfirst(str_replace('_', ' ', $presensiHariIni->status))); ?>

                        <?php else: ?>
                            Belum
                        <?php endif; ?>
                    </p>
                </div>

                <div class="flex-1 p-4 flex items-center justify-center bg-[#123B6E]/5">

                    <?php if(is_null($presensiHariIni)): ?>
                        
                        <a href="<?php echo e(route('user.presensi.create')); ?>"
                            class="flex items-center gap-1 bg-[#123B6E] hover:bg-[#0F2F57] text-white px-6 py-2 rounded-lg font-semibold">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-arrow-right-circle'); ?>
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
                            Input
                        </a>
                    <?php elseif(!is_null($presensiHariIni->jam_keluar)): ?>
                        
                        <div class="flex flex-col items-center gap-1 text-[#123B6E] font-semibold">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-check-circle'); ?>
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
                            <span class="text-sm">Selesai</span>
                        </div>
                    <?php elseif(!is_null($presensiHariIni->jam_masuk) && is_null($presensiHariIni->jam_keluar)): ?>
                        
                        <a href="<?php echo e(route('user.presensi.create')); ?>"
                            class="flex items-center gap-1 bg-[#123B6E] hover:bg-[#0F2F57] text-white px-4 py-2 rounded-lg font-semibold">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-clock'); ?>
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
                            Keluar
                        </a>
                    <?php else: ?>
                        
                        <div class="flex flex-col items-center gap-1 text-[#123B6E] font-semibold">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-check-circle'); ?>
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
                            <span class="text-sm">Selesai</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="bg-white p-4 rounded-xl shadow flex">
            <div class="w-1/2 flex flex-col items-center justify-center border-r">
                <p class="text-sm text-gray-500">Hadir</p>
                <p class="font-bold text-lg text-[#123B6E]">
                    <?php echo e($rekap->hadir ?? 0); ?>

                </p>
            </div>

            <div class="w-1/2 flex flex-col items-center justify-center">
                <p class="text-sm text-gray-500">Absen</p>
                <p class="font-bold text-lg text-red-600">
                    <?php echo e($rekap->alpha ?? 0); ?>

                </p>
            </div>

        </div>

        <div class="bg-white p-4 rounded-xl shadow border-l-4 border-[#123B6E]/40">

            
            <div class="flex flex-col gap-3 sm:hidden text-sm">

                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Status</span>
                    <span class="font-semibold text-[#123B6E]">
                        <?php echo e($user->profile?->status_magang ?? '-'); ?>

                    </span>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Periode</span>
                    <span class="font-semibold text-[#123B6E] text-right">
                        <?php echo e($user->profile?->tgl_masuk?->format('d-m-Y') ?? '-'); ?>

                        s/d
                        <?php echo e($user->profile?->tgl_keluar?->format('d-m-Y') ?? '-'); ?>

                    </span>
                </div>

            </div>

            
            <div class="hidden sm:flex gap-4 text-sm">

                <div class="flex-1 flex flex-col items-center">
                    <p class="text-gray-500">Status Magang</p>
                    <p class="font-bold text-[#123B6E] text-lg">
                        <?php echo e($user->profile?->status_magang ?? '-'); ?>

                    </p>
                </div>

                <div class="flex-1 flex flex-col items-center">
                    <p class="text-gray-500">Tanggal Mulai</p>
                    <p class="font-bold text-[#123B6E] text-lg">
                        <?php echo e($user->profile?->tgl_masuk?->format('d-m-Y') ?? '-'); ?>

                    </p>
                </div>

                <div class="flex-1 flex flex-col items-center">
                    <p class="text-gray-500">Tanggal Selesai</p>
                    <p class="font-bold text-[#123B6E] text-lg">
                        <?php echo e($user->profile?->tgl_keluar?->format('d-m-Y') ?? '-'); ?>

                    </p>
                </div>
            </div>
        </div>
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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/user/dashboard.blade.php ENDPATH**/ ?>