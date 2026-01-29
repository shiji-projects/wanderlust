<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
<link rel="stylesheet" href="{{ asset('style.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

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
                    <li class="nav-item sc"><a class="nav-link active" aria-current="page"  style="color: blue;" href="/">Home</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="about">About</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="dest">Destinations</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="pkg">Packages</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="services">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
<!-- section_1 End-->

<!-- section_2 -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">
        
    <!-- indicators/dots -->
<div class="carousel-indicators">
     <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
     <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
     <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
</div>

 <div class="carousel-inner">
    <div class="carousel-item active" style="height: 100vh;">     
    <img src="images/japan.jpg" alt="car" class="img-fluid" style="width: 100%; height: 100vh;">
    <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
            style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
      JAPAN</h1> 
    <div class="carousel-caption d-none d-md-block">
      </div>

    </div>
    <div class="carousel-item">
    <img src="images/thailand2.jpg" alt="car" class="img-fluid" style="width: 100%; height: 100vh;">
    <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded"         style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
      THAILAND</h1> 
    </div>
    <div class="carousel-item">
    <img src="images/uk.jpg" alt="car" class="img-fluid" style="width: 100%; height: 100vh;">
    <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded"         style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
      UK</h1> 
    </div>
      UK</h1> 
    </div> 
</div>

<!-- left and right controls / icons -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- section 2 End -->
<!-- section 3 -->
<section id="hero" class="py-5"> 
    <div class="container py-5">
      <div class="row align-items-center gy-5 h-100">
        
        <div class="col-12 col-md-6 text-center">
          <img src="images/brazil1.jpg" class="img-fluid br" alt="woman waliking">
        </div>
  
        <div class="col-12 col-md-6">
          <h1 class="offer display-5" style="font-weight: 400;">HOLIDAY SPECIAL 25% OFFER</h1>
          <p class="my-5 para" style="text-align: justify;">
            Whether it’s your first international trip or you have travelled abroad multiple times, planning a holiday to a distant land is always a special feeling. Our international holiday packages are well-made and hold a high reputation among customers who have been travelling with us. Here, take a look at our top international holiday packages.
          </p>
        </div>
      </div>
    </div>
  </section>
  
<!-- section 3 end -->


<!-- section 4 -->
<div class="py-1 bg-white">
  <div class="container text-center mb-5">
    <h1 class="destination">DESTINATIONS</h1>
  </div>

  <div class="container">
    <div class="row g-4">
  
  
      {{-- dynamic section for destinations in index page --}}

        @foreach($destinations as $destination)
        <div class="col-12 col-sm-6 col-lg-3">
          <div class="card h-100 text-center p-3">
            <img src="{{ asset('images/'.$destination->image) }}" class="mx-auto img-fluid zoom rounded-circle"style="width: 200px; height: 200px; object-fit: cover;" 
                alt="{{ $destination->image_description }}">
                
            <div class="card-body">
              <h5 class="card-title">{{ $destination->country }}</h5>
              <p class="card-text">{{ $destination->description }} </p>
              {{-- <a href="#" class="btn btn-primary">Explore</a> --}}
              {{-- <a href="{{ route('destination.show', $destination->id) }}" class="btn btn-primary">Explore</a> --}}


            </div>
          </div>
        </div>
        @endforeach 
    </div>
  </div>
</div>

<!-- section 4 end -->
  <!-- section 5 -->
     <div class="container-fluid py-0">
    <h1 class="pt-5 text-center text-uppercase" style="font-size: 2.5rem; color: black;">About</h1>
  <div class="container-fluid mt-1 mb-5 py-0">
    <h3 class="pt-5 text-center text-uppercase" style="color: black;">
      Hello, our agency has been present <br>best in the market
    </h3><br>
  
    <div class="row pt-5 mt-4 mx-5 align-items-center">
      <div class="col-lg-5 col-md-12 mb-4">
        <p style="text-align: justify;">
          At Wanderlust Travels, we believe that travel is more than just visiting new places — it's about creating meaningful experiences, discovering new cultures, and making memories that last a lifetime. 
          Our agency has been a trusted name in the travel industry, known for curating exceptional journeys that match every traveler’s dream. From exotic island getaways and mountain escapes to cultural city tours and luxury cruises,
          With a team of passionate travel experts, we go beyond the ordinary to design trips that are seamless, exciting, and tailored to your preferences. Whether you’re seeking adventure, relaxation, or a mix of both, our itineraries are carefully crafted to balance comfort with discovery.

