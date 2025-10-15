<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Debug Role</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .info { background: #f0f0f0; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .error { background: #ffebee; color: #c62828; }
        .success { background: #e8f5e8; color: #2e7d32; }
    </style>
</head>
<body>
    <h1>Debug User Role Information</h1>
    
    @if(auth()->check())
        <div class="info success">
            <h3>✅ User is logged in</h3>
            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Username:</strong> {{ auth()->user()->username }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Role:</strong> {{ auth()->user()->role }}</p>
            <p><strong>Role Type:</strong> {{ gettype(auth()->user()->role) }}</p>
            <p><strong>Role Length:</strong> {{ strlen(auth()->user()->role) }}</p>
            
            @if(auth()->user()->role === 'responder')
                <p class="success"><strong>✅ Role is 'responder' - Should redirect to responder dashboard</strong></p>
            @elseif(auth()->user()->role === 'admin')
                <p class="success"><strong>✅ Role is 'admin' - Should redirect to admin dashboard</strong></p>
            @else
                <p class="error"><strong>❌ Role is '{{ auth()->user()->role }}' - Will redirect to regular dashboard</strong></p>
            @endif
        </div>
        
        <div class="info">
            <h3>Available Routes:</h3>
            <ul>
                <li><a href="{{ route('responder.dashboard') }}">Responder Dashboard</a></li>
                <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                <li><a href="{{ route('dashboard') }}">Regular Dashboard</a></li>
            </ul>
        </div>
    @else
        <div class="info error">
            <h3>❌ User is not logged in</h3>
            <p><a href="/login">Go to Login</a></p>
        </div>
    @endif
    
    <div class="info">
        <h3>Test Login Credentials:</h3>
        <ul>
            <li><strong>Responder:</strong> responder / responder123</li>
            <li><strong>Admin:</strong> admin / admin123</li>
            <li><strong>User:</strong> user / user123</li>
        </ul>
    </div>
</body>
</html>
