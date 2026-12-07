

<?php $__env->startSection('title', 'Detail Gambar'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card col-md-8">
        <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" class="card-img-top">
        <div class="card-body">
            <h4 class="card-title"><?php echo e($image->name); ?></h4>
            <p class="card-text"><?php echo e($image->description); ?></p>
            <p class="text-muted small">Lokasi file: storage/<?php echo e($image->image_path); ?></p>

            <?php if($image->features): ?>
                <p><strong>Jumlah fitur:</strong> <?php echo e(count($image->features)); ?></p>
                <p><strong>10 fitur pertama:</strong></p>
                <code><?php echo e(implode(', ', array_slice($image->features, 0, 10))); ?> ...</code>
            <?php else: ?>
                <p class="text-danger">Fitur belum diekstrak. Klik "Reindex Fitur" di halaman daftar.</p>
            <?php endif; ?>

            <div class="mt-3">
                <a href="<?php echo e(route('images.index')); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/show.blade.php ENDPATH**/ ?>