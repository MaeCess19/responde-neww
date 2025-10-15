<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('/images/md-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            max-width: 350px;
            margin: 100px auto;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .login-container img {
            width: 100px;
            margin-bottom: 20px;
        }

        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .login-container button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
        }

        .login-container a {
            display: block;
            margin-top: 10px;
            color: #007bff;
            font-size: 15px;
            text-decoration: none;
        }

        .login-container h2 {
            margin-bottom: 20px;
        }

        .error-messages {
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="/images/respondeLogo.png" alt="Logo">
        <h2>LOGIN</h2>

        @if ($errors->any())
            <div class="error-messages">
                <ul style="list-style-type: none; padding-left: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Fixed: Use login.submit not login --}}
        <form method="POST" action="{{ route('login.submit') }}">
    @csrf
    <input type="text" name="login" placeholder="Email or Username" required>
    <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <a href="#">Reset password</a>
            <a href="/">Return Home</a>

            <br>
            <p class="mt-3 text-center">
                Don't have an account? 
                <a href="{{ route('register') }}">Register here</a>
            </p>
        </form>
    </div>
</body>
</html>
