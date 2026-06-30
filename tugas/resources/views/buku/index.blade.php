<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Buku') }}
        </h2>
    </x-slot>

    {{-- Pembungkus Container Utama --}}
    <div class="container py-5">
        
        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">
                <i class="bi bi-book me-2"></i>Daftar Koleksi Buku
            </h1>
            <div>
                <a href="{{ route('buku.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                </a>
                <a href="{{ route('buku.export') }}" class="btn btn-success fw-semibold shadow-sm ms-2">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export CSV
                </a>
            </div>
        </div>

        {{-- Widget Statistik Ringkas --}}
        <div class="row mb-4 text-center">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-0 shadow-sm bg-white rounded-3">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Total Buku</div>
                        <div class="h2 fw-bold text-dark mb-0">{{ $totalBuku ?? 1 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="card border-0 shadow-sm bg-white rounded-3">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Buku Tersedia</div>
                        <div class="h2 fw-bold text-success mb-0">{{ $bukuTersedia ?? 1 }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-white rounded-3">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-bold mb-1">Buku Habis</div>
                        <div class="h2 fw-bold text-danger mb-0">{{ $bukuHabis ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Pencarian & Filter Kategori --}}
        <div class="card border-0 shadow-sm mb-4 bg-light rounded-3">
            <div class="card-body p-4">
                <form action="{{ route('buku.index') }}" method="GET" class="mb-3">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="keyword" class="form-control" 
                                   value="{{ request('keyword') }}" 
                                   placeholder="Cari Judul, Pengarang, atau Penerbit...">
                        </div>
                        <div class="col-md-3">
                            <select name="tahun" class="form-select">
                                <option value="">-- Pilih Tahun --</option>
                                @for ($year = date('Y'); $year >= 2000; $year--)
                                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">-- Status --</option>
                                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Habis</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Filter Tag Kategori --}}
                <div class="d-flex align-items-center flex-wrap gap-2 pt-2 border-top">
                    <span class="text-muted small fw-bold me-2">Filter Kategori:</span>
                    <a href="{{ route('buku.index') }}" class="btn btn-sm {{ !request('kategori') ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill px-3">Semua</a>
                    
                    @php
                        $warnaFilter = [
                            'Programming' => 'primary',
                            'Database' => 'success',
                            'Web Design' => 'info',
                            'Networking' => 'warning',
                            'Data Science' => 'danger',
                        ];
                    @endphp

                    @foreach(['Programming', 'Database', 'Web Design', 'Networking', 'Data Science'] as $kat)
                        <a href="{{ route('buku.index', ['kategori' => $kat]) }}" 
                        class="btn btn-sm {{ request('kategori') == $kat ? 'btn-' . $warnaFilter[$kat] : 'btn-outline-' . $warnaFilter[$kat] }} rounded-pill px-3">
                        {{ $kat }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Daftar Buku dalam Bentuk List Modern / Tabel Bersih --}}
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-body p-0 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary text-white">
                            <tr>
                                <th class="py-3 px-4" style="width: 5%">No</th>
                                <th class="py-3" style="width: 15%">Sampul / Kode</th>
                                <th class="py-3" style="width: 45%">Informasi Buku</th>
                                <th class="py-3 text-end" style="width: 15%">Harga & Stok</th>
                                <th class="py-3 text-center" style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bukus ?? [] as $buku)
                                <tr>
                                    <td class="px-4 fw-semibold text-muted">{{ $loop->iteration }}<td>
                                    <div class="mb-1">
                                        <span class="badge bg-light text-dark border font-mono px-2 py-1 small">
                                            {{ $buku->kode_buku ?? 'BK-PROG-2026' }}
                                        </span>
                                    </div>
                                    @php
                                        $warnaKategori = match($buku->kategori) {
                                            'Programming' => 'bg-primary',
                                            'Database' => 'bg-success',
                                            'Web Design' => 'bg-info',
                                            'Networking' => 'bg-warning text-dark',
                                            'Data Science' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $warnaKategori }} text-white rounded-pill px-2 small-text" style="font-size: 0.75rem;">
                                        {{ $buku->kategori ?? 'Programming' }}
                                    </span>
                                </td>
                                    <td>
                                        <h5 class="fw-bold text-gray-800 mb-1" style="font-size: 1.05rem;">{{ $buku->judul ?? 'PostgreSQL Advanced' }}</h5>
                                        <div class="text-muted small">
                                            <span class="me-2"><i class="bi bi-person me-1"></i>{{ $buku->pengarang ?? 'Ahmad Yani' }}</span>
                                            <span class="me-2">|</span>
                                            <span class="me-2"><i class="bi bi-building me-1"></i>{{ $buku->penerbit ?? 'Graha Ilmu' }}</span>
                                            <span class="me-2">|</span>
                                            <span><i class="bi bi-calendar-event me-1"></i>{{ $buku->tahun_terbit ?? '2026' }}</span>
                                        </div>
                                        <div class="mt-1">
                                            <small class="text-muted bg-light px-2 py-0.5 rounded border border-light" style="font-size: 0.75rem;">
                                                ISBN: {{ $buku->isbn ?? '978-602-1234-56-1' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="fw-bold text-primary mb-1">Rp {{ number_format($buku->harga ?? 170000, 0, ',', '.') }}</div>
                                        @if(($buku->stok ?? 20) > 0)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2">
                                                Tersedia ({{ $buku->stok ?? 20 }})
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-info text-white" title="Detail Buku">
                                                <i class="bi bi-eye-fill"></i> <span class="d-none d-md-inline">Lihat</span>
                                            </a>
                                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning" title="Edit Buku">
                                                <i class="bi bi-pencil-square"></i> <span class="d-none d-md-inline">Edit</span>
                                            </a>
                                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data buku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus Buku" style="border-top-left-radius: 5; border-bottom-left-radius: 5;">
                                                    <i class="bi bi-trash3-fill"></i> <span class="d-none d-md-inline">Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-journal-x display-4 d-block mb-2 text-secondary"></i>
                                        Tidak ada data buku yang sesuai dengan filter.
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