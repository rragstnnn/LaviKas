@extends('layout.app')

@section('content')
    {{-- Halaman data master generik: dipakai untuk Jenis Layanan dan Kategori Pengeluaran --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route($prefix . '.store') }}" method="POST" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-8">
                    <label for="{{ $field }}" class="form-label fw-bold">Tambah {{ $label }}</label>
                    <input type="text" class="form-control" id="{{ $field }}" name="{{ $field }}"
                        value="{{ old($field) }}" maxlength="100" required>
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
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2"></i>Daftar {{ $label }}</h5>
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
                    @foreach ($items as $item)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td>{{ $item->$field }}</td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $item->id }}" title="Ubah">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route($prefix . '.destroy', $item->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal ubah data (satu per baris) --}}
    @foreach ($items as $item)
        <div class="modal fade" id="edit{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route($prefix . '.update', $item->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Ubah {{ $label }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="{{ $field }}"
                            value="{{ $item->$field }}" maxlength="100" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
