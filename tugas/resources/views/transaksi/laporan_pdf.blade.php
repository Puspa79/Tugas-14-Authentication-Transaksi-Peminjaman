<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: 20px; }
        h2 { text-align: center; font-size: 15px; margin-bottom: 4px; }
        .subtitle { text-align: center; font-size: 10px; color: #555; margin-bottom: 16px; }
        .summary { display: flex; gap: 20px; margin-bottom: 14px; }
        .summary-box { border-left: 4px solid #2563eb; padding: 6px 10px; background: #f0f4ff; }
        .summary-box.red { border-color: #dc2626; background: #fff0f0; }
        .summary-box span { display: block; font-size: 10px; color: #555; }
        .summary-box strong { font-size: 14px; color: #1d4ed8; }
        .summary-box.red strong { color: #dc2626; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #1e3a5f; color: #fff; padding: 6px 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; font-size: 11px; }
        tr:nth-child(even) td { background-color: #f9fafb; }
        .kode { color: #db2777; font-family: monospace; }
        .status-pinjam { background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; font-size: 10px; }
        .status-kembali { background: #d1fae5; color: #065f46; padding: 2px 6px; border-radius: 4px; font-size: 10px; }
        .denda { text-align: right; color: #dc2626; font-weight: bold; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #888; }
    </style>
</head>
<body>

    <h2>Laporan Analisis Transaksi Perpustakaan</h2>
    <p class="subtitle">Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}</p>

    <div class="summary">
        <div class="summary-box">
            <span>Total Transaksi Sesuai Filter</span>
            <strong>{{ $totalTransaksi }}</strong>
        </div>
        <div class="summary-box red">
            <span>Total Denda Terkumpul</span>
            <strong>Rp {{ number_format($totalDenda, 0, ',', '.') }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Status</th>
                <th style="text-align:right">Denda</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $trx)
            <tr>
                <td class="kode">{{ $trx->kode_transaksi }}</td>
                <td>{{ $trx->anggota->nama }}</td>
                <td>{{ $trx->buku->judul }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td>
                    @if($trx->status == 'dipinjam')
                        <span class="status-pinjam">Dipinjam</span>
                    @else
                        <span class="status-kembali">Dikembalikan</span>
                    @endif
                </td>
                <td class="denda">Rp {{ number_format($trx->denda, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#999; padding: 12px;">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Perpustakaan &mdash; {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>

</body>
</html>