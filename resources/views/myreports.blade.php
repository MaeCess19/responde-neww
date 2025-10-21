@extends('layouts.app')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        background: url('/images/md-bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .reports-wrapper {
        min-height: calc(100vh - 56px);
        padding: 40px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .reports-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        max-width: 1100px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #003366;
        font-weight: bold;
    }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .filters select, .filters input {
        flex: 1;
        min-width: 150px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    th {
        background-color: #004a99;
        color: white;
        padding: 10px;
    }

    td {
        background: #fff;
        border-bottom: 1px solid #ddd;
        padding: 10px;
        vertical-align: middle;
    }

    .status {
        font-weight: bold;
        border-radius: 5px;
        padding: 5px 10px;
        color: white;
    }

    .status.Pending {
        background-color: red;
    }

    .status.InProgress {
        background-color: orange;
    }

    .status.Resolved {
        background-color: green;
    }

    .empty-message {
        text-align: center;
        color: #555;
        padding: 20px;
    }

    .btn-primary {
        margin-top: 20px;
        display: inline-block;
    }
</style>

<div class="reports-wrapper">
    <div class="reports-container">
        <h2>My Incident Reports</h2>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('myreports') }}" class="filters">
            <input type="text" name="keyword" class="form-control" placeholder="Search keyword..." value="{{ request('keyword') }}">
            <select name="month" class="form-select">
                <option value="">Filter by Month</option>
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0,0,0,$m,1)) }}
                    </option>
                @endforeach
            </select>
            <select name="incident_type" class="form-select">
                <option value="">All Incident Types</option>
                <option value="Accident" {{ request('incident_type') == 'Accident' ? 'selected' : '' }}>Accident</option>
                <option value="Fire" {{ request('incident_type') == 'Fire' ? 'selected' : '' }}>Fire</option>
                <option value="Flood" {{ request('incident_type') == 'Flood' ? 'selected' : '' }}>Flood</option>
                <option value="School" {{ request('incident_type') == 'School' ? 'selected' : '' }}>School</option>
            </select>
            <button type="submit" class="btn btn-success">Filter</button>
            <a href="{{ route('myreports.export', request()->query()) }}" class="btn btn-outline-primary">Export Excel</a>
        </form>

        @if($reports->isEmpty())
            <div class="empty-message">
                <p>No reports found.</p>
                <a href="{{ route('incident.create') }}" class="btn btn-primary">Report an Incident</a>
            </div>
        @else
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Reference Code</th>
                        <th>Incident Type</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td>{{ $report->reference_code ?? 'N/A' }}</td>
                            <td>{{ $report->incident_type ?? 'N/A' }}</td>
                            <td>{{ $report->location ?? 'N/A' }}</td>
                            <td>
                                <span class="status {{ str_replace(' ', '', $report->status ?? 'Pending') }}">
                                    {{ $report->status ?? 'Pending' }}
                                </span>
                            </td>
                            <td>{{ $report->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <button class="btn btn-info btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#reportModal{{ $report->id }}">
                                    View
                                </button>
                            </td>
                        </tr>

                        <!-- Modal -->
                        <div class="modal fade" id="reportModal{{ $report->id }}" tabindex="-1" aria-labelledby="reportModalLabel{{ $report->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Incident Details - {{ $report->reference_code ?? 'N/A' }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Title:</strong> {{ $report->title ?? 'N/A' }}</p>
                                        <p><strong>Type:</strong> {{ $report->incident_type ?? 'N/A' }}</p>
                                        <p><strong>Description:</strong> {{ $report->description ?? 'No description.' }}</p>
                                        <p><strong>Location:</strong> {{ $report->location ?? 'N/A' }}</p>
                                        <p><strong>Status:</strong> {{ $report->status ?? 'Pending' }}</p>
                                        <p><strong>Date:</strong> {{ $report->created_at->format('F d, Y h:i A') }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        @endif

        <a href="{{ route('myreports.export') }}" class="btn btn-success">Export to Excel</a>



        <div class="text-center mt-3">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