We partner with the best airlines, hotels, and local guides to ensure that every detail of your journey is handled with care. From visa assistance and travel insurance to 24/7 customer support, we take pride in offering reliable services that give you peace of mind.
At Wanderlust Travels, our mission is to make travel accessible, enjoyable, and unforgettable for everyone. Wherever your dream destination lies — be it the bustling streets of Tokyo, the romantic canals of Venice, or the serene beaches of the Maldives — we are here to turn your travel dreams into reality.
        
        </p>
      </div>
      <div class="col-lg-1"></div>
      <div class="col-lg-6 col-md-12 pb-3">
        <img src="images/turkey5.jpg" class="img-fluid" style="height:400px; width: 500px; border-radius: 35px; object-fit: cover;">
      </div>
    </div>
  </div>
     </div>

  <!-- section 5 ends -->
   <!-- section 6 -->
<div class="container mb-5">
      <h1 class="pt-5 text-center text-uppercase" style="font-size: 2.5rem; color: black;">Packages</h1>

  <div class="row mb-5">
    <div class="">
      <h1 class="text-center pt-5" style="font-size: xx-large;color: black;">SPECIAL TRAVEL OFFER</h1>
    </div>
    {{-- <div class="row g-4">
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 h-100"> --}}

      {{-- dynamic section for packages in index page --}}
   @foreach($packages as $package)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 h-100">
          <img class="card-img-top" src="{{ asset('images/'.$package->image) }}" alt="{{ $package->image_description }}">
          <div class="card-body">
            <h3 class="card-title text-center">{{ $package->country }}</h3>
              <p class="text-center text-muted" style="font-size: 14px;">{{ $package->description }}
              </p>
              <h4 class="card-date text-center"> INR {{ number_format($package->price) }}/ per person </h4>
            <div class="d-flex justify-content-center">
              <a href="{{ route('package.show', $package->id) }}" class="btn btn-primary"> Explore </a>
            </div>
         </div>
        </div>
      </div>
      @endforeach
      </div>
      </div>
      </div>
   <!-- section 6 ends -->




<!-- section 7 -->
<div class="container text-center pt-1">
  <div class="pt-5 mt-2 mb-5">
    <h1 class="" style="color: black; font-weight: bold;">
       SERVICES
    </h1>
  </div>
<div class="row">
<div class="col-12 col-sm-6 col-md-4 mb-4">
<div class="card">
  <img src="image1/currency exchange.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-text">Currency Exchange</h5>
  </div>
</div>
</div>

<div class="col-12 col-sm-6 col-md-4 mb-4">
  <div class="card">
    <img src="image1/flight boookinggg.jpg" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-text">Flight Booking</h5>
    </div>
  </div>
  </div>
  <div class="col-12 col-sm-6 col-md-4 mb-4">
    <div class="card">
      <img src="image1/holiday packages.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-text">Holiday Packages</h5>
      </div>
    </div>
    </div>
    </div>
</div>

<!-- section 7 ends -->
<!-- section 6 -->
<section class="testimonial text-center mt-5" 
   style="background-image: url('images/birdseye.jpg'); 
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat;">
  <div class="container">

      <div class="heading white-heading">
          Testimonial
      </div>
<div id="testimonial4"
     class="carousel slide testimonial4_indicators testimonial4_control_button"
     data-bs-ride="carousel"
     data-bs-pause="hover"
     data-bs-interval="5000">
       
          <div class="carousel-inner" role="listbox">
              <div class="carousel-item active">
                  <div class="testimonial4_slide">
                      <img src="images/couple.jpg" class="img-circle img-responsive" />
                      <p>Wanderlust Travel made our honeymoon unforgettable! From booking our flights to curating unique local experiences, everything was seamless. The personalized attention and thoughtful touches along the way truly made us feel special. We’ll definitely book our next adventure with them!”
                      </p>                      
                      <h4>Priya & Anish</h4>
                  </div>
              </div>
              <div class="carousel-item">
                  <div class="testimonial4_slide">
                      <img src="https://i.ibb.co/8x9xK4H/team.jpg" class="img-circle img-responsive" />
                      <p>Planning a family vacation with kids isn’t easy, but Wanderlust Travel took care of every detail! The resorts were kid-friendly, the itinerary was well-paced, and the travel support was outstanding. We made memories that will last a lifetime.”
                      </p>                      
                      <h4>Kapoor's family</h4>
                  </div>
              </div>
              <div class="carousel-item">
                  <div class="testimonial4_slide">
                      <img src="images/lady1.jpg" class="img-circle img-responsive" />
                      <p>“As a solo traveler, I wanted safety and adventure—and Wanderlust delivered both. The local guides were knowledgeable and friendly, and I met amazing people along the way. It was the most enriching experience of my life.”
                      </p>                      
                      <h4>Meera.S</h4>
                  </div>
              </div>
          </div>
          <a class="carousel-control-prev" href="#testimonial4" role="button" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
</a>

<a class="carousel-control-next" href="#testimonial4" role="button" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
</a>

      </div>
  </div>
</section>
<!-- section  ends -->






  <!-- section 7 -->
   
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
<!-- section 7 end -->



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>