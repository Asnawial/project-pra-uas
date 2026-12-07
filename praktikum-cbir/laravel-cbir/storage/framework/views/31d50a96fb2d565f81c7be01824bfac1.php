

<?php $__env->startSection('title', 'Hasil Pencarian'); ?>

<?php $__env->startSection('content'); ?>
    <h3>Hasil Pencarian</h3>

    <div class="card card-body mb-4 col-md-4">
        <p class="mb-2"><strong>Gambar query:</strong></p>
        <img src="<?php echo e($queryPreview); ?>" class="img-fluid rounded">
    </div>

    <a href="<?php echo e(route('images.search.form')); ?>" class="btn btn-success mb-3">Cari Lagi</a>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="<?php echo e(asset('storage/' . $result['image']->image_path)); ?>" class="card-img-top">
                    <div class="card-body">
                        <h6>#<?php echo e($loop->iteration); ?> - <?php echo e($result['image']->name); ?></h6>
                        <p class="mb-1">Skor: <strong><?php echo e(number_format($result['score'] * 100, 2)); ?>%</strong></p>
                        <span class="badge bg-primary"><?php echo e($result['label']); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Tidak ada gambar di database yang sudah memiliki fitur. Tambahkan gambar terlebih dahulu.</p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/results.blade.php ENDPATH**/ ?>