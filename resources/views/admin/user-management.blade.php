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
        color: #dc3545;
        border-bottom: 2px solid #dc3545;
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
        background-color: #007bff;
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
        background-color: #0056b3;
    }
    .btn-danger {
        background-color: #dc3545;
    }
    .btn-danger:hover {
        background-color: #c82333;
    }
    .btn-success {
        background-color: #28a745;
    }
    .btn-success:hover {
        background-color: #218838;
    }
    .user-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .user-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
    }
    .user-card h4 {
        margin: 0 0 10px 0;
        color: #495057;
    }
    .user-card p {
        margin: 5px 0;
        color: #6c757d;
    }
    .role-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        color: white;
    }
    .role-admin { background-color: #dc3545; }
    .role-responder { background-color: #28a745; }
    .role-user { background-color: #17a2b8; }
</style>

<div class="navbar">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.reports') }}">All Reports</a>
    <a href="{{ route('admin.user-management') }}">User Management</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<div class="container">
    <h1>User Management - MDRRMO Gonzaga</h1>
    
    <!-- Create New User -->
    <div class="card">
        <h2>Create New User</h2>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" required>
            </div>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" id="role" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="responder">Responder</option>
                    <option value="user">User</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Create User</button>
        </form>
    </div>

    <!-- User Selection by Role -->
    <div class="card">
        <h2>Select Users by Role</h2>
        <div class="form-group">
            <label for="role_filter">Filter by Role:</label>
            <select name="role_filter" id="role_filter" onchange="filterUsers()">
                <option value="">All Users</option>
                <option value="admin">Admins</option>
                <option value="responder">Responders</option>
                <option value="user">Users</option>
            </select>
        </div>
    </div>

    <!-- Users List -->
    <div class="card">
        <h2>All Users</h2>
        <div class="user-list" id="userList">
            @foreach($users as $user)
                <div class="user-card" data-role="{{ $user->role }}">
                    <h4>{{ $user->name }}</h4>
                    <p><strong>Username:</strong> {{ $user->username }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Role:</strong> 
                        <span class="role-badge role-{{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                    <p><strong>Created:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
                    <div style="margin-top: 10px;">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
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
