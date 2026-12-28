@extends('layout.app')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1 class="h4 mb-0">Edit Kas Keluar</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('kaskeluar.update', $kasKeluar->id) }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="mb-3">
                        <label for="nomor_referensi" class="form-label">No. Referensi</label>
                        <input type="text" class="form-control" id="nomor_referensi" name="nomor_referensi"
                            value="{{ $kasKeluar->nomor_referensi }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal"
                            value="{{ old('tanggal', $kasKeluar->tanggal) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori_pengeluaran_id" class="form-label">Kategori Pengeluaran</label>
                        <select class="form-select" id="kategori_pengeluaran_id" name="kategori_pengeluaran_id" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ old('kategori_pengeluaran_id', $kasKeluar->kategori_pengeluaran_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah"
                            value="{{ old('jumlah', (float) $kasKeluar->jumlah) }}" min="0" step="any" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kasKeluar->keterangan) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kaskeluar.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
@endsection
