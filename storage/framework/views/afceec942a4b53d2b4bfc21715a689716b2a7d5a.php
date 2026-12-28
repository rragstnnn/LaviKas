<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i>Riwayat Kas Masuk (Rekap Pendapatan Harian)</h5>
        <a href="<?php echo e(route('kasmasuk.create')); ?>" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Rekap Pendapatan Harian
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No. Ref</th>
                        <th>Tanggal</th>
                        <th>Rincian per Layanan</th>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $dataKasMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kasMasuk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-3 fw-bold text-secondary"><?php echo e($kasMasuk->nomor_referensi); ?></td>
                            <td><?php echo e($kasMasuk->tanggal); ?></td>
                            <td class="small">
                                <?php $__empty_1 = true; $__currentLoopData = $kasMasuk->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div><?php echo e($detail->jenisLayanan->nama_layanan); ?>:
                                        Rp <?php echo e(number_format($detail->nominal, 0, ',', '.')); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($kasMasuk->keterangan); ?></td>
                            <td class="text-end fw-bold text-success">+ Rp <?php echo e(number_format($kasMasuk->jumlah, 2, ',', '.')); ?></td>
                            <td class="text-center pe-3">
                                <a href="<?php echo e(route('kasmasuk.edit', $kasMasuk->id)); ?>" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="<?php echo e(route('kasmasuk.destroy', $kasMasuk->id)); ?>" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus transaksi ini?')">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ProjectSia-main\resources\views/kasMasuk/index.blade.php ENDPATH**/ ?>