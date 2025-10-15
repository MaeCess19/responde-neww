<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authentication Test - MDRRMO Gonzaga</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('/images/md-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .test-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            max-width: 800px;
            margin: 50px auto;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .test-container img {
            width: 100px;
            margin-bottom: 20px;
        }

        .test-container h1 {
            color: #333;
            margin-bottom: 30px;
        }

        .role-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }

        .role-section h3 {
            color: #007bff;
            margin-bottom: 15px;
        }

        .credentials {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }

        .credentials strong {
            color: #495057;
        }

        .test-button {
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

        .test-button:hover {
            background-color: #0056b3;
        }

        .admin-section { border-left: 5px solid #dc3545; }
        .responder-section { border-left: 5px solid #28a745; }
        .user-section { border-left: 5px solid #17a2b8; }

        .back-link {
            display: block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <img src="/images/respondeLogo.png" alt="Logo">
        <h1>Authentication Test Page</h1>
        <p>Test all user roles and their respective dashboards</p>

        <div class="role-section admin-section">
            <h3>🔴 Admin User</h3>
            <div class="credentials">
                <strong>Username:</strong> admin<br>
                <strong>Email:</strong> admin@responde.com<br>
                <strong>Password:</strong> admin123<br>
                <strong>Access:</strong> All reports, user management, system settings
            </div>
            <a href="/login" class="test-button">Test Admin Login</a>
            <a href="/admin/user-management" class="test-button">User Management</a>
        </div>

        <div class="role-section responder-section">
            <h3>🟢 Responder User</h3>
            <div class="credentials">
                <strong>Username:</strong> responder<br>
                <strong>Email:</strong> responder@responde.com<br>
                <strong>Password:</strong> responder123<br>
                <strong>Access:</strong> Assigned incidents, status updates
            </div>
            <a href="/login" class="test-button">Test Responder Login</a>
            <a href="/responder/user-selection" class="test-button">User Selection</a>
        </div>

        <div class="role-section user-section">
            <h3>🔵 Regular User</h3>
            <div class="credentials">
                <strong>Username:</strong> user<br>
                <strong>Email:</strong> user@responde.com<br>
                <strong>Password:</strong> user123<br>
                <strong>Access:</strong> Report incidents, view own reports
            </div>
            <a href="/login" class="test-button">Test User Login</a>
            <a href="/user-selection" class="test-button">User Selection</a>
        </div>

        <div class="role-section">
            <h3>📝 Additional Test Users</h3>
            <div class="credentials">
                <strong>John Doe:</strong> johndoe / john.doe@example.com / password123<br>
                <strong>Sarah Responder:</strong> sarah_responder / sarah.responder@example.com / responder456
            </div>
        </div>

        <div class="role-section">
            <h3>🔧 Registration Test</h3>
            <p>Test user registration with username and email validation</p>
            <a href="/register" class="test-button">Test Registration</a>
        </div>

        <a href="/" class="back-link">← Back to Home</a>
    </div>
</body>
</html>
