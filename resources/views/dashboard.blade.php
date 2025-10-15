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
    h1, h2 {
        text-align: center;
        color: Black;
    }
    .table-container {
        margin: 50px auto;
        width: 80%;
        background: rgba(0,0,0,0.6);
        border-radius: 8px;
        padding: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: #004a99;
        color: white;
        padding: 10px;
    }
    td {
        background: white;
        padding: 10px;
        text-align: center;
    }
    .status {
        background: orange;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }
    .empty-message {
        color: white;
        text-align: center;
        padding: 20px;
    }
</style>

<div class="navbar">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('incident.create') }}">Report Incident</a>
    <a href="{{ route('myreports') }}">My Reports</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<h1>MDRRMO GONZAGA</h1>
<h2>Emergency Incident Reporting System - Dashboard</h2>

<div class="table-container">
    <h2 style="color: white;">Incident Reports Status</h2>
    
    @if($reports->isEmpty())
        <div class="empty-message">
            <p>No incidents reported yet.</p>
            <p><a href="{{ route('incident.create') }}" style="color: #007bff;">Report your first incident</a></p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Reference Code</th>
                    <th>Incident Type</th>
                    <th>Location</th>
                    <th>Date Reported</th>
                    <th>Status</th>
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
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="table-container">
    <h2 style="color: white;">Dashboard Summary</h2>
    <div style="display: flex; justify-content: space-around; color: white;">
        <div>
            <h3>Total Reports</h3>
            <p style="font-size: 24px;">{{ $reports->count() }}</p>
        </div>
        <div>
            <h3>Pending</h3>
            <p style="font-size: 24px;">{{ $reports->where('status', 'Pending')->count() }}</p>
        </div>
        <div>
            <h3>In Progress</h3>
            <p style="font-size: 24px;">{{ $reports->where('status', 'In Progress')->count() }}</p>
        </div>
        <div>
            <h3>Resolved</h3>
            <p style="font-size: 24px;">{{ $reports->where('status', 'Resolved')->count() }}</p>
        </div>
    </div>
</div>
@endsection
