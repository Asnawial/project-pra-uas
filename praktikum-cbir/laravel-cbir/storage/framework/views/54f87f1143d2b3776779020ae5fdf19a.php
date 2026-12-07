

<?php $__env->startSection('title', 'Tambah Gambar'); ?>

<?php $__env->startSection('content'); ?>
    <h3>Tambah Gambar</h3>

    
    <form action="<?php echo e(route('images.store')); ?>" method="POST" enctype="multipart/form-data"
          class="card card-body col-md-8">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Nama Gambar</label>
            <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">File Gambar (jpg, jpeg, png - maks. 2 MB)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?php echo e(route('images.index')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/create.blade.php ENDPATH**/ ?>