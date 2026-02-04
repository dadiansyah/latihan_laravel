

<?php $__env->startSection('title', 'Tambah Data Penulis'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalc2b8069b934cb0ee59c643127be2a339 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2b8069b934cb0ee59c643127be2a339 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.form-split','data' => ['formTitle' => 'Tambah Data Penulis','backUrl' => '/penulis','icon' => 'fa-solid fa-pen-nib','rightTitle' => 'Sistem Informasi Penulis','rightSubtitle' => 'Kelola data penulis secara modern, cepat, dan aman.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form-split'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['formTitle' => 'Tambah Data Penulis','backUrl' => '/penulis','icon' => 'fa-solid fa-pen-nib','rightTitle' => 'Sistem Informasi Penulis','rightSubtitle' => 'Kelola data penulis secara modern, cepat, dan aman.']); ?>

    <form action="/penulis/penulisstore" method="post">
        <?php echo e(csrf_field()); ?>


        <div class="form-group">
            <label>Nama Penulis</label>
            <input type="text" name="namapenulis" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nomor HP Penulis</label>
            <input type="text" name="hppenulis" class="form-control" required>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-floppy-disk"></i> Simpan Data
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
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/penulis/tambah.blade.php ENDPATH**/ ?>