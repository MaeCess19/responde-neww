<h1>Incident Reports</h1>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Reporter</th>
            <th>Type</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($reports as $report)
        <tr>
            <td>{{ $report->id }}</td>
            <td>{{ $report->reporter_name }}</td>
            <td>{{ $report->incident_type }}</td>
            <td>{{ $report->incident_date }}</td>
            <td>{{ $report->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
