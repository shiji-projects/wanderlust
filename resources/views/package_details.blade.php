<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->country ?? 'Package Details' }} - Wanderlust</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="{{ asset('script.js') }}"></script>
</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-light fixed-top">
    <div class="container-fluid">
        <img src="{{ asset('images/logo wanderlust.png') }}" width="60" height="60">
        <a class="navbar-brand" href="/">WANDERLUST</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('about') }}">About</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('dest') }}">Destinations</a></li>
                    <li class="nav-item sc"><a class="nav-link active" aria-current="page" style="color: blue;" href="{{ url('pkg') }}">Packages</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('services') }}">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('contact') }}">Contact</a></li>
                </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="container-fluid" style="margin-top:80px;">
    <img src="{{ asset('images/' . ($package->image ?? 'default.jpg')) }}"
         class="img-fluid w-100"
         style="height:400px; object-fit:cover;">
    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <h1 class="text-white bg-dark bg-opacity-50 px-4 py-2 rounded">
            {{ $package->country ?? 'Package Details' }}
        </h1>
    </div>
</div>

<!-- Package Details -->
<div class="py-5">
    <div class="container">
        <div class="row">

            <!-- LEFT CONTENT -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <!-- Package Overview -->
                        <h3 class="mb-3">Package Overview</h3>
                        <p class="fs-5">
                            {{ $package->description ?? 'Discover an unforgettable travel experience with this exclusive package.' }}
                        </p>

                        <hr>

                        <!-- Highlights -->
                        <h4>⭐ Package Highlights</h4>
                        <ul>
                            <li>Beautiful destinations & scenic views</li>
                            <li>Comfortable accommodation</li>
                            <li>Perfect for relaxation & adventure</li>
                            <li>Memorable travel experience</li>
                        </ul>

                        <hr>

                        <!-- Included -->
                        <h4>✔ What’s Included</h4>
                        <ul>
                            <li>Hotel accommodation</li>
                            <li>Daily breakfast</li>
                            <li>Local sightseeing</li>
                            <li>Airport transfers</li>
                        </ul>

                        <hr>

                        <!-- Not Included -->
                        <h4>✖ What’s Not Included</h4>
                        <ul>
                            <li>Flight tickets</li>
                            <li>Personal expenses</li>
                            <li>Travel insurance</li>
                        </ul>

                        <hr>

                        <!-- Extra Info -->
                        <div class="row">
                            <div class="col-md-4">
                                <h5>📍 Ideal For</h5>
                                <p>Couples, Families, Honeymooners</p>
                            </div>
                            <div class="col-md-4">
                                <h5>📅 Best Time to Visit</h5>
                                <p>November – April</p>
                            </div>
                            <div class="col-md-4">
                                <h5>⏳ Duration</h5>
                                <p>4 Nights / 5 Days</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <img src="{{ asset('images/' . ($package->image ?? 'default.jpg')) }}"
                             class="img-fluid rounded mb-3">

                        <h5>{{ $package->country ?? 'Package' }}</h5>

                        @if(isset($package->price))
                        <p class="h4 text-primary">
                            INR {{ number_format($package->price) }} / per person
                        </p>
                        @endif

                        <a href="{{ url('pkg') }}" class="btn btn-outline-secondary w-100 mt-2">
                            ← Back to Packages
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Footer (unchanged) -->
<footer class="bg-dark text-light pt-5 pb-4">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 WANDERLUST. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
