<!DOCTYPE html>
<html>
<head>
    <title>Inactive Users</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h2>Inactive Workers (Below 50% Attendance)</h2>
    <table>
        <thead>
            <tr>
                <th></th>
                <th>User ID</th>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Units</th>
                <th>Days Present</th>
                <th>Total Days</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Attendance %</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inactive_users as $key => $user)
                <tr>
                    <td>{{$key}}</td>
                    <td>{{ $user['user_id'] }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['phone_number'] }}</td>
                    <td>{{ implode(', ', $user['unit_name']) }}</td>
                    <td>{{ $user['days_present'] }}</td>
                    <td>{{ $user['total_days'] }}</td>
                    <td>{{ $user['start_date'] }}</td>
                    <td>{{ $user['end_date'] }}</td>
                    <td>{{ $user['attendance_percentage'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
