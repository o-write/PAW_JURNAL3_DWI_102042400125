

<?php $__env->startSection('title', 'Profil Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10"> 
            <div class="card shadow-sm">
                
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 py-2">Data Profil Mahasiswa</h5>
                </div>

                <div class="card-body p-4">
                    
                    <div class="mb-4 text-start"> 
                        <img src="<?php echo e($mahasiswa->foto); ?>" 
                             alt="Foto Profil" 
                             class="rounded-circle img-thumbnail" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th class="bg-light fw-bold" width="25%">Nama</th>
                                    <td><?php echo e($mahasiswa->nama); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">NIM</th>
                                    <td><?php echo e($mahasiswa->nim); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Email</th>
                                    <td><?php echo e($mahasiswa->email); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Jurusan</th>
                                    <td><?php echo e($mahasiswa->jurusan); ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Fakultas</th>
                                    <td><?php echo e($mahasiswa->fakultas); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary">Kembali ke Dashboard</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\JURNAL_MODUL3_REG\resources\views/profil.blade.php ENDPATH**/ ?>