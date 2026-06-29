<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Transaksi') }}
        </h2>
    </x-slot>

    {{-- Pembungkus Container Bootstrap agar tampilan rapi di dalam Breeze --}}
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-arrow-left-right"></i>
                Daftar Transaksi Peminjaman
            </h1>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Pinjam Buku
            </a>
        </div>
         
        {{-- Statistik --}}
        <div class="row mb-4 g-3">
            <div class="col-md-4">
                <div class="card border-primary shadow-sm bg-white">
                    <div class="card-body">
                        <h6 class="text-muted small text-uppercase">Total Transaksi</h6>
                        <h2 class="mb-0 font-weight-bold text-primary">{{ $transaksis->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning shadow-sm bg-white">
                    <div class="card-body">
                        <h6 class="text-muted small text-uppercase">Sedang Dipinjam</h6>
                        <h2 class="mb-0 font-weight-bold text-warning">{{ $transaksis->where('status', 'Dipinjam')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-success shadow-sm bg-white">
                    <div class="card-body">
                        <h6 class="text-muted small text-uppercase">Sudah Dikembalikan</h6>
                        <h2 class="mb-0 font-weight-bold text-success">{{ $transaksis->where('status', 'Dikembalikan')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
         
        {{-- Tabel Transaksi --}}
        <div class="card shadow-sm border-0">
            <div class="card-body bg-white p-4 rounded">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $transaksi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ $transaksi->kode_transaksi }}</code></td>
                                <td>{{ $transaksi->anggota->nama }}</td>
                                <td>{{ $transaksi->buku->judul }}</td>
                                <td>{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                <td>{{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
                                <td>
                                    @if($transaksi->status == 'Dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('transaksi.show', $transaksi->id) }}" 
                                       class="btn btn-sm btn-info text-white" title="Detail Transaksi">
                                        <i class="bi bi-file-earmark-text-fill"></i><span class="d-none d-md-inline">Lihat</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada transaksi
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