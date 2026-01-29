<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages</title>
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
                    <li class="nav-item  sc"><a class="nav-link active" style="color: blue;" aria-current="page" href="pkg">Packages</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="services">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    
    <!-- section 2 -->
    <div id="hero">
      <div class="container-fluid p-0 position-relative">
        <img src="images/china1.jpg" class="img-fluid w-100" style="height: 450px; object-fit: cover;" alt="Holiday Background">
        <div class="position-absolute top-50 start-50 translate-middle text-center">
          <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
        style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
        Packages
    </h1> 
         
          </div>
      </div>
    </div>
<!-- section 2 ends -->
<!-- section 3 -->
<div id="hero" class="mb-5">
  <div class="container mt-5 mb-5 pt-5">
      <div class="row align-items-center mt-5 pt-5 mb-5">
          <div class="col-md-6 text-center">
          <img src="images/jap4.jpg" class = "img-fluid rounded-circle" alt="">
          </div>

          <div class="col-md-6 d-flex flex-column justify-content-center my-5 my-md-0 text-center text-md-start">
           <div class="mx-0 mx-md-3 mx-lg-5">
                <h3 class="" style="font-weight: bold;">HOLIDAY SPECIAL 25% OFFER</h3>
                <p class="lead my-5" style="font-size: medium;">Whether it’s your first international trip or you have travelled abroad multiple times, planning a holiday to a distant land is always a special feeling. Our international holiday packages are well-made and hold a high reputation among customers who have been travelling with us. Here, take a look at our top international holiday packages.  </p>
           </div>
          </div>
      </div>
  </div>
</div>
<!-- section 3 ends -->

<!-- section 4 -->
<div class="container mb-5">
  <div class="row mb-5">
    <div class="">
      <h1 class="text-center pt-5" style="font-size: xx-large;color: black;">SPECIAL TRAVEL OFFER</h1>
    </div>
    <div class="row g-4">
            {{-- Display dynamic packages --}}

      @foreach($lists as $item)
      <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 h-100">
          <img class="card-img-top" src="{{ url('images/'.$item->image) }}" alt="{{ $item->image_description }}">
          <div class="card-body">
            <h3 class="card-title text-center">{{ $item->country }}</h3>

              <p class="text-center text-muted" style="font-size: 14px;">{{ $item->description }}
              </p>
              <h4 class="card-date text-center"> INR {{ number_format($item->price) }}/ per person </h4>
              <div class="d-flex justify-content-center">
              <a href="{{ route('package.show', $item->id) }}" class="btn btn-primary"> Explore </a>
            </div>
         </div>
        </div>
      </div>
      @endforeach
      


    </div>
  </div>
</div>
<!-- section 4 ends -->

<!-- section 5 -->
{{-- <div class="container-fluid py-5 px-5 mt-5 mb-5">
  <div class="pt-1 mt-5 mb-5 text-center">
    <h3 class="" style="color: black; font-weight: bold;">
      PLAN YOUR VACATION
    </h3>
  </div>
  <div class="row pt-5 mt-4 py-5 mb-5 gx-5 align-items-center mx-5" style="border: 1px solid lightseagreen;border-radius: 25px;">
    
    <div class="col-lg-6 col-md-12 mb-4">
      <form class="w-75">
        <div class="mb-3">
          <label for="Name" class="form-label">Your Name</label>
          <input type="text" class="form-control" id="name" aria-describedby="Name">
        </div>
       
        <div class="mb-3">
          <label for="Subject" class="form-label">Subject</label>
          <input type="textarea" class="form-control" id="subject" aria-describedby="emailHelp">
        </div>
      
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
    <div class="col-lg-6 col-md-12">
      <img src="images/greece.jpg" class="img-fluid w-100" style="height: 100%; max-height: 450px; border-radius: 35px; object-fit: cover;" alt="Form Image">
    </div>
  </div>
</div> --}}
<!-- section 5 ends -->
<!-- section  -->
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
      <!-- section ends -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>