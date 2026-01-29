<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $destination->country ?? 'Destination Details' }} - Wanderlust</title> 
    {{-- ?? 'Destination Details' (null coalescing operator) Means: If $destination->country does not exist or is null, use 'Destination Details' instead. --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="{{ asset('script.js') }}"></script>
    {{-- Use {{ asset('...') }} for your own project files (CSS, JS, images) → they live in public/.
          Use " " for external links/CDNs → they already have a full path. 
          
On local: http://localhost/about
On live site: https://wanderlusttravels.com/about
 So domain = the "name" of your website on the internet.
Like a home address, but for websites.--}}
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light fixed-top">
        <div class="container-fluid">
            <img src="{{ asset('images/logo wanderlust.png') }}" width="60" height="60">
            <a class="navbar-brand" href="/">WANDERLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('about') }}">About</a></li>
                    <li class="nav-item sc"><a class="nav-link active" aria-current="page" style="color: blue;" href="{{ url('dest') }}">Destinations</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('pkg') }}">Packages</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('services') }}">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="{{ url('contact') }}">Contact</a></li>
                </ul>

            </div>
        </div>
    </nav>
<!-- Navigation End-->

<!-- Hero Section -->
<div class="container-fluid" style="margin-top: 80px;">
    <div class="row">
        <div class="col-12">
            <div class="position-relative">
                <img src="{{ asset('images/' . ($destination->image ?? 'default.jpg')) }}" 
                {{--  No loop is needed because there’s only one record. --}}
                     class="img-fluid w-100" 
                     style="height: 400px; object-fit: cover;" 
                     alt="{{ $destination->country ?? 'Destination' }}">
                <div class="position-absolute top-50 start-50 translate-middle text-center">
                    <h1 class="display-4 fw-bold text-white bg-dark bg-opacity-50 px-4 py-2 rounded">
                        {{ $destination->country ?? 'Destination Details' }}
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Destination Details Section -->
<div class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4">About {{ $destination->country ?? 'This Destination' }}</h2>
                        <p class="card-text fs-5 mb-4">{{ $destination->description ?? 'Discover the beauty and wonder of this amazing destination.' }}</p>
                        

                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <img src="{{ asset('images/' . ($destination->image ?? 'default.jpg')) }}" 
                             class="img-fluid rounded mb-3" 
                             alt="{{ $destination->country ?? 'Destination' }}">
                        
                        <h5 class="card-title">{{ $destination->country ?? 'Destination' }}</h5>
                        
                        @if(isset($destination->price))
                        <p class="h4 text-primary mb-3">${{ $destination->price }}</p>
                        @endif
                        
                        <div class="d-grid gap-2">
                            <a href="{{ url('dest') }}" class="btn btn-outline-secondary">Back to Destinations</a>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Footer -->
<footer class="bg-dark text-light pt-5 pb-4">
    <div class="container text-md-left">
        <div class="row text-center">
            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">WANDERLUST</h5>
                <p>Your adventure starts here! Discover top destinations, best deals, and unforgettable experiences with us. At Wanderlust Travels, we turn your travel dreams into unforgettable experiences. With a passion for exploration and a commitment to excellence, our agency has proudly served adventurers and vacationers for years</p>
            </div>

            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Quick Links</h5>
                <p><a href="#" class="text-light" style="text-decoration: none;">Home</a></p>
                <p><a href="#" class="text-light" style="text-decoration: none;">About Us</a></p>
                <p><a href="#" class="text-light" style="text-decoration: none;">Destinations</a></p>
                <p><a href="#" class="text-light" style="text-decoration: none;">Packages</a></p>
                <p><a href="#" class="text-light" style="text-decoration: none;">Contact</a></p>
            </div>

            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Contact</h5>
                <p>123 Paradise Street</p>
                <p>ABC City</p>
                <p>Washington, USA</p>
                <p>wanderlust@example.com</p>
                <p>+1 234 567 890</p>
            </div>

            <div class="col-12 col-md-6 col-lg-3 mb-4 mt-3 text-center">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Follow Us</h5>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="text-light">
                        <img src="{{ asset('images/instagram_2504918.png') }}" class="img-fluid" style="height: 30px; width: 30px;">
                    </a>
                    <a href="#" class="text-light">
                        <img src="{{ asset('images/linkedin_3536505.png') }}" class="img-fluid" style="height: 30px; width: 30px;">
                    </a>
                    <a href="#" class="text-light">
                        <img src="{{ asset('images/twitter_1057154.png') }}" class="img-fluid" style="height: 30px; width: 30px;">
                    </a>
                </div>
                <div class="pt-3">
                    <p>Email us: wanderlust@gmail.com</p>
                    <p>Mon. - Fri. 8am to 5pm</p>
                    <p>Sat. 8am to 11am</p>
                    <p>Sun. Closed</p>
                </div>
            </div>
        </div>

        <hr class="my-4 text-light">

        <div class="row text-center">
            <div class="col">
                <p class="mb-0">&copy; 2025 WANDERLUST. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>