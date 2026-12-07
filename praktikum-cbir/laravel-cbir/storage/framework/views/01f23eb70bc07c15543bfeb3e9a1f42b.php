

<?php $__env->startSection('title', 'Cari Gambar'); ?>

<?php $__env->startSection('content'); ?>
    <h3>Cari Gambar Berdasarkan Gambar</h3>
    <p class="text-muted">Unggah sebuah gambar, sistem akan mencari gambar yang warnanya paling mirip di database.</p>

    <form action="<?php echo e(route('images.search')); ?>" method="POST" enctype="multipart/form-data"
          class="card card-body col-md-8">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Gambar Query</label>
            <input type="file" name="query_image" class="form-control" accept="image/*">
        </div>

        <div>
            <button type="submit" class="btn btn-success">Cari Gambar Mirip</button>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/search.blade.php ENDPATH**/ ?>