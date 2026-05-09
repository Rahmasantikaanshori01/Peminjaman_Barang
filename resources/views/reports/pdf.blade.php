<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; color: #1e40af; }
        .header p { margin: 2px 0; color: #64748b; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #3b82f6; color: white; padding: 8px 6px; text-align: left; font-size: 11px; }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        tr:nth-child(even) { background: #f8fafc; }
        .status-dipinjam { color: #2563eb; font-weight: bold; }
        .status-dikembalikan { color: #16a34a; font-weight: bold; }
        .status-terlambat { color: #dc2626; font-weight: bold; }
        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Peminjaman Barang</h1>
        <p>POS Peminjaman Barang</p>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
    </div>
    <table>
        <thead>
            <tr><th>No</th><th>Peminjam</th><th>Barang</th><th>Qty</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @foreach($borrowings as $b)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $b->user->name }}</td>
                <td>{{ $b->details->pluck('item.name')->implode(', ') }}</td>
                <td>{{ $b->details->sum('qty') }}</td>
                <td>{{ $b->borrow_date->format('d/m/Y') }}</td>
                <td>{{ $b->return_date->format('d/m/Y') }}</td>
                <td class="status-{{ $b->status }}">{{ ucfirst($b->status) }}</td>
                <td>{{ $b->returnRecord ? 'Rp '.number_format($b->returnRecord->fine,0,',','.') : '-' }}</td>
                <td>{{ $b->note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name ?? 'System' }} | Total Data: {{ $borrowings->count() }}</p>
    </div>
</body>
</html>
