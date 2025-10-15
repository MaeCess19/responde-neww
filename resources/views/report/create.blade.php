@extends('layouts.app')

@section('content')

<style>
    body {
        background: url('/images/md-bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
    .form-container {
        background: white;
        padding: 20px;
        border-radius: 12px;
        max-width: 500px;
        margin: auto;
        margin-top: 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>

<div class="form-container">
    <h2 class="text-center">INCIDENT REPORT</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
            <div class="mt-3">
                <a href="{{ route('dashboard') }}" class="btn btn-success">Back to Dashboard</a>
                <a href="{{ route('myreports') }}" class="btn btn-info">View My Reports</a>
            </div>
        </div>
        
        <script>
            // Auto-redirect to dashboard after 3 seconds
            setTimeout(function() {
                window.location.href = "{{ route('dashboard') }}";
            }, 3000);
        </script>
    @endif

    <form method="POST" action="{{ route('incident.store') }}" enctype="multipart/form-data" id="reportForm">
        @csrf
        
        <label>Select Location Method:</label><br>
        <input type="radio" name="location_method" value="current" checked> Use Current Location
        <input type="radio" name="location_method" value="search"> Search Location
        
        <div class="form-group mt-2">
            <label>Location:</label>
            <input type="text" name="location" class="form-control" placeholder="Type an address" required>
        </div>

        <div class="form-group">
            <label>Incident Type:</label>
            <select name="incident_type" class="form-control" required>
                <option value="">-- Select Type --</option>
                <option>Fire</option>
                <option>Flood</option>
                <option>Earthquake</option>
                <option>Accident</option>
            </select>
        </div>

        <div id="map" style="height: 250px; margin-bottom: 10px;"></div>

        <div class="form-group">
    <label>Landmark (2 Photos Minimum):</label>
    <input type="file" name="landmark_photos[]" multiple 
           class="form-control" 
           accept="image/*" capture="environment" required>
</div>

<div class="form-group">
    <label>Proof (2 Photos Minimum):</label>
    <input type="file" name="proof_photos[]" multiple 
           class="form-control" 
           accept="image/*" capture="environment" required>
</div>


        <button type="submit" class="btn btn-primary btn-block mt-2">Submit</button>
        <a href="/" class="btn btn-secondary btn-block mt-2">Back</a>
    </form>+
</div>

{{-- Include Leaflet.js --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    var map = L.map('map').setView([14.5995, 120.9842], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
</script>
@endsection
