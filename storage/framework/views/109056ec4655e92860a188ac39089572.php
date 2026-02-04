

<?php $__env->startSection('title', 'Tambah Detail Peminjaman'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalc2b8069b934cb0ee59c643127be2a339 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2b8069b934cb0ee59c643127be2a339 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-split','data' => ['formTitle' => 'Tambah Detail Pinjam','backUrl' => ''.e(route('pinjamdetail.index')).'','icon' => 'fa-solid fa-list-check','rightTitle' => 'Library Detail Management','rightSubtitle' => 'Tambahkan buku ke transaksi peminjaman dengan mudah.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-split'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['formTitle' => 'Tambah Detail Pinjam','backUrl' => ''.e(route('pinjamdetail.index')).'','icon' => 'fa-solid fa-list-check','rightTitle' => 'Library Detail Management','rightSubtitle' => 'Tambahkan buku ke transaksi peminjaman dengan mudah.']); ?>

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

    <form method="POST" action="<?php echo e(route('pinjamdetail.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label><i class="fa-solid fa-receipt"></i> Transaksi Peminjaman</label>
            <select name="idpinjam" class="form-control" required>
                <option value="">-- Pilih Transaksi --</option>
                <?php $__currentLoopData = $pinjam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->idpinjam); ?>" <?php echo e(old('idpinjam') == $item->idpinjam ? 'selected' : ''); ?>>
                        ID: <?php echo e($item->idpinjam); ?> - <?php echo e($item->siswa->nama ?? 'Unknown'); ?> (<?php echo e(\Carbon\Carbon::parse($item->tglpinjam)->format('d/m/Y')); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label><i class="fa-solid fa-book"></i> Pilih Buku</label>
            <select name="idbuku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item->idbuku); ?>" <?php echo e(old('idbuku') == $item->idbuku ? 'selected' : ''); ?>>
                        <?php echo e($item->kodebuku); ?> - <?php echo e($item->judul); ?> (Stok: <?php echo e($item->stok); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Detail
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
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/pinjamdetail/tambah.blade.php ENDPATH**/ ?>