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
        color: #17a2b8;
        border-bottom: 2px solid #17a2b8;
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
        background-color: #17a2b8;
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
        background-color: #138496;
    }
    .user-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    .user-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .user-card:hover {
        border-color: #17a2b8;
        background: #e6f7ff;
    }
    .user-card.selected {
        border-color: #17a2b8;
        background: #d1ecf1;
    }
    .user-card h4 {
        margin: 0 0 10px 0;
        color: #495057;
    }
    .user-card p {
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
    }
    .role-admin { background-color: #dc3545; }
    .role-responder { background-color: #28a745; }
    .role-user { background-color: #17a2b8; }
    .selected-user-info {
        background: #d1ecf1;
        border: 2px solid #17a2b8;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
        display: none;
    }
</style>

<div class="navbar">
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('incident.create') }}">Report Incident</a>
    <a href="{{ route('myreports') }}">My Reports</a>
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
    <h1>User Selection - MDRRMO Gonzaga</h1>
    
    <!-- User Selection Interface -->
    <div class="card">
        <h2>Select User to View Reports</h2>
        <p>Choose a user to view their incident reports and status.</p>
        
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
        
        <div class="user-list" id="userList">
            @foreach($users as $user)
                <div class="user-card" data-user-id="{{ $user->id }}" data-role="{{ $user->role }}" 
                     data-name="{{ strtolower($user->name) }}" data-username="{{ strtolower($user->username) }}" 
                     data-email="{{ strtolower($user->email) }}" onclick="selectUser({{ $user->id }}, '{{ $user->name }}', '{{ $user->role }}')">
                    <h4>{{ $user->name }}</h4>
                    <p><strong>Username:</strong> {{ $user->username }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Role:</strong> 
                        <span class="role-badge role-{{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                </div>
            @endforeach
        </div>
        
        <div class="selected-user-info" id="selectedUserInfo">
            <h3>Selected User: <span id="selectedUserName"></span></h3>
            <p><strong>User ID:</strong> <span id="selectedUserId"></span></p>
            <p><strong>Role:</strong> <span id="selectedUserRole"></span></p>
            <div style="margin-top: 15px;">
                <button class="btn" onclick="viewUserReports()">View User Reports</button>
                <button class="btn" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedUserId = null;
let selectedUserName = null;
let selectedUserRole = null;

function selectUser(userId, userName, userRole) {
    // Remove previous selection
    document.querySelectorAll('.user-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selection to clicked card
    event.currentTarget.classList.add('selected');
    
    // Set selected user
    selectedUserId = userId;
    selectedUserName = userName;
    selectedUserRole = userRole;
    
    // Show selected user info
    document.getElementById('selectedUserId').textContent = userId;
    document.getElementById('selectedUserName').textContent = userName;
    document.getElementById('selectedUserRole').textContent = userRole.charAt(0).toUpperCase() + userRole.slice(1);
    document.getElementById('selectedUserInfo').style.display = 'block';
}

function clearSelection() {
    selectedUserId = null;
    selectedUserName = null;
    selectedUserRole = null;
    document.querySelectorAll('.user-card').forEach(card => {
        card.classList.remove('selected');
    });
    document.getElementById('selectedUserInfo').style.display = 'none';
}

function viewUserReports() {
    if (selectedUserId) {
        window.location.href = `/user-reports/${selectedUserId}`;
    }
}

function searchUsers() {
    const searchTerm = document.getElementById('user_search').value.toLowerCase();
    const userCards = document.querySelectorAll('.user-card');
    
    userCards.forEach(card => {
        const name = card.dataset.name;
        const username = card.dataset.username;
        const email = card.dataset.email;
        
        if (name.includes(searchTerm) || username.includes(searchTerm) || email.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function filterUsers() {
    const selectedRole = document.getElementById('role_filter').value;
    const userCards = document.querySelectorAll('.user-card');
    
    userCards.forEach(card => {
        if (selectedRole === '' || card.dataset.role === selectedRole) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
