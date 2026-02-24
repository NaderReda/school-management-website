<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Parents Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4a5568; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>School Management System - Parents Report</h1>
        <p>Generated on: {{ date('Y-m-d H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Occupation</th>
                <th>Relationship</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parents as $parent)
            <tr>
                <td>{{ $parent->first_name }} {{ $parent->last_name }}</td>
                <td>{{ $parent->email }}</td>
                <td>{{ $parent->phone }}</td>
                <td>{{ $parent->occupation }}</td>
                <td>{{ $parent->relationship }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
