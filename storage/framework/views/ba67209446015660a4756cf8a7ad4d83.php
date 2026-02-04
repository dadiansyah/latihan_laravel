

<?php $__env->startSection('title', 'Edit Peminjaman'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal8e3939701bc9c667d1f9e91d04821cb7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e3939701bc9c667d1f9e91d04821cb7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-card','data' => ['title' => 'Edit Data Peminjaman','icon' => 'fa-solid fa-pen-to-square','backUrl' => ''.e(route('pinjam.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Edit Data Peminjaman','icon' => 'fa-solid fa-pen-to-square','backUrl' => ''.e(route('pinjam.index')).'']); ?>

    <?php if($errors->any()): ?>
    <div class="alert alert-danger" style="margin-bottom: 20px; padding: 15px; background: #fee; border-left: 4px solid #dc2626; border-radius: 8px; color: #991b1b;">
        <strong><i class="fa-solid fa-triangle-exclamation"></i> Oops!</strong> Ada kesalahan:
        <ul style="margin: 10px 0 0 20px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('pinjam.update', $pinjam->idpinjam)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-group">
            <label><i class="fa-solid fa-user-graduate"></i> Nama Siswa</label>
            <select name="id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->id); ?>" <?php echo e(old('id', $pinjam->id) == $item->id ? 'selected' : ''); ?>>
                        <?php echo e($item->nama); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-user-tie"></i> Nama Petugas</label>
            <select name="idpetugas" class="form-control" required>
                <option value="">-- Pilih Petugas --</option>
                <?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->idpetugas); ?>" <?php echo e(old('idpetugas', $pinjam->idpetugas) == $item->idpetugas ? 'selected' : ''); ?>>
                        <?php echo e($item->namapetugas); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-calendar-days"></i> Tanggal Pinjam</label>
            <input 
                type="datetime-local" 
                name="waktu_pinjam" 
                class="form-control" 
                value="<?php echo e(old('waktu_pinjam', \Carbon\Carbon::parse($pinjam->waktu_pinjam)->format('Y-m-d\TH:i'))); ?>"
                required
            >
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-check icon"></i> Update Peminjaman
        </button>
    </form>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e3939701bc9c667d1f9e91d04821cb7)): ?>
<?php $attributes = $__attributesOriginal8e3939701bc9c667d1f9e91d04821cb7; ?>
<?php unset($__attributesOriginal8e3939701bc9c667d1f9e91d04821cb7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e3939701bc9c667d1f9e91d04821cb7)): ?>
<?php $component = $__componentOriginal8e3939701bc9c667d1f9e91d04821cb7; ?>
<?php unset($__componentOriginal8e3939701bc9c667d1f9e91d04821cb7); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/pinjam/edit.blade.php ENDPATH**/ ?>