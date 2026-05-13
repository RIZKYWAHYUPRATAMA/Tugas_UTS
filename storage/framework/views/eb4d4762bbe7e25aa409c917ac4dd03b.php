

<?php $__env->startSection('content'); ?>

<h3>Detail Mahasiswa</h3>

<ul class="list-group">

    <li class="list-group-item">
        Nama : <?php echo e($mahasiswa->nama_lengkap); ?>

    </li>

    <li class="list-group-item">
        NIM : <?php echo e($mahasiswa->nim); ?>

    </li>

    <li class="list-group-item">
        Program Studi : <?php echo e($mahasiswa->program_studi); ?>

    </li>

    <li class="list-group-item">
        Angkatan : <?php echo e($mahasiswa->angkatan); ?>

    </li>

</ul>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\imamb\Herd\mahasiswa_app\resources\views/mahasiswa/show.blade.php ENDPATH**/ ?>