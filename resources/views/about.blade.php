<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="style.css">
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
                <li class="nav-item"><a class="nav-link sc" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link active sc" style="color: blue;" aria-current="page" href="about">About</a></li>
                <li class="nav-item sc"><a class="nav-link" style="color: black;" href="dest">Destinations</a></li>
                <li class="nav-item sc"><a class="nav-link" style="color: black;" href="pkg">Packages</a></li>
                <li class="nav-item"><a class="nav-link sc" style="color: black;" href="services">Services</a> </li>
                <li class="nav-item"><a class="nav-link sc" style="color: black;" href="contact">Contact</a></li>
              </ul>
              
            </div
        </div>
    </nav>
<!-- section_1 End-->

<!-- section 2 -->
<div id="hero">
    <div class="container-fluid p-0 position-relative">
      <img src="images/maldives1.jpg" class="img-fluid w-100" style="height: 450px; object-fit: cover;" alt="Beautiful Bali Gate">
       <h1 class="position-absolute top-50 start-50 translate-middle px-3 py-2 rounded" 
        style="color: white; font-weight: 900; background: rgba(0,0,0,0.5);">
        About Us
    </h1> 
    </div>
  </div>
  
  <!-- section 2 end -->


<!-- section 3 -->
<div class="container-fluid py-5 mt-5 mb-5">
  <h1 class="pt-5 text-center text-uppercase" style="font-size: 2.5rem;">
    Hello, our agency has been present <br>best in the market
  </h1><br>

  <div class="row pt-5 mt-4 mx-5 align-items-center">
    <div class="col-lg-5 col-md-12 mb-4">
      <p style="text-align: justify;">
        At Wanderlust Travels, we believe that travel is more than just visiting new places — it's about creating meaningful experiences, discovering new cultures, and making memories that last a lifetime. Our agency has been a trusted name in the travel industry, known for curating exceptional journeys that match every traveler’s dream. From exotic island getaways and mountain escapes to cultural city tours and luxury cruises,
        <br><br>
        Our team of experienced travel consultants works closely with clients to craft customized itineraries that suit their interests, schedule, and budget. We partner with top airlines, hotels, and local guides to ensure seamless travel experiences from start to finish. Whether you're planning a romantic honeymoon, a family vacation, or a solo adventure, Wanderlust Travels is your gateway to the world — reliable, passionate, and always ready to take you somewhere unforgettable.
        <br><br>
        At Wanderlust Travels, we turn your travel dreams into unforgettable experiences. With a passion for exploration and a commitment to excellence, our agency has proudly served adventurers and vacationers for years. Whether you're seeking serene beaches, thrilling adventures, or cultural discoveries, we offer tailor-made travel solutions to suit your style and budget.
      </p>
    </div>
    <div class="col-lg-1"></div>
    <div class="col-lg-6 col-md-12 bg-light">
      <img src="images/jap1.jpg" class="img-fluid w-100 shadow-lg p-3" style="height: 500px; border-radius: 35px; object-fit: cover;">
    </div>
  </div>
</div>


