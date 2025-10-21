<table>
    <thead>
        <tr>
            <th>Reference Code</th>
            <th>Title</th>
            <th>Description</th>
            <th>Incident Type</th>
            <th>Location</th>
            <th>Status</th>
            <th>Date Created</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reports as $report)
        <tr>
            <td>{{ $report->reference_code }}</td>
            <td>{{ $report->title }}</td>
            <td>{{ $report->description }}</td>
            <td>{{ $report->incident_type }}</td>
            <td>{{ $report->location }}</td>
            <td>{{ $report->status }}</td>
            <td>{{ $report->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
