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
        <span class="font-semibold text-[#0D1B2A]">Edit Profil</span>
     <?php $__env->endSlot(); ?>

    <?php if (isset($component)) { $__componentOriginal89a0ab30eb799a5cb909bca47f9344d2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal89a0ab30eb799a5cb909bca47f9344d2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-toast','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal89a0ab30eb799a5cb909bca47f9344d2)): ?>
<?php $attributes = $__attributesOriginal89a0ab30eb799a5cb909bca47f9344d2; ?>
<?php unset($__attributesOriginal89a0ab30eb799a5cb909bca47f9344d2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal89a0ab30eb799a5cb909bca47f9344d2)): ?>
<?php $component = $__componentOriginal89a0ab30eb799a5cb909bca47f9344d2; ?>
<?php unset($__componentOriginal89a0ab30eb799a5cb909bca47f9344d2); ?>
<?php endif; ?>
    <div x-data="{
        fotoPreview: '<?php echo e($user->foto ? asset('storage/' . $user->foto) : ''); ?>'
    }">
        <?php if (isset($component)) { $__componentOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal740c66ff9bbfcb19a96a45ba2fa42d64 = $attributes; } ?>
<?php $component = App\View\Components\Card::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Card::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'p-6 md:p-8 space-y-8']); ?>

            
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

            <form method="POST" action="<?php echo e(route('pembimbing.profile.update')); ?>" enctype="multipart/form-data"
                class="space-y-10">

                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <section class="flex flex-col items-center space-y-3">

                    <div class="relative">

                        <div
                            class="w-32 h-32 rounded-full overflow-hidden border-4 border-blue-100 shadow
                               bg-gray-100 flex items-center justify-center">

                            <?php
                                $foto = $user->foto;
                            ?>
                            <template x-if="fotoPreview">
                                <img :src="fotoPreview" class="w-full h-full object-cover">
                            </template>

                            <template x-if="!fotoPreview">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-user'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-12 h-12 text-gray-400']); ?>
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
                            </template>
                        </div>

                        <label
                            class="absolute bottom-1 right-1 bg-[#123B6E] hover:bg-[#0F325C]
                               text-white p-2 rounded-full cursor-pointer shadow transition">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-camera'); ?>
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

                            <input type="file" name="foto" class="hidden" accept="image/*"
                                @change="fotoPreview = URL.createObjectURL($event.target.files[0])">
                        </label>
                    </div>

                    <p class="text-sm text-gray-500">
                        Klik ikon kamera untuk mengganti foto
                    </p>
                </section>


                
                <section class="space-y-6">
                    <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700 border-b pb-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-identification'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-[#123B6E]']); ?>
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
                        Data Pribadi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap*</label>
                            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>"
                                placeholder="Contoh: User"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('name') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email*</label>
                            <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>"
                                placeholder="Contoh: user@email.com"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('email') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Kelamin*</label>
                            <select name="gender"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('gender') ? 'border-red-500' : 'border-gray-300'); ?>">
                                <option value="">-- Pilih --</option>
                                <option value="L" <?php echo e(old('gender', $user->gender) == 'L' ? 'selected' : ''); ?>>
                                    Laki-laki
                                </option>
                                <option value="P" <?php echo e(old('gender', $user->gender) == 'P' ? 'selected' : ''); ?>>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir"
                                value="<?php echo e(old('tgl_lahir', optional($user->tgl_lahir)->format('Y-m-d'))); ?>"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('tgl_lahir') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">No. HP</label>
                            <input type="text" name="no_hp" value="<?php echo e(old('no_hp', $user->no_hp)); ?>"
                                placeholder="Masukkan format angka"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('no_hp') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alamat</label>
                            <input type="text" name="alamat" value="<?php echo e(old('alamat', $user->alamat)); ?>"
                                placeholder="Contoh: Jl. Panglima Batur"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('alamat') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                    </div>
                </section>


                
                <section class="space-y-6">
                    <h3 class="flex items-center gap-2 font-semibold text-lg text-gray-700 border-b pb-2">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-briefcase'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-[#123B6E]']); ?>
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
                        Data Kepembimbingan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700">NIP</label>
                            <input type="text" name="nip"
                                value="<?php echo e(old('nip', optional($user->pembimbingProfile)->nip)); ?>"
                                placeholder="Contoh: 8207022D "
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('nip') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan*</label>
                            <input type="text" name="jabatan"
                                value="<?php echo e(old('jabatan', optional($user->pembimbingProfile)->jabatan ?? '')); ?>"
                                placeholder="Contoh: Staff"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('jabatan') ? 'border-red-500' : 'border-gray-300'); ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bidang*</label>
                            <select name="bidang_id"
                                class="mt-1 w-full rounded-lg px-3 py-2 border <?php echo e($errors->has('bidang_id') ? 'border-red-500' : 'border-gray-300'); ?>">
                                <option value="">-- Pilih Bidang --</option>
                                <?php $__currentLoopData = $bidangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bidang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bidang->id); ?>"
                                        <?php echo e(old('bidang_id', optional($user->pembimbingProfile)->bidang_id ?? '') == $bidang->id ? 'selected' : ''); ?>>
                                        <?php echo e($bidang->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                    </div>
                </section>


                
                <div class="flex justify-end gap-3 pt-6 border-t">
                    <?php if (isset($component)) { $__componentOriginal109b8580f126ec393f14abedafe0e4b7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal109b8580f126ec393f14abedafe0e4b7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button-link','data' => ['href' => ''.e(route('pembimbing.profile.index')).'','variant' => 'secondary']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('pembimbing.profile.index')).'','variant' => 'secondary']); ?>
                        Batal
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal109b8580f126ec393f14abedafe0e4b7)): ?>
<?php $attributes = $__attributesOriginal109b8580f126ec393f14abedafe0e4b7; ?>
<?php unset($__attributesOriginal109b8580f126ec393f14abedafe0e4b7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal109b8580f126ec393f14abedafe0e4b7)): ?>
<?php $component = $__componentOriginal109b8580f126ec393f14abedafe0e4b7; ?>
<?php unset($__componentOriginal109b8580f126ec393f14abedafe0e4b7); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald5f599ea2bb9ab3eb0cde645c20a5f68 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.user-button','data' => ['type' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit']); ?>
                        Simpan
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
<?php /**PATH /home/presma752/domains/presma.batuah.tech/laravel_app/resources/views/pembimbing/profile_edit.blade.php ENDPATH**/ ?>