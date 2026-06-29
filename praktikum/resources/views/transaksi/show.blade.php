<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Transaksi') }}
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Rincian Peminjaman</h5>
                    </div>
                    <div class="card-body p-4 bg-white">
                        {{-- Sesuaikan properti database ini dengan variabel di TransaksiController kamu --}}
                        <table class="table table-bordered">
                            <tr>
                                <th class="bg-light" style="width: 35%">Kode Transaksi</th>
                                <td><strong>{{ $transaksi->kode_transaksi ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Anggota</th>
                                <td>{{ $transaksi->anggota->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Judul Buku</th>
                                <td>{{ $transaksi->buku->judul ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Pinjam</th>
                                <td>{{ $transaksi->tanggal_pinjam ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status</th>
                                <td>
                                    <span class="badge {{ ($transaksi->status ?? '') == 'dipinjam' ? 'bg-warning' : 'bg-success' }}">
                                        {{ ucfirst($transaksi->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                        <hr>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary fw-semibold">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>