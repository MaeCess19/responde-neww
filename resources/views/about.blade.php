@extends('layouts.app')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        background: url('/images/md-bg.jpg') no-repeat center center fixed;
        background-size: cover;
        overflow: hidden; /* Prevent scrollbars */
    }

    .about-wrapper {
        height: calc(100vh - 56px); /* Adjust height to account for navbar */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .about-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 15px;
        max-width: 700px;
        width: 100%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        text-align: justify;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #003366;
    }

    .contact-info {
        margin-top: 20px;
        background: rgba(240, 240, 240, 0.9);
        padding: 15px;
        border-radius: 8px;
    }

    .text-center {
        text-align: center;
        margin-top: 25px;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,123,255,0.3);
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,123,255,0.4);
    }
</style>

<div class="about-wrapper">
    <div class="about-container">
        <h2>About the MDRRMO Emergency Incident Reporting System</h2>
        <p>
            The <strong>MDRRMO Emergency Incident Reporting System</strong> is designed to help responders quickly report and monitor emergencies within the municipality. 
            It ensures accurate data collection, real-time updates, and efficient coordination among disaster response teams to improve safety and response time.
        </p>
        <p>
            This system was developed to strengthen disaster preparedness and community resilience in Gonzaga, empowering citizens and responders to take immediate action when incidents occur.
        </p>
        <div class="contact-info">
            <h5>Contact Information</h5>
            <p>
                📞 <strong>Hotline:</strong> 0915-282-5974<br>
                ✉️ <strong>Email:</strong> gonzagarescue1025@gmail.com
            </p>
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