<div class="container features-section">
  <div class="row gx-4 gy-5">
    <!-- Feature 1: Affordable Price -->
    <div class="col-lg-4 col-md-6 feature-card text-center">
      <img src="images/dollar_9625288.png" class="feature-img" alt="Affordable Price" />
      <h4>AFFORDABLE PRICE</h4>
      <p>Our mission is to make world exploration accessible to everyone by offering budget-friendly tour packages. We believe that unforgettable adventures shouldn’t come with an overwhelming price tag. By partnering with trusted providers and carefully curating every detail, we ensure you get the best value without compromising on quality. With us, your dream vacation is always within reach—affordable, enjoyable, and stress-free.</p>
    </div>

    <!-- Feature 2: Best Destination -->
    <div class="col-lg-4 col-md-6 feature-card text-center">
      <img src="images/placeholder_13107900.png" class="feature-img" alt="Best Destination" />
      <h4>BEST DESTINATION</h4>
      <p>From the sun-kissed beaches of Bali to the majestic peaks of the Swiss Alps, and the vibrant streets of Marrakech to the serene temples of Kyoto. Our curated journeys take you to places that inspire wonder and joy. Whether you crave adventure, cultural immersion, or peaceful escapes, we connect you to the world’s most extraordinary experiences. Every destination is handpicked to ensure you discover not just the sights, but also the soul of each place you visit.</p>
    </div>

    <!-- Feature 3: Personal Service -->
    <div class="col-lg-4 col-md-6 feature-card text-center">
      <img src="images/operator_12832754.png" class="feature-img" alt="Personal Service" />
      <h4>PERSONAL SERVICE</h4>
      <p>Our personalized service means we listen to your preferences, understand your needs, and craft travel experiences that feel truly your own. From the moment you reach out to us until you return home, we’re with you every step of the journey. Whether it’s customizing itineraries, arranging special requests, or offering insider tips, our goal is to make your trip seamless and unforgettable. With us, you’re not just another traveler—you’re a valued guest whose journey matters.</p>
    </div>
  </div>
</div>

<!-- Embedded CSS -->
<style>
.features-section {
  margin-top: 40px;
  margin-bottom: 40px;
}

.feature-card h4 {
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 15px;
}

.feature-card p {
  line-height: 1.6;
  font-size: 0.95rem;
}

.feature-img {
  height: 150px;
  width: 150px;
  max-width: 100%;
  margin-bottom: 15px;
  transition: transform 0.3s;
}

.feature-img:hover {
  transform: scale(1.05);
}

@media (max-width: 767px) {
  .feature-card {
    text-align: center;
  }
}
</style>





<!-- section 3 end -->



<!-- section 4 -->
 <section id="our-team" class="bg-light my-5 py-2">
    <div class="container py-2 my-5">
      <h1 class="text-center mb-5">MEET OUR TEAM</h1>
      <div class="row g-4">
  
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="card h-100 text-center p-4 shadow">
            <img src="images/indoor-shot-attractive-redhead-young-female-office-worker-with-hair-bun-posing-studio-wall.jpg" class="rounded-circle mx-auto mb-3 img-fluid" 
                 alt="Team Member 1" 
                 style="width: 220px; height: 200px; object-fit: cover;">
            <h5 class="mb-0">Ananya Mehra</h5>
            <small class="text-muted">Founder & CEO</small>
            <p class="mt-3 text-muted">“Our mission is to craft unforgettable travel experiences for every kind of explorer.”</p>
          </div>
        </div>
  
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="card h-100 text-center p-4 shadow">
            <img src="images/young-female-smiling-studio.jpg" 
                 class="rounded-circle mx-auto mb-3 img-fluid" 
                 alt="Team Member 2" 
                 style="width: 220px; height: 200px; object-fit: cover;">
            <h5 class="mb-0">Radhika Verma</h5>
            <small class="text-muted">Head of Operations</small>
            <p class="mt-3 text-muted">“From planning to support, we ensure smooth travels and happy memories.”</p>
          </div>
        </div>
  
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="card h-100 text-center p-4 shadow">
            <img src="images/serious-man-formal-jacket-tie-standing-camera.jpg" 
                 class="rounded-circle mx-auto mb-3 img-fluid" 
                 alt="Team Member 3" 
                 style="width: 220px; height: 200px; object-fit: cover;">
            <h5 class="mb-0">Sanan Sheikh</h5>
            <small class="text-muted">Travel Consultant</small>
            <p class="mt-3 text-muted">“I love helping travelers find the perfect destinations and create dream vacations.”</p>
          </div>
        </div>
  
      </div>
    </div>
  </section>
  
  <!-- section 4 end -->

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
          <p><a href="#" class="text-light" style="text-decoration: none;">Destinations</a></p>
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

</body>
</html>