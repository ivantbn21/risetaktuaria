<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Files Export</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .header { margin-bottom: 20px; }
        .date { color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📁 Files Export</h1>
        <p class="date">Generated: {{ date('Y-m-d H:i:s') }}</p>
        <p>Total Files: {{ count($files) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Size</th>
                <th>Type</th>
                <th>Folder</th>
                <th>Starred</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($files as $file)
            <tr>
                <td>{{ $file->name }}</td>
                <td>{{ round($file->size / 1024, 2) }} KB</td>
                <td>{{ $file->type ?? 'Unknown' }}</td>
                <td>{{ $file->folder->name ?? 'Root' }}</td>
                <td>{{ $file->is_starred ? '⭐' : '-' }}</td>
                <td>{{ $file->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
