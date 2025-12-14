<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Events Export</title>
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
        <h1>📅 Calendar Events Export</h1>
        <p class="date">Generated: {{ date('Y-m-d H:i:s') }}</p>
        <p>Total Events: {{ count($events) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Event Date</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr>
                <td><strong>{{ $event->title }}</strong></td>
                <td>{{ $event->description ?? '-' }}</td>
                <td>{{ $event->event_date->format('Y-m-d H:i') }}</td>
                <td>{{ $event->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
