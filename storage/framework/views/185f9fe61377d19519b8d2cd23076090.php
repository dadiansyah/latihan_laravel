

<?php $__env->startSection('title', 'Data Peminjaman - Perpustakaan'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-card','data' => ['title' => 'Data Peminjaman Buku','subtitle' => 'Manajemen Transaksi Peminjaman','icon' => 'fa-solid fa-handshake','addUrl' => ''.e(route('pinjam.tambah')).'','addText' => 'Tambah Peminjaman']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Data Peminjaman Buku','subtitle' => 'Manajemen Transaksi Peminjaman','icon' => 'fa-solid fa-handshake','addUrl' => ''.e(route('pinjam.tambah')).'','addText' => 'Tambah Peminjaman']); ?>
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>ID Pinjam</th>
            <th>Nama Siswa</th>
            <th>Nama Petugas</th>
            <th style="text-align: center;">Tanggal Pinjam</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $pinjam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="text-align: center;"><?php echo e($key + 1); ?></td>
            <td style="font-weight: 600; color: #0f172a;"><?php echo e($item->idpinjam); ?></td>
            <td><?php echo e($item->siswa->nama ?? '-'); ?></td>
            <td><?php echo e($item->petugas->namapetugas ?? '-'); ?></td>
            <td style="text-align: center;">
                <span class="badge-date">
                    <i class="fa-solid fa-calendar-days"></i>
                    <?php echo e(\Carbon\Carbon::parse($item->waktu_pinjam)->format('d/m/Y H:i')); ?>

                </span>
            </td>
            <td>
                <div class="action-group">
                    <a href="<?php echo e(route('pinjam.edit', $item->idpinjam)); ?>" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="<?php echo e(route('pinjam.destroy', $item->idpinjam)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?')">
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
            <td colspan="6" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data peminjaman.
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
<script>
    setTimeout(function() {
        const alert = document.querySelector('.alert-success');
        if(alert) alert.style.display = 'none';
    }, 5000);
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('extra-styles'); ?>
<style>
.badge-date {
    background: #f1f5f9;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    font-weight: 500;
    font-size: 13px;
}

.action-group {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/pinjam/tampilpinjam.blade.php ENDPATH**/ ?>