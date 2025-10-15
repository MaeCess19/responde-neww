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
        max-width: 1000px;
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
        color: #28a745;
        border-bottom: 2px solid #28a745;
        padding-bottom: 10px;
    }
    .form-group {
        margin: 15px 0;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    .form-group select, .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
    }
    .btn {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin: 5px;
        text-decoration: none;
        display: inline-block;
    }
    .btn:hover {
        background-color: #218838;
    }
    .user-selection-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    .user-option {
        background: #f8f9fa;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .user-option:hover {
        border-color: #28a745;
        background: #e8f5e8;
    }
    .user-option.selected {
        border-color: #28a745;
        background: #d4edda;
    }
    .user-option h4 {
        margin: 0 0 10px 0;
        color: #495057;
    }
    .user-option p {
        margin: 5px 0;
        color: #6c757d;
        font-size: 14px;
    }
    .role-badge {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        color: white;
        background-color: #17a2b8;
    }
</style>

<div class="navbar">
    <a href="{{ route('responder.dashboard') }}">Dashboard</a>
    <a href="{{ route('responder.user-selection') }}">Select User</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<div class="container">
    <h1>User Selection - MDRRMO Gonzaga</h1>
    
    <!-- User Selection Interface -->
    <div class="card">
        <h2>Select User to Work With</h2>
        <p>Choose a user to view their reports or assign incidents to them.</p>
        
        <div class="form-group">
            <label for="user_search">Search Users:</label>
            <input type="text" id="user_search" placeholder="Search by name, username, or email..." onkeyup="searchUsers()">
        </div>
        
        <div class="form-group">
            <label for="role_filter">Filter by Role:</label>
            <select id="role_filter" onchange="filterUsers()">
                <option value="">All Users</option>
                <option value="user">Regular Users</option>
                <option value="responder">Responders</option>
                <option value="admin">Admins</option>
            </select>
        </div>
        
        <div class="user-selection-grid" id="userGrid">
            @foreach($users as $user)
                <div class="user-option" data-user-id="{{ $user->id }}" data-role="{{ $user->role }}" 
                     data-name="{{ strtolower($user->name) }}" data-username="{{ strtolower($user->username) }}" 
                     data-email="{{ strtolower($user->email) }}" onclick="selectUser({{ $user->id }}, '{{ $user->name }}')">
                    <h4>{{ $user->name }}</h4>
                    <p><strong>Username:</strong> {{ $user->username }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Role:</strong> <span class="role-badge">{{ ucfirst($user->role) }}</span></p>
                </div>
            @endforeach
        </div>
        
        <div id="selectedUserInfo" style="display: none; margin-top: 20px; padding: 15px; background: #d4edda; border-radius: 5px;">
            <h3>Selected User: <span id="selectedUserName"></span></h3>
            <p>User ID: <span id="selectedUserId"></span></p>
            <div style="margin-top: 15px;">
                <button class="btn" onclick="viewUserReports()">View Reports</button>
                <button class="btn" onclick="assignIncident()">Assign Incident</button>
                <button class="btn" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedUserId = null;
let selectedUserName = null;

function selectUser(userId, userName) {
    // Remove previous selection
    document.querySelectorAll('.user-option').forEach(option => {
        option.classList.remove('selected');
    });
    
    // Add selection to clicked option
    event.currentTarget.classList.add('selected');
    
    // Set selected user
    selectedUserId = userId;
    selectedUserName = userName;
    
    // Show selected user info
    document.getElementById('selectedUserId').textContent = userId;
    document.getElementById('selectedUserName').textContent = userName;
    document.getElementById('selectedUserInfo').style.display = 'block';
}

function clearSelection() {
    selectedUserId = null;
    selectedUserName = null;
    document.querySelectorAll('.user-option').forEach(option => {
        option.classList.remove('selected');
    });
    document.getElementById('selectedUserInfo').style.display = 'none';
}

function viewUserReports() {
    if (selectedUserId) {
        window.location.href = `/responder/user-reports/${selectedUserId}`;
    }
}

function assignIncident() {
    if (selectedUserId) {
        window.location.href = `/responder/assign-incident/${selectedUserId}`;
    }
}

function searchUsers() {
    const searchTerm = document.getElementById('user_search').value.toLowerCase();
    const userOptions = document.querySelectorAll('.user-option');
    
    userOptions.forEach(option => {
        const name = option.dataset.name;
        const username = option.dataset.username;
        const email = option.dataset.email;
        
        if (name.includes(searchTerm) || username.includes(searchTerm) || email.includes(searchTerm)) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}

function filterUsers() {
    const selectedRole = document.getElementById('role_filter').value;
    const userOptions = document.querySelectorAll('.user-option');
    
    userOptions.forEach(option => {
        if (selectedRole === '' || option.dataset.role === selectedRole) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}
</script>
@endsection
