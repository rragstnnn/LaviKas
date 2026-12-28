<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Tambah Kas Keluar</h1>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('kaskeluar.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="nomor_referensi" class="form-label">No. Referensi</label>
                        <input type="text" class="form-control" id="nomor_referensi" name="nomor_referensi"
                            value="<?php echo e($kodeReferensi ?? ''); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>"
                            name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori_pengeluaran_id" class="form-label">Kategori Pengeluaran</label>
                        <select class="form-select" id="kategori_pengeluaran_id" name="kategori_pengeluaran_id" required>
                            <option value="">-- Pilih kategori --</option>
                            <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($kategori->id); ?>"
                                    <?php echo e(old('kategori_pengeluaran_id') == $kategori->id ? 'selected' : ''); ?>>
                                    <?php echo e($kategori->nama_kategori); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?php echo e(old('jumlah')); ?>"
                            min="0" step="any" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo e(old('keterangan')); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?php echo e(route('kaskeluar.index')); ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ProjectSia-main\resources\views/kasKeluar/create.blade.php ENDPATH**/ ?>