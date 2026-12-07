

<?php $__env->startSection('title', 'Daftar Gambar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Gambar</h3>
        <div>
            <form action="<?php echo e(route('images.reindex')); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-secondary">Reindex Fitur</button>
            </form>
            <a href="<?php echo e(route('images.create')); ?>" class="btn btn-primary">+ Tambah Gambar</a>
        </div>
    </div>

    <table class="table table-bordered table-striped bg-white align-middle">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Status Fitur</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" width="100" class="rounded"></td>
                    <td><?php echo e($image->name); ?></td>
                    <td><?php echo e($image->description); ?></td>
                    <td>
                        <?php if($image->features): ?>
                            <span class="badge bg-success"><?php echo e(count($image->features)); ?> fitur</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Belum ada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('images.show', $image)); ?>" class="btn btn-info btnsm">Detail</a>
                        <a href="<?php echo e(route('images.edit', $image)); ?>" class="btn btn-warning btnsm">Edit</a>
                        <form action="<?php echo e(route('images.destroy', $image)); ?>" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center">Belum ada gambar.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/index.blade.php ENDPATH**/ ?>