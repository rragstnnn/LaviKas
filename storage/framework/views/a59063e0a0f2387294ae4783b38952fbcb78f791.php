<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Edit Rekap Pendapatan Harian</h1>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('kasmasuk.update', $kasMasuk->id)); ?>" method="POST">
                    <?php echo method_field('PUT'); ?>
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomor_referensi" class="form-label">No. Referensi</label>
                            <input type="text" class="form-control" id="nomor_referensi"
                                value="<?php echo e($kasMasuk->nomor_referensi); ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                value="<?php echo e(old('tanggal', $kasMasuk->tanggal)); ?>" required>
                        </div>
                    </div>

                    <label class="form-label fw-bold">Pendapatan per Jenis Layanan (dari catatan amplop)</label>
                    <?php $__currentLoopData = $jenisLayanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $layanan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="row mb-2 align-items-center">
                            <label for="nominal_<?php echo e($layanan->id); ?>" class="col-sm-4 col-form-label">
                                <?php echo e($layanan->nama_layanan); ?>

                            </label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" min="0" step="any" class="form-control input-nominal"
                                        id="nominal_<?php echo e($layanan->id); ?>" name="nominal[<?php echo e($layanan->id); ?>]"
                                        value="<?php echo e(old('nominal.' . $layanan->id, isset($nominalLama[$layanan->id]) ? (float) $nominalLama[$layanan->id] : '')); ?>"
                                        placeholder="0">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="row mb-3 mt-3 align-items-center border-top pt-3">
                        <label class="col-sm-4 col-form-label fw-bold">Total Pendapatan</label>
                        <div class="col-sm-8">
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control fw-bold" id="total" value="0" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?php echo e(old('keterangan', $kasMasuk->keterangan)); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?php echo e(route('kasmasuk.index')); ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        // Hitung total pendapatan otomatis dari semua nominal per layanan
        function hitungTotal() {
            var total = 0;
            document.querySelectorAll('.input-nominal').forEach(function(el) {
                total += parseFloat(el.value) || 0;
            });
            document.getElementById('total').value = total.toLocaleString('id-ID');
        }
        document.querySelectorAll('.input-nominal').forEach(function(el) {
            el.addEventListener('input', hitungTotal);
        });
        hitungTotal();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ProjectSia-main\resources\views/kasMasuk/edit.blade.php ENDPATH**/ ?>