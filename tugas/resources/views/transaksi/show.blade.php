<x-app-layout>
    <div class="container py-5">
        <div class="card border-0 shadow-sm rounded-3 col-md-8 mx-auto">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Detail Peminjaman Buku</h5>
            </div>
            <div class="card-body p-4 bg-white">
                
                {{-- Tugas 3: Warning Reminder Terlambat --}}
                @if(strtolower($transaksi->status) == 'dipinjam' && now()->isAfter($transaksi->tanggal_kembali))
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>
                            <strong>Peringatan!</strong> Peminjaman ini telah terlambat selama 
                            <strong>{{ abs((int)now()->diffInDays($transaksi->tanggal_kembali)) }} hari</strong>.
                        </div>
                    </div>
                @endif

                <table class="table table-bordered">
                    <tr><th class="bg-light" style="width: 35%">Kode Transaksi</th><td><strong>{{ $transaksi->kode_transaksi }}</strong></td></tr>
                    <tr><th class="bg-light">Nama Anggota</th><td>{{ $transaksi->anggota->nama }}</td></tr>
                    <tr><th class="bg-light">Judul Buku</th><td>{{ $transaksi->buku->judul }}</td></tr>
                    <tr><th class="bg-light">Tanggal Pinjam</th><td>{{ \Carbon\Carbon::parse($transaksi->tanggal_pinjam)->format('d-m-Y') }}</td></tr>
                    <tr><th class="bg-light">Tenggat Kembali</th><td>{{ \Carbon\Carbon::parse($transaksi->tanggal_kembali)->format('d-m-Y') }}</td></tr>
                    <tr><th class="bg-light">Tanggal Dikembalikan</th><td>{{ $transaksi->tanggal_dikembaliikan ? \Carbon\Carbon::parse($transaksi->tanggal_dikembaliikan)->format('d-m-Y') : '-' }}</td></tr>
                    <tr>
                        <th class="bg-light">Status</th>
                        <td>
                            <span class="badge {{ $transaksi->status == 'dipinjam' ? 'bg-warning' : 'bg-success' }}">
                                {{ ucfirst($transaksi->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Total Denda</th>
                        <td class="text-danger fw-bold">Rp {{ number_format($transaksi->denda ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary fw-semibold">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    
                    {{-- Tombol Kembalikan Buku --}}
                    @if($transaksi->status == 'Dipinjam')
                        <form action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success fw-semibold" onclick="return confirm('Proses pengembalian buku?')">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Kembalikan Buku
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>