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
        width: 90%;
        background: rgba(0,0,0,0.7);
        border-radius: 8px;
        padding: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: #800000;
        color: white;
        padding: 10px;
    }
    td {
        background: white;
        padding: 10px;
        text-align: center;
    }
    .status {
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
    }
</style>

<div class="navbar">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.reports') }}">All Reports</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<h1>Admin Panel - MDRRMO Gonzaga</h1>
<h2>Manage All Incident Reports</h2>

<div class="table-container">
    <h2 style="color: white;">All Submitted Reports</h2>
    @if($reports->isEmpty())
        <p style="color: white; text-align: center;">No reports found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Reference Code</th>
                    <th>Reporter</th>
                    <th>Incident Type</th>
                    <th>Location</th>
                    <th>Date Reported</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->reference_code ?? 'N/A' }}</td>
                        <td>{{ $report->user->name ?? 'Citizen' }}</td>
                        <td>{{ $report->title ?? 'N/A' }}</td>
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
                            <a href="#" style="color: blue;">Assign Responder</a> |
                            <a href="#" style="color: green;">Update</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
