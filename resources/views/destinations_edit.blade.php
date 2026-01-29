  

  <!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Dashboard Admin</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_1.css') }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

<div class="container-scroller">

    <!-- Navbar -->
    <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center"></div>

        <div class="navbar-menu-wrapper d-flex align-items-center">
            <ul class="navbar-nav">
                {{-- <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 Lucky</li> --}}
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                    <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                        {{-- <img class="img-xs rounded-circle" src="{{ asset('images/face8.jpg') }}" alt="Profile image"> --}}
                        <i class="fa fa-caret-square-o-down" style="font-size:20px"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                        <div class="dropdown-header text-center">
                            {{-- <img class="img-md rounded-circle" src="{{ asset('images/face8.jpg') }}" alt="Profile image"> --}}
                            {{-- <p class="mb-1 mt-3 font-weight-semibold">Lucky Parcels</p> --}}
                        </div>
                        <a class="dropdown-item" href="{{ url('logout') }}">Sign Out <i class="dropdown-item-icon ti-power-off"></i></a>
                    </div>
                </li>
            </ul>

            <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </nav>
    <!-- End Navbar -->

    <div class="container-fluid page-body-wrapper">

        <!-- Sidebar -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <ul class="nav">
                <li class="nav-item nav-profile">
                    <a href="#" class="nav-link">
                        <div class="profile-image">
                            {{-- <img class="img-xs rounded-circle" src="{{ asset('images/face8.jpg') }}" alt="profile image"> --}}
                            <div class="dot-indicator bg-success"></div>
                        </div>
                        <div class="text-wrapper">
                            {{-- <p class="profile-name">Lucky</p>
                            <p class="designation">Parcel</p> --}}
                        </div>
                    </a>
                </li>

                <li class="nav-item nav-category">Menus</li>
                <li class="nav-item"><a class="nav-link" href="{{ url('dashboard') }}"><span class="menu-title">Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('contact_lists') }}"><span class="menu-title">Contact Enquiries</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('add_package') }}"><span class="menu-title">Add Packages</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('packageslist') }}"><span class="menu-title">Manage Package</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('adddestination') }}"><span class="menu-title">Add Destination</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('destinationlist') }}"><span class="menu-title">Manage Destination</span></a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('login') }}"><span class="menu-title">Logout</span></a></li>
            </ul>
        </nav>
        <!-- End Sidebar -->

        <!-- Main Panel -->
        <div class="main-panel">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="row page-title-header">
                    <div class="col-12">
                        <div class="page-header">
                            <h4 class="page-title">Dashboard</h4>
                        </div>
                    </div>
                </div>
                <!-- End Page Header -->

                <!-- Add/Update Package Form -->
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title mb-4">Update Package</h4>

                                <div class="auto-form-wrapper">
                                   
     <h1>Welcome to Add Destinations </h1>

  <form action="{{route('destinations.update') }}" method="POST" enctype="multipart/form-data"> 
    @csrf
  <input type="hidden" name="id" value="{{ $destinations['id'] }}">
  
     <div>
       <img src="{{ url('images/'.$destinations->image) }}" style="height: 100px; width: 150px;">
            </div>
            <div class="form-group">
              <label class="label">Image</label> <div class="input-group">
                <input type="file" class="form-control" placeholder="image" name="image" value="{{ $destinations['image'] }}"required>
                <div class="input-group-append"> 
                  <span class="input-group-text"> 
                    <i class="fa fa-check-circle-o">
                      </i> 
                    </span>
                    </div> 
                  </div>
                 </div> 
    <div class="form-group"> 
      <label class="label">Country</label>
      <div class="input-group"> 
      <input type="text" class="form-control" name="country" value="{{ $destinations['country'] }}" placeholder="Name of country" required>
        <div class="input-group-append">
          <span class="input-group-text">
            <i class="fa fa-check-circle-o">
      </i>
      </span> 
    </div> </div> 
  </div>
    <div class="form-group"> 
    <label class="label"> Description </label>
      <div class="input-group">
        <input type="text" class="form-control" name="description" value="{{ $destinations['description'] }}" placeholder="Description of country" required>
        <div class="input-group-append"> 
          <span class="input-group-text">
              <i class="fa fa-check-circle-o">
              </i> 
        </span> 
      </div> 
    </div>
   </div>
       
           
        <div class="form-group"> 
        <button class="btn btn-primary submit-btn btn-block" name="btn_upload">Update</button>
        </div> 
  </form>



                                </div><!-- end form wrapper -->

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Form -->

            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid clearfix">
                    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © zonemac solutions 2022</span>
                </div>
            </footer>
        </div>
        <!-- End Main Panel -->

    </div>
</div>

<!-- JS -->
<script src="{{ asset('js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('js/vendor.bundle.addons.js') }}"></script>
<script src="{{ asset('js/off-canvas.js') }}"></script>
<script src="{{ asset('js/misc.js') }}"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>

</body>
</html>
