

<?php $__env->startSection('title', 'Data Siswa - Sistem Akademik'); ?>

<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginal00be98f2cda19e6dc66afc21b5371ed8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00be98f2cda19e6dc66afc21b5371ed8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table-card','data' => ['title' => 'Sistem Akademik','subtitle' => 'Manajemen Data Siswa','icon' => 'fa-solid fa-school','addUrl' => '/siswa/tambah','addText' => 'Tambah Siswa']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Sistem Akademik','subtitle' => 'Manajemen Data Siswa','icon' => 'fa-solid fa-school','addUrl' => '/siswa/tambah','addText' => 'Tambah Siswa']); ?>
    
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>HP</th>
        <th>Aksi</th>
    </tr>

    <?php $__currentLoopData = $datasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($loop->iteration); ?></td>
        <td><?php echo e($s->nis); ?></td>
        <td><?php echo e($s->nama); ?></td>
        <td><?php echo e($s->kelas); ?></td>
        <td title="<?php echo e($s->alamat); ?>"><?php echo e($s->alamat); ?></td>
        <td><?php echo e($s->hp); ?></td>

        <td>
            <div class="action">
                <a href="/siswa/edit/<?php echo e($s->id); ?>" class="btn-edit">
                    <i class="fa-solid fa-pen"></i> Edit
                </a>

                <a href="/siswa/hapus/<?php echo e($s->id); ?>"
                   class="btn-delete"
                   onclick="return confirmDelete()">
                    <i class="fa-solid fa-trash"></i> Hapus
                </a>
            </div>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/siswa/index.blade.php ENDPATH**/ ?>