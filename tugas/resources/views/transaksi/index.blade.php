<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Transaksi') }}
        </h2>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Bagian Atas: Judul & Tombol Aksi --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Daftar Transaksi Peminjaman
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola data peminjaman dan pengembalian buku perpustakaan.</p>
                </div>
                
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    {{-- Tombol Laporan Tugas 2 --}}
                    <a href="{{ route('transaksi.laporan') }}" class="inline-flex items-center justify-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors gap-2 w-full sm:w-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m32-2v-2a4 4 0 00-4-4h-3a4 4 0 00-4 4v2M9 21h12a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Laporan
                    </a>
                    
                    {{-- Tombol Pinjam Buku --}}
                    <a href="{{ route('transaksi.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors gap-2 w-full sm:w-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Pinjam Buku
                    </a>
                </div>
            </div>
             
            {{-- Bagian Statistik (Grid 3 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Total Transaksi --}}
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500 flex flex-col justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Transaksi</span>
                    <span class="text-3xl font-extrabold text-blue-600 mt-2">{{ $transaksis->count() }}</span>
                </div>
 
                {{-- Sedang Dipinjam --}}
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-amber-500 flex flex-col justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sedang Dipinjam</span>
                    <span class="text-3xl font-extrabold text-amber-500 mt-2">{{ $transaksis->where('status', 'Dipinjam')->count() }}</span>
                </div>
 
                {{-- Sudah Dikembalikan --}}
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-green-500 flex flex-col justify-between">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Sudah Dikembalikan</span>
                    <span class="text-3xl font-extrabold text-green-600 mt-2">{{ $transaksis->where('status', 'Dikembalikan')->count() }}</span>
                </div>
            </div>
             
            {{-- Tabel Transaksi Utama --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 bg-gray-50/50 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-700">Data Riwayat Transaksi</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider w-16">No</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Anggota</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Buku</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl Kembali</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($transaksis as $transaksi)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-pink-600 bg-pink-50/50 rounded px-1.5 py-0.5 inline-block my-3 mx-2">{{ $transaksi->kode_transaksi }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $transaksi->anggota->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $transaksi->buku->judul }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex flex-col gap-1">
                                        @if($transaksi->status == 'Dipinjam')
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-amber-100 text-amber-800">Dipinjam</span>
                                        @else
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-green-100 text-green-800">Dikembalikan</span>
                                        @endif
 
                                        {{-- Tugas 3 - Badge Terlambat --}}
                                        @if($transaksi->status == 'Dipinjam' && \Carbon\Carbon::parse($transaksi->tanggal_kembali)->isPast())
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded bg-red-100 text-red-800 animate-pulse" title="Tenggat: {{ $transaksi->tanggal_kembali->format('d M Y') }}">
                                                Terlambat {{ abs((int)now()->diffInDays(\Carbon\Carbon::parse($transaksi->tanggal_kembali))) }} Hari
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <a href="{{ route('transaksi.show', $transaksi->id) }}" 
                                           class="px-2.5 py-1 bg-cyan-400 hover:bg-cyan-500 text-white text-xs font-semibold rounded shadow-sm transition-colors">
                                            Lihat
                                        </a>
                                        
                                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold rounded shadow-sm transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-400 bg-gray-50/30">
                                    Belum ada data riwayat transaksi peminjaman.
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