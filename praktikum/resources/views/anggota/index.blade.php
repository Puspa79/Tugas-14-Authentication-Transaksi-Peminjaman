<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Anggota') }}
        </h2>
    </x-slot>

    {{-- Pembungkus Container Bootstrap agar tampilan rapi di dalam Breeze --}}
    <div class="container py-5">
        
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-people"></i> Daftar Anggota
            </h1>
            <div>
                <a href="{{ route('anggota.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Anggota
                </a>
                <a href="{{ route('anggota.export') }}" class="btn btn-success fw-semibold shadow-sm me-2">
                    <i class="bi bi-file-excel me-1"></i> Export Excel
                </a>
            </div>
        </div>
         
        {{-- Statistik Anggota --}}
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-success bg-white shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Total Anggota</h6>
                                <h2 class="display-6 fw-bold text-success mb-0">{{ $totalAnggota }}</h2>
                            </div>
                            <i class="bi bi-people-fill text-success" style="font-size: 3rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-primary bg-white shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Anggota Aktif</h6>
                                <h2 class="display-6 fw-bold text-primary mb-0">{{ $anggotaAktif }}</h2>
                            </div>
                            <i class="bi bi-person-check-fill text-primary" style="font-size: 3rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-secondary bg-white shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Anggota Nonaktif</h6>
                                <h2 class="display-6 fw-bold text-secondary mb-0">{{ $anggotaNonaktif }}</h2>
                            </div>
                            <i class="bi bi-person-x-fill text-secondary" style="font-size: 3rem; opacity: 0.8;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         
        {{-- Form Advanced Search & Filter --}}
        <div class="card mb-4 border-light shadow-sm bg-light">
            <div class="card-body p-3 rounded">
                <form action="{{ route('anggota.search') }}" method="GET">
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="keyword" class="form-control" 
                                   value="{{ request('keyword') }}"
                                   placeholder="Cari nama, email, atau telepon...">
                        </div>
                        <div class="col-md-2">
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="Laki-laki" {{ request('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ request('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="pekerjaan" class="form-select">
                                <option value="">Semua Pekerjaan</option>
                                <option value="Mahasiswa" {{ request('pekerjaan') == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                <option value="Pegawai" {{ request('pekerjaan') == 'Pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="Wiraswasta" {{ request('pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-1">
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <a href="{{ route('anggota.index') }}" class="btn btn-secondary w-100 fw-semibold">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        {{-- Tabel Anggota --}}
        <div class="card shadow-sm border-0 rounded">
            <div class="card-body p-0 bg-white" style="overflow: hidden; border-radius: 0.5rem;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary text-white">
                            <tr>
                                <th class="py-3 px-3">No</th>
                                <th class="py-3">Kode</th>
                                <th class="py-3">Nama</th>
                                <th class="py-3">Email</th>
                                <th class="py-3">Telepon</th>
                                <th class="py-3">Jenis Kelamin</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggotas as $anggota)
                                <tr>
                                    <td class="px-3 fw-semibold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-mono">
                                            {{ $anggota->kode_anggota }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-gray-800">{{ $anggota->nama }}</div>
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="bi bi-envelope me-1"></i>{{ $anggota->email }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="bi bi-telephone me-1"></i>{{ $anggota->telepon }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($anggota->jenis_kelamin == 'Laki-laki')
                                            <i class="bi bi-gender-male text-primary me-1"></i>Laki-laki
                                        @else
                                            <i class="bi bi-gender-female text-danger me-1"></i>Perempuan
                                        @endif
                                    </td>
                                    <td>
                                        @if ($anggota->status == 'Aktif')
                                            <span class="badge bg-success px-2 py-1">
                                                <i class="bi bi-check-circle me-1"></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary px-2 py-1">
                                                <i class="bi bi-x-circle me-1"></i>Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="{{ route('anggota.show', $anggota->id) }}" class="btn btn-sm btn-info text-white" title="Detail Anggota">
                                                <i class="bi bi-eye-fill"></i> <span class="d-none d-md-inline">Lihat</span>
                                            </a>
                                            <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-sm btn-warning" title="Edit Anggota">
                                                <i class="bi bi-pencil-square"></i> <span class="d-none d-md-inline">Edit</span>
                                            </a>
                                            <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data anggota ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus Anggota" style="border-top-left-radius: 5; border-bottom-left-radius: 5;">
                                                    <i class="bi bi-trash3-fill"></i> <span class="d-none d-md-inline">Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                        Belum ada data anggota yang tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>