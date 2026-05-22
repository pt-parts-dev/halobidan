<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Dokumen KIA Care' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; }
        .header { border-bottom: 2px solid #e11d48; padding-bottom: 10px; margin-bottom: 18px; }
        .title { font-size: 20px; font-weight: bold; color: #be185d; }
        .meta { color: #6b7280; font-size: 11px; }
        .section { margin-bottom: 16px; }
        .section h3 { font-size: 13px; margin-bottom: 6px; color: #111827; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
        th { background: #fce7f3; text-align: left; }
        .grid td:first-child { width: 28%; background: #f9fafb; font-weight: bold; }
        .footer { margin-top: 32px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">{{ $title ?? 'Dokumen KIA Care' }}</div>
        <div class="meta">Sistem Pelayanan Kebidanan Kehamilan | Tanggal cetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
    </div>
    {{ $slot }}
</body>
</html>
