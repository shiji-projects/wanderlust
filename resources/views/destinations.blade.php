<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="script.js"></script>

</head>
<body>
<!-- section_1 -->
    <nav class="navbar navbar-expand-lg bg-light fixed-top">
        <div class="container-fluid">
            <img src="images/logo wanderlust.png" width="60" height="60">
            <a class="navbar-brand" href="/">WANDERLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item sc"><a class="nav-link " style="color: black;" href="/">Home</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="about">About</a></li>
                    <li class="nav-item sc"><a class="nav-link active" aria-current="page" style="color: blue;" href="dest">Destinations</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="pkg">Packages</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="services">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
<!-- section_1 End-->

<!-- section_2 -->
        

 <div id="hero">
    <div class="container-fluid p-0 position-relative">
      <img src="images/korea.jpg" class="img-fluid w-100" style="height: 450px; object-fit: cover;" alt="Beautiful Bali Gate">
      <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
        style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
        Destinations
    </h1> 
    </div>
  </div>
  

{{-- section 2 --}}

<div class="py-1 bg-white">
  <div class="container text-center mb-5 mt-5">
    <h1 class="destination">DESTINATIONS</h1>
  </div>

  <div class="container">
    <div class="row g-4">
      
{{-- for uiserside viewing destinations  --}}
      @foreach($lists as $item)
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 text-center p-3">
            <img src="{{ url('images/'.$item->image) }}" class="mx-auto img-fluid zoom rounded-circle"style="width: 200px; height: 200px; object-fit: cover;" 
                alt="{{ $item->image_description }}">
                
            <div class="card-body">
              <h5 class="card-title">{{ $item->country }}</h5>
              <p class="card-text">{{ $item->description }} </p>
              {{-- <a href="#" class="btn btn-primary">Explore</a> --}}
              {{-- <a href="{{ route('destination.show', $item->id) }}" class="btn btn-primary">Explore</a> --}}
            </div>
          </div>
        </div> 
        @endforeach

      
    </div>
  </div>

  <div class="container mt-5 mb-5">
    <div class="row g-4">
     
    </div>
  </div>
</div>
{{-- section 2 ends --}}




{{-- section 3  --}}

<footer class="bg-dark text-light pt-5 pb-4">
  <div class="container text-md-left">
    <div class="row  text-center">

      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 font-weight-bold text-warning">WANDERLUST</h5>
        <p>Your adventure starts here! Discover top destinations, best deals, and unforgettable experiences with us."At Wanderlust Travels, we turn your travel dreams into unforgettable experiences. With a passion for exploration and a commitment to excellence, our agency has proudly served adventurers and vacationers for years</p>
      </div>

      <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Quick Links</h5>
        <p><a href="#" class="text-light" style="text-decoration: none;">Home</a></p>
        <p><a href="#" class="text-light" style="text-decoration: none;">About Us</a></p>
        <p><a href="#" class="text-light" style="text-decoration: none;"></a>Destinations</p>
        <p><a href="#" class="text-light" style="text-decoration: none;">Packagess</a></p>
        <p><a href="#" class="text-light" style="text-decoration: none;">Contact</a></p>
      </div>

      <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
        <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Contact</h5>
        <p> 123 Paradise Street</p>
          <p>ABC City</p>
        <p>Washington, USA</p>
        <p>wanderlust@example.com</p>
        <p> +1 234 567 890</p>
      </div>

    

      <div class="col-12 col-md-6 col-lg-3 mb-4 mt-3 text-center">
        <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Follow Us</h5>
        <div class="d-flex justify-content-center gap-3">
          <a href="#" class="text-light">
            <img src="images/instagram_2504918.png" class="img-fluid" style="height: 30px; width: 30px;">
          </a>
          <a href="#" class="text-light">
            <img src="images/linkedin_3536505.png" class="img-fluid" style="height: 30px; width: 30px;">
          </a>
          <a href="#" class="text-light">
            <img src="images/twitter_1057154.png" class="img-fluid" style="height: 30px; width: 30px;">
          </a>
          <a href="#" class="text-light">
            <img src="images/instagram_2504918.png" class="img-fluid" style="height: 30px; width: 30px;">
          </a>
        </div>
        <div class="pt-3">
          <p>Email us:wanderlust@gmail.com</p>
          <p>Mon. - Fri.8am to 5pm</p>
          <p>Sat.8am to 11am</p> 
          <p>Sun.Closed</p>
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
<!-- section 3 end -->



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>