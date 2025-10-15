<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RESPONDE - Emergency Incident Reporting System</title>
    @vite('resources/css/app.css')

</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <header class="bg-red-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">🚨 RESPONDE</h1>
            <nav>
                <a href="{{ route('login') }}" class="px-3 hover:underline">Login</a>
                <a href="{{ route('register') }}" class="px-3 hover:underline">Register</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-red-500 text-white py-20">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-extrabold mb-4">Real-Time Emergency Reporting</h2>
            <p class="text-lg mb-6">
                Report incidents quickly and track emergency responses in real-time.
            </p>
            <a href="{{ route('login') }}" class="bg-white text-red-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100">
                Get Started
            </a>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16 container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold mb-2">📍 Quick Reporting</h3>
            <p>Submit incident details and location instantly with just a few clicks.</p>
        </div>
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="text-xl font-bold mb-2">⚡ Real-Time Updates</h3>
