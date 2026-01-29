<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="script.js"></script>

</head>
<body>
  <!-- section 1 -->
    <nav class="navbar navbar-expand-lg bg-light fixed-top">
        <div class="container-fluid">
          <img src="images/logo wanderlust.png" width="60" height="60">
          <a class="navbar-brand" href="/">WANDERLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="/">Home</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="about">About</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="dest">Destinations</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="pkg">Packages</a></li>
                    <li class="nav-item  sc"><a class="nav-link active" style="color: blue;" aria-current="page" href="services">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- section  1 ends  -->

<!-- section 2 -->
<div id="hero">
  <div class="container-fluid p-0 position-relative">
    <img src="images/atlanticocean.jpg" class="img-fluid w-100" style="height: 450px; object-fit: cover;" alt="Beautiful Bali Gate">
     <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
        style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
        Services
    </h1> 
  </div>
</div>

<!-- section 2 ends -->

<!-- section 3  -->
<div class="container text-center pt-1 mb-5 mt-5">
  <div class="pt-1">
    <h3 class="mt-5" style="color: black; font-weight: bold;">
      CHOOSE OUR TOUR TYPE & ENJOY NOW
    </h3>
  </div>

  <div id="multiItemCarousel" class="carousel slide mb-5 pt-5" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column  align-items-center gap-3">
              <img src="image1/adventure.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                  <h4 class="mb-1">Adventure</h4>
                <p class="text-muted mb-0">Enjoy vibrant culture and beautiful scenery.</p>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column align-items-center gap-3">
              <img src="image1/windsurfing.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                <h4 class="mb-1">Windsurfing</h4>
                <p class="text-muted mb-0">Discover history, nature, and great food.</p>
            </div>
          </div>
          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column align-items-center gap-3">
              <img src="images/low-angle-shot-person-paragliding-sunny-day-bright-sky.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                <h4 class="mb-1">Paragliding</h4>
                <p class="text-muted mb-0">A destination full of adventure and charm.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="carousel-item">
        <div class="row">
          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column align-items-center gap-3">
              <img src="image1/tiger.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                <h2 class="mb-1">Wildlife</h2>
                <p class="text-muted mb-0">Experience the thrill of the outdoors.</p>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column align-items-center gap-3">
              <img src="image1/homestay.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                <h2 class="mb-1">Homestay</h2>
                <p class="text-muted mb-0">Uncover hidden gems around every corner.</p>
            </div>
          </div>

          <div class="col-12 col-sm-6 col-md-4 mb-4">
            <div class="d-flex flex-column align-items-center gap-3">
              <img src="image1/hanggliding.jpg" class="img-fluid rounded" style="max-width: 250px; height: auto;" alt="...">
                <h2 class="mb-1">Hanggliding</h2>
                <p class="text-muted mb-0">Where every day feels like a vacation.</p>
            </div>
          </div>
        </div>
      </div>
     
    <button class="carousel-control-prev" type="button" data-bs-target="#multiItemCarousel" data-bs-slide="prev" style="bottom: 40%;">
      <span class="carousel-control-prev-icon"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#multiItemCarousel" data-bs-slide="next" style="bottom: 40%;">
      <span class="carousel-control-next-icon"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>
</div>
<!-- section 3 ends -->


<div class="container text-center">
  <div class="pt-1 mt-5 mb-5">
    <h3 style="color: black; font-weight: bold;">OUR SERVICES</h3>
  </div>

  <div class="row">
    <!-- Existing first row -->
    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="image1/currency exchange.jpg" class="card-img-top" alt="Currency Exchange">
        <div class="card-body">
          <h5 class="card-text">Currency Exchange</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="image1/flight boookinggg.jpg" class="card-img-top" alt="Flight Booking">
        <div class="card-body">
          <h5 class="card-text">Flight Booking</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="image1/holiday packages.jpg" class="card-img-top" alt="Holiday Packages">
        <div class="card-body">
          <h5 class="card-text">Holiday Packages</h5>
        </div>
      </div>
    </div>
  </div>

  <div class="row pb-5 pt-3">
    <!-- Existing second row -->
    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="image1/visa servicesss.jpg" class="card-img-top" alt="Visa Services">
        <div class="card-body">
          <h5 class="card-text">Visa Services</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="image1/hotel booking.jpg" class="card-img-top" alt="Hotel Booking">
        <div class="card-body">
          <h5 class="card-text">Hotel Booking</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="images/ticket bookingg.jpg" class="card-img-top" alt="Ticket Booking">
        <div class="card-body">
          <h5 class="card-text">Ticket Booking</h5>
        </div>
      </div>
    </div>
  </div>

  <!-- New third row of services -->
  <div class="row pb-5 pt-3">
    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="images/travelinsurance.jpg" class="card-img-top" alt="Travel Insurance">
        <div class="card-body">
          <h5 class="card-text">Travel Insurance</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="images/carrental.jpg" class="card-img-top" alt="Car Rental">
        <div class="card-body">
          <h5 class="card-text">Car Rental</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4 mb-4">
      <div class="card">
        <img src="images/tourguide.jpg" class="card-img-top" alt="Tour Guide Services">
        <div class="card-body">
          <h5 class="card-text">Tour Guide Services</h5>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- section 4 -->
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
      <!-- section 4 ends -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>