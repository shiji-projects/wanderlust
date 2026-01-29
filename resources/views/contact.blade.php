<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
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
                    <li class="nav-item sc"><a class="nav-link" style="color: black;" href="services">Services</a></li>
                    <li class="nav-item sc"><a class="nav-link active" style="color: blue;" aria-current="page" href="contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- section 1 ends -->

  <!-- section 2 -->
  <div id="hero">
    <div class="container-fluid p-0 position-relative">
      <img src="images/beach.jpg" class="img-fluid w-100" style="height: 450px; object-fit: cover;" alt="Beautiful Bali Gate">
       <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
        style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
        Contact Us
    </h1> 
    </div>
  </div>
  <!-- section 2 ends -->
<!-- section 3 -->
<div class="container-fluid py-5 px-5 mt-5 mb-5">
  <div class="row pt-5 mt-4 py-5 mb-5 gx-5 align-items-center mx-5" style="border: 1px solid lightseagreen;border-radius: 25px;">
    
    <div class="col-lg-6 col-md-12 mb-4">

      <form class="w-75" action="/contact" method="POST">
        @csrf
        <div class="mb-3">
          <label for="Name" class="form-label" >Your Name</label>
          <input type="text" name="name" class="form-control" id="name" aria-describedby="Name">
        </div>
        <div class="mb-3">
          <label for="Email" class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
        </div>
       
        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <input type="textarea" class="form-control" id="message"  name="message" aria-describedby="emailHelp">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>

      
    </div>
    <div class="col-lg-6 col-md-12">
      <img src="images/brazil.jpg" class="img-fluid w-100" style="height: 100%; max-height: 450px; border-radius: 35px; object-fit: cover;" alt="Form Image">
    </div>
  </div>
</div>
<!-- section 3 ends -->

<!-- section 4 -->
<div>
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2773673.993544941!2d-123.52196076758581!3d47.24267855976143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5485e5ffe7c3b0f9%3A0x944278686c5ff3ba!2sWashington%2C%20USA!5e0!3m2!1sen!2sin!4v1746521000195!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<!-- secction 4 ends -->

<!-- section 5 -->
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
      <!-- section 5 ends -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js'></script>
<script src='https://maxcdn.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js'></script>
</body>
</html>