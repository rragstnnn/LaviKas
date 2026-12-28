<?php $__env->startSection('content'); ?>
    <!-- Filter periode + export -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body bg-white rounded-3">
            <form action="<?php echo e(route('laporan.index')); ?>" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="startDate" class="form-label fw-bold">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="startDate" name="start_date" value="<?php echo e($mulai); ?>">
                </div>
                <div class="col-md-3">
                    <label for="endDate" class="form-label fw-bold">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="endDate" name="end_date" value="<?php echo e($akhir); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="<?php echo e(route('laporan.export', ['start_date' => $mulai, 'end_date' => $akhir])); ?>"
                        class="btn btn-success">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="h4 fw-bold text-success mb-0">Rp <?php echo e(number_format($totalPendapatan, 0, ',', '.')); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Pengeluaran</div>
                    <div class="h4 fw-bold text-danger mb-0">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small"><?php echo e($labaRugi >= 0 ? 'Laba' : 'Rugi'); ?></div>
                    <div class="h4 fw-bold mb-0 <?php echo e($labaRugi >= 0 ? 'text-success' : 'text-danger'); ?>">
                        Rp <?php echo e(number_format(abs($labaRugi), 0, ',', '.')); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pendapatan per jenis layanan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-camera me-2"></i>Pendapatan per Jenis Layanan</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 no-datatable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Jenis Layanan</th>
                                <th class="text-end">Total</th>
                                <th class="text-end pe-3">Porsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $perLayanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3"><?php echo e($row->nama_layanan); ?></td>
                                    <td class="text-end">Rp <?php echo e(number_format($row->total, 0, ',', '.')); ?></td>
                                    <td class="text-end pe-3">
                                        <?php echo e($totalPendapatan > 0 ? round(($row->total / $totalPendapatan) * 100, 1) : 0); ?>%
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data pada periode ini.</td>
                                </tr>
                            <?php endif; ?>
                            <?php if($tanpaRincian > 0): ?>
                                <tr>
                                    <td class="ps-3 text-muted">Tanpa rincian layanan</td>
                                    <td class="text-end">Rp <?php echo e(number_format($tanpaRincian, 0, ',', '.')); ?></td>
                                    <td class="text-end pe-3">
                                        <?php echo e($totalPendapatan > 0 ? round(($tanpaRincian / $totalPendapatan) * 100, 1) : 0); ?>%
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td class="ps-3">Total</td>
                                <td class="text-end">Rp <?php echo e(number_format($totalPendapatan, 0, ',', '.')); ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pengeluaran per kategori -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-tags me-2"></i>Pengeluaran per Kategori</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 no-datatable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kategori</th>
                                <th class="text-end">Total</th>
                                <th class="text-end pe-3">Porsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $perKategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-3"><?php echo e($row->nama_kategori); ?></td>
                                    <td class="text-end">Rp <?php echo e(number_format($row->total, 0, ',', '.')); ?></td>
                                    <td class="text-end pe-3">
                                        <?php echo e($totalPengeluaran > 0 ? round(($row->total / $totalPengeluaran) * 100, 1) : 0); ?>%
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada data pada periode ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td class="ps-3">Total</td>
                                <td class="text-end">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ProjectSia-main\resources\views/laporan/index.blade.php ENDPATH**/ ?>