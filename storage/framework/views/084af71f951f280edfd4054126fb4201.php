

<?php $__env->startSection('title', 'Data Penerbit'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-card','data' => ['title' => 'www.agussuratna.net','subtitle' => 'Data Penerbit','icon' => 'fa-solid fa-building','addUrl' => '/penerbit/penerbittambah','addText' => 'Tambah Penerbit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'www.agussuratna.net','subtitle' => 'Data Penerbit','icon' => 'fa-solid fa-building','addUrl' => '/penerbit/penerbittambah','addText' => 'Tambah Penerbit']); ?>
    
    <thead>
        <tr>
            <th>Nama Penerbit</th>
            <th>Kota</th>
            <th>ISBN</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $datapenerbit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->namapenerbit); ?></td>
            <td><?php echo e($p->kota); ?></td>
            <td><?php echo e($p->isbn); ?></td>
            <td>
                <div class="action">
                    <a href="/penerbit/penerbitedit/<?php echo e($p->idpenerbit); ?>" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>

                    <a href="/penerbit/penerbithapus/<?php echo e($p->idpenerbit); ?>" 
                       class="btn-delete"
                       onclick="return confirm('⚠️ Apakah Anda yakin ingin menghapus data penerbit ini?')">
                       <i class="fa-solid fa-trash"></i> Hapus
                    </a>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="4" style="text-align: center; padding: 50px; color: #94a3b8;">
                <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                Belum ada data penerbit.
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
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/penerbit/penerbittampil.blade.php ENDPATH**/ ?>