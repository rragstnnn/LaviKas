<?php $__env->startSection('content'); ?>
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?php echo e(route($prefix . '.store')); ?>" method="POST" class="row g-2 align-items-end">
                <?php echo csrf_field(); ?>
                <div class="col-md-8">
                    <label for="<?php echo e($field); ?>" class="form-label fw-bold">Tambah <?php echo e($label); ?></label>
                    <input type="text" class="form-control" id="<?php echo e($field); ?>" name="<?php echo e($field); ?>"
                        value="<?php echo e(old($field)); ?>" maxlength="100" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i>Daftar <?php echo e($label); ?></h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 10%;">No.</th>
                        <th>Nama</th>
                        <th class="text-center pe-3" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-3"><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($item->$field); ?></td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal"
                                    data-bs-target="#edit<?php echo e($item->id); ?>" title="Ubah">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?php echo e(route($prefix . '.destroy', $item->id)); ?>" method="POST"
                                    class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="edit<?php echo e($item->id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="<?php echo e(route($prefix . '.update', $item->id)); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Ubah <?php echo e($label); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="<?php echo e($field); ?>"
                            value="<?php echo e($item->$field); ?>" maxlength="100" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ProjectSia-main\resources\views/master/index.blade.php ENDPATH**/ ?>