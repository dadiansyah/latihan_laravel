

<?php $__env->startSection('title', 'Data Buku - Perpustakaan'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-card','data' => ['title' => 'Sistem Perpustakaan','subtitle' => 'Manajemen Inventaris Data Buku','icon' => 'fa-solid fa-book-bookmark','addUrl' => ''.e(route('buku.tambah')).'','addText' => 'Tambah Buku']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Sistem Perpustakaan','subtitle' => 'Manajemen Inventaris Data Buku','icon' => 'fa-solid fa-book-bookmark','addUrl' => ''.e(route('buku.tambah')).'','addText' => 'Tambah Buku']); ?>
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>Kode</th>
            <th>Judul Buku</th>
            <th style="text-align: center;">Stok</th>
            <th>Penerbit</th>
            <th>Penulis</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $buku; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="text-align: center;"><?php echo e($key + 1); ?></td>
            <td style="font-weight: 600; color: #1e40af;"><?php echo e($item->kodebuku); ?></td>
            <td><?php echo e($item->judul); ?></td>
            <td style="text-align: center;">
                <span class="badge-stok"><?php echo e($item->stok); ?></span>
            </td>
            <td><?php echo e($item->penerbit->namapenerbit ?? '-'); ?></td>
            <td><?php echo e($item->penulis->namapenulis ?? '-'); ?></td>
            <td>
                <div class="action-group">
                    <a href="<?php echo e(route('buku.edit', $item->idbuku)); ?>" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="<?php echo e(route('buku.destroy', $item->idbuku)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-delete">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="7" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data buku.
            </td>
        </tr>
        <?php endif; ?>
    </tbody>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8)): ?>
<?php $attributes = $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8; ?>
<?php unset($__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal00be98f2cda19e6dc66afc21b5371ed8)): ?>
<?php $component = $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8; ?>
<?php unset($__componentOriginal00be98f2cda19e6dc66afc21b5371ed8); ?>
<?php endif; ?>

<?php if(session()->has('success')): ?>
<?php $__env->startPush('scripts'); ?>
<script>
    // Auto hide success message after 5 seconds
    setTimeout(function() {
        const alert = document.querySelector('.alert-success');
        if(alert) {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }
    }, 5000);
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('extra-styles'); ?>
<style>
.badge-stok {
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    font-weight: 500;
}

.action-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/buku/tampilbuku.blade.php ENDPATH**/ ?>