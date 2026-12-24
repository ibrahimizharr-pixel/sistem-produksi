<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1e293b; margin: 24px; font-size: 12px; }
        h1 { margin: 0 0 4px 0; font-size: 18px; }
        .meta { color: #64748b; margin-bottom: 16px; }
        .actions { margin-bottom: 16px; }
        .btn { padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 12px; }
        .btn-sec { background: #475569; margin-left: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        @media print { .actions { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <a class="btn btn-sec" href="{{ route('reports.index') }}">Kembali</a>
    </div>
    <h1>{{ $title }} — Sistem Produksi</h1>
    <div class="meta">Dicetak pada: {{ $printedAt }} | Total baris: {{ count($rows) }}</div>
    <table>
        <thead>
            <tr>
                @foreach($headers as $h)
                    <th>{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell ?? '-' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headers) }}" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
</body>
</html>
