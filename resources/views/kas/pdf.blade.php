<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kas</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; }
        h1 { font-size: 16px; margin-bottom: 10px; }
    </style>
    </head>
<body>
    <h1>Laporan Transaksi Kas {{ $ekskulId ? '(Ekskul ID: '.$ekskulId.')' : '' }}</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Tipe</th>
                <th>Member</th>
                <th>Jumlah</th>
                <th>Alasan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
        @foreach($transactions as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ optional($t->date)->format('Y-m-d') }}</td>
                <td>{{ $t->type }}</td>
                <td>{{ optional($t->member)->name }}</td>
                <td>{{ number_format($t->amount, 2) }}</td>
                <td>{{ $t->reason }}</td>
                <td>{{ $t->notes }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>


