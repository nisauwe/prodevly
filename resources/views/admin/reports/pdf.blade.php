<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Proyek</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #ddd; }
    </style>
</head>
<body>
    <h2>Laporan Proyek Sistem Prodevly</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Proyek</th>
                <th>Deskripsi</th>
                <th>Manager</th>
                <th>Dibuat Pada</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->title }}</td>
                <td>{{ Str::limit($p->description, 60, '...') }}</td>
                <td>{{ $p->manager->name ?? 'Tidak Diketahui' }}</td>
                <td>{{ $p->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
