@extends('layout.app')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Edit Rekap Pendapatan Harian</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('kasmasuk.update', $kasMasuk->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomor_referensi" class="form-label">No. Referensi</label>
                            <input type="text" class="form-control" id="nomor_referensi"
                                value="{{ $kasMasuk->nomor_referensi }}" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                value="{{ old('tanggal', $kasMasuk->tanggal) }}" required>
                        </div>
                    </div>

                    <label class="form-label fw-bold">Pendapatan per Jenis Layanan (dari catatan amplop)</label>
                    @foreach ($jenisLayanans as $layanan)
                        <div class="row mb-2 align-items-center">
                            <label for="nominal_{{ $layanan->id }}" class="col-sm-4 col-form-label">
                                {{ $layanan->nama_layanan }}
                            </label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" min="0" step="any" class="form-control input-nominal"
                                        id="nominal_{{ $layanan->id }}" name="nominal[{{ $layanan->id }}]"
                                        value="{{ old('nominal.' . $layanan->id, isset($nominalLama[$layanan->id]) ? (float) $nominalLama[$layanan->id] : '') }}"
                                        placeholder="0">
                                </div>
                            </div>
                        </div>
                    @endforeach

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
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kasMasuk->keterangan) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kasmasuk.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
@endpush
