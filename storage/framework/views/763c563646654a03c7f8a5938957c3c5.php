

<?php $__env->startSection('title', 'Tambah Buku Baru'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalc2b8069b934cb0ee59c643127be2a339 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2b8069b934cb0ee59c643127be2a339 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-split','data' => ['formTitle' => 'Tambah Data Buku','backUrl' => ''.e(route('buku.index')).'','icon' => 'fa-solid fa-book','rightTitle' => 'Sistem Manajemen Perpustakaan Digital','rightSubtitle' => 'Kelola inventaris buku dengan mudah, cepat, dan efisien.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-split'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['formTitle' => 'Tambah Data Buku','backUrl' => ''.e(route('buku.index')).'','icon' => 'fa-solid fa-book','rightTitle' => 'Sistem Manajemen Perpustakaan Digital','rightSubtitle' => 'Kelola inventaris buku dengan mudah, cepat, dan efisien.']); ?>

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

    <form method="POST" action="<?php echo e(route('buku.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label><i class="fa-solid fa-barcode"></i> Kode Buku</label>
            <input 
                type="text" 
                name="kodebuku" 
                class="form-control" 
                placeholder="Contoh: BK-001"
                value="<?php echo e(old('kodebuku')); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book-open"></i> Judul Buku</label>
            <input 
                type="text" 
                name="judul" 
                class="form-control" 
                placeholder="Masukkan judul buku"
                value="<?php echo e(old('judul')); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-boxes-stacked"></i> Stok</label>
            <input 
                type="number" 
                name="stok" 
                class="form-control" 
                placeholder="Jumlah stok"
                min="0"
                value="<?php echo e(old('stok')); ?>"
                required
            >
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-building"></i> Penerbit</label>
            <select name="idpenerbit" class="form-control" required>
                <option value="">-- Pilih Penerbit --</option>
                <?php $__currentLoopData = $penerbit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->idpenerbit); ?>" <?php echo e(old('idpenerbit') == $item->idpenerbit ? 'selected' : ''); ?>>
                        <?php echo e($item->namapenerbit); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-pen-nib"></i> Penulis</label>
            <select name="idpenulis" class="form-control" required>
                <option value="">-- Pilih Penulis --</option>
                <?php $__currentLoopData = $penulis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->idpenulis); ?>" <?php echo e(old('idpenulis') == $item->idpenulis ? 'selected' : ''); ?>>
                        <?php echo e($item->namapenulis); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Buku
        </button>
    </form>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2b8069b934cb0ee59c643127be2a339)): ?>
<?php $attributes = $__attributesOriginalc2b8069b934cb0ee59c643127be2a339; ?>
<?php unset($__attributesOriginalc2b8069b934cb0ee59c643127be2a339); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2b8069b934cb0ee59c643127be2a339)): ?>
<?php $component = $__componentOriginalc2b8069b934cb0ee59c643127be2a339; ?>
<?php unset($__componentOriginalc2b8069b934cb0ee59c643127be2a339); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('extra-styles'); ?>
<style>
.form-control {
    font-family: 'Poppins', sans-serif;
}

.form-control[readonly] {
    background: #f3f4f6;
    cursor: not-allowed;
}

select.form-control {
    cursor: pointer;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/buku/tambah.blade.php ENDPATH**/ ?>