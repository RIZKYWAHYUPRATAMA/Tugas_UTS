

<?php $__env->startSection('content'); ?>

<h3>Tambah Mahasiswa</h3>

<form action="<?php echo e(route('mahasiswa.store')); ?>" method="POST">

    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="form-control">
    </div>

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control">
    </div>

    <div class="mb-3">
        <label>Program Studi</label>
        <input type="text" name="program_studi" class="form-control">
    </div>

    <div class="mb-3">
        <label>Angkatan</label>
        <input type="number" name="angkatan" class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\imamb\Herd\mahasiswa_app\resources\views/mahasiswa/create.blade.php ENDPATH**/ ?>