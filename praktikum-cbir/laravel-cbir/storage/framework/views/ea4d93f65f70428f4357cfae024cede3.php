

<?php $__env->startSection('title', 'Edit Gambar'); ?>

<?php $__env->startSection('content'); ?>
    <h3>Edit Gambar</h3>

    <form action="<?php echo e(route('images.update', $image)); ?>" method="POST" enctype="multipart/form-data"
          class="card card-body col-md-8">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label class="form-label">Nama Gambar</label>
            <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $image->name)); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $image->description)); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label><br>
            <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" width="200" class="rounded mb-2">
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="<?php echo e(route('images.index')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tugas Kampus Sem 5\Basis Data Multimedia\praktikum-cbir\laravel-cbir\resources\views/images/edit.blade.php ENDPATH**/ ?>