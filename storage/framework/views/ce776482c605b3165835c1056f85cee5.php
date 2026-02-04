

<?php $__env->startSection('title', 'Detail Peminjaman - Perpustakaan'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-card','data' => ['title' => 'Detail Peminjaman Buku','subtitle' => 'Daftar Buku yang Dipinjam','icon' => 'fa-solid fa-list-check','addUrl' => ''.e(route('pinjamdetail.tambah')).'','addText' => 'Tambah Detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Detail Peminjaman Buku','subtitle' => 'Daftar Buku yang Dipinjam','icon' => 'fa-solid fa-list-check','addUrl' => ''.e(route('pinjamdetail.tambah')).'','addText' => 'Tambah Detail']); ?>
    
    <thead>
        <tr>
            <th style="width: 50px; text-align: center;">No</th>
            <th>ID Detail</th>
            <th>ID Pinjam</th>
            <th>Nama Siswa</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th style="text-align: center;">Stok Tersisa</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $pinjamdetail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="text-align: center;"><?php echo e($key + 1); ?></td>
            <td style="font-weight: 600; color: #134e4a;"><?php echo e($item->idpinjamdetail); ?></td>
            <td><?php echo e($item->idpinjam); ?></td>
            <td><?php echo e($item->pinjam->siswa->nama ?? '-'); ?></td>
            <td style="font-weight: 600; color: #0d9488;"><?php echo e($item->buku->kodebuku ?? '-'); ?></td>
            <td><?php echo e($item->buku->judul ?? '-'); ?></td>
            <td style="text-align: center;">
                <span class="badge-info"><?php echo e($item->buku->stok ?? 0); ?></span>
            </td>
            <td>
                <div class="action-group">
                    <a href="<?php echo e(route('pinjamdetail.edit', $item->idpinjamdetail)); ?>" class="btn-edit">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <form action="<?php echo e(route('pinjamdetail.destroy', $item->idpinjamdetail)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus detail peminjaman ini? Stok buku akan dikembalikan.')">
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
            <td colspan="8" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada detail peminjaman.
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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('extra-styles'); ?>
<style>
.badge-info {
    background: #dbeafe;
    color: #1e40af;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid #bfdbfe;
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
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/pinjamdetail/tampilpinjamdetail.blade.php ENDPATH**/ ?>