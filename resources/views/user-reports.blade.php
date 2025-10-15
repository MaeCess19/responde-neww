@extends('layouts.app')

@section('content')
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: url('/images/md-bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
    .navbar {
        background: rgba(0, 0, 0, 0.8);
        padding: 15px;
        text-align: right;
    }
    .navbar a {
        color: white;
        margin: 0 30px;
        text-decoration: none;
        font-weight: bold;
    }
    .container {
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
    }
    .card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
    }
    .card h2 {
        color: #17a2b8;
        border-bottom: 2px solid #17a2b8;
        padding-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th {
        background: #17a2b8;
        color: white;
        padding: 10px;
        text-align: left;
    }
    td {
        background: white;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }
    .status {
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
    }
    .btn {
        background-color: #17a2b8;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin: 5px;
        text-decoration: none;
        display: inline-block;
    }
    .btn:hover {
        background-color: #138496;
    }
</style>

<div class="navbar">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('user-selection') }}">Select User</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<div class="container">
    <div class="card">
        <h2>{{ $user->name }}'s Incident Reports</h2>
        <p><strong>Username:</strong> {{ $user->username }} | <strong>Email:</strong> {{ $user->email }} | <strong>Role:</strong> {{ ucfirst($user->role) }}</p>
        
        @if($reports->isEmpty())
            <p>No incident reports found for this user.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Reference Code</th>
                        <th>Incident Type</th>
                        <th>Location</th>
                        <th>Date Reported</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                        <tr>
                            <td>{{ $report->reference_code ?? 'N/A' }}</td>
                            <td>{{ $report->title ?? $report->incident_type ?? 'N/A' }}</td>
                            <td>{{ $report->location ?? 'N/A' }}</td>
                            <td>{{ $report->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <span class="status" style="background-color: 
                                    @if($report->status == 'Resolved') green
                                    @elseif($report->status == 'In Progress') orange
                                    @else red
                                    @endif
                                ">
                                    {{ $report->status ?? 'Pending' }}
                                </span>
                            </td>
                            <td>
                                <a href="#" class="btn">View Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
        <div style="margin-top: 20px;">
            <a href="{{ route('user-selection') }}" class="btn">Back to User Selection</a>
        </div>
    </div>
</div>
@endsection
