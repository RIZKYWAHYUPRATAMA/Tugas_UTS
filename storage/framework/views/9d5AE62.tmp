

<?php $__env->startSection('content'); ?>

<a href="<?php echo e(route('mahasiswa.create')); ?>" class="btn btn-primary mb-3">
    Tambah Mahasiswa
</a>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Prodi</th>
        <th>Angkatan</th>
        <th>Aksi</th>
    </tr>

    <?php $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <tr>
        <td><?php echo e($loop->iteration); ?></td>
        <td><?php echo e($item->nama_lengkap); ?></td>
        <td><?php echo e($item->nim); ?></td>
        <td><?php echo e($item->program_studi); ?></td>
        <td><?php echo e($item->angkatan); ?></td>

        <td>

            <a href="<?php echo e(route('mahasiswa.show', $item->id)); ?>"
                class="btn btn-info btn-sm">
                Detail
            </a>

            <a href="<?php echo e(route('mahasiswa.edit', $item->id)); ?>"
                class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="<?php echo e(route('mahasiswa.destroy', $item->id)); ?>"
                method="POST"
                style="display:inline-block;">

                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\imamb\Herd\mahasiswa_app\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>