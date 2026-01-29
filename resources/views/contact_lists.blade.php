



<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Dashboard Admin</title>


    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/style_1.css">

    <link rel="shortcut icon" href="assets/images/favicon.icon" />

  

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



  </head>
  <body>


    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
          
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <ul class="navbar-nav">
            {{-- <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 Lucky </li> --}}
          </ul>

          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
              
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="messageDropdown">
                    
              </div>
            </li>

        <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
              
        <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">

        </button>

          {{-- <img class="img-xs rounded-circle" src="image/face8.jpg" alt="Profile image"> --}}
          
          <i class="fa fa-caret-square-o-down" style="font-size:20px"></i>
        </a>
               
          <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">


     
              <div class="dropdown-header text-center">
                  {{-- <img class="img-md rounded-circle" src="image/face8.jpg" alt="Profile image">
                  <p class="mb-1 mt-3 font-weight-semibold">Lucky Parcels</p> --}}
              </div>
                
                <a href="/logout">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a>
              </div>

            </li>
          </ul>
          
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <!--   <i class="mdi mdi-menu"></i> -->
            <i class="fa fa-bars"></i>

          </button>

        </div>
      </nav>
      <!-- partial -->
      <!-- Section-1 End -->



      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
      
      <!--Nav Start-->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="profile-image">
                  {{-- <img class="img-xs rounded-circle" src="image/face8.jpg" alt="profile image"> --}}
                  <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                  {{-- <p class="profile-name">Lucky</p>
                  <p class="designation">Parcel</p> --}}
                </div>
              </a>
            </li>


            <li class="nav-item nav-category">Menus</li>
            <li class="nav-item">
              <a class="nav-link" href="dashboard">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Dashboard</span>
              </a>
            </li>
    
            
            <li class="nav-item">
              <a class="nav-link" href="contact_lists">
                <i class="menu-icon typcn typcn-bell"></i>
                <span class="menu-title">Contact Enquries</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="add_package">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Add Packages</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="packageslist">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Manage Package</span>
              </a>
            </li>

             
 <li class="nav-item">
              <a class="nav-link" href="adddestination">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Add Destination Package</span>
              </a>
            </li>

             <li class="nav-item">
              <a class="nav-link" href="destinationlist">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Manage Destination </span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="login">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Logout</span>
              </a>
            </li>
           
          </ul>
        </nav>
        <!--Nav End--->



      
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Dashboard</h4>
                  
                </div>
              </div>


              <div class="col-md-12">
                <div class="page-header-toolbar">
                 
                  <div class="filter-wrapper">
                    <div class="dropdown toolbar-item">
                     
                      <div class="dropdown-menu" aria-labelledby="dropdownsorting">
                        <a class="dropdown-item" href="#">Last Day</a>
                        <a class="dropdown-item" href="#">Last Month</a>
                        <a class="dropdown-item" href="#">Last Year</a>
                      </div>
                    </div>
                   
                  </div>


                 
                </div>
              </div>
            </div>




            <!-- Page Title Header Ends-->
           
            <div class="row">
              <div class="col-md-12">
                <div class="row">
                  

            
                  <div class="col-md-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">Dashboard</h4>
                          <br>           
                        </div>


      <!--Content--->
 <div class="content-wrapper d-flex align-items-center auth-bg-1 theme-one">
          <div class="row w-100">
            <div class="col-lg-6 mx-auto">
              <div class="auto-form-wrapper">

                
<h1> Welcome to Contacts lists</h1>
<h1> fetch and show  all data here</h1>


      <form action="/contact_lists" method="POST">
        @csrf
     <style>
    .contact-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-family: Arial, sans-serif;
    }

    .contact-table th,
    .contact-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .contact-table th {
        background-color: #343a40;
        color: white;
        text-transform: uppercase;
        font-size: 14px;
    }

    .contact-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .contact-table tr:hover {
        background-color: #f1f1f1;
    }

    .action-btn {
        color: white;
        background-color: #dc3545;
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 13px;
    }

    .action-btn:hover {
        background-color: #c82333;
    }
</style>

<table class="contact-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($contacts as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->message }}</td>
            <td style="text-align:center;">
                <a href="{{ url('delete/'.$item->id) }}"
                   class="action-btn"
                   onclick="return confirm('Are you sure you want to delete?')">
                    Delete
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

        </form>   


              </div></div></div></div>

    



<!----------------------------------->

                      </div>
                    </div>
                  </div>


                </div>
              </div>



          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="container-fluid clearfix">
              <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © zonemac solutions 2022</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"> <a href="#"></a> </span>
            </div>
          </footer>
        

         
       </div>
      </div>
    </div></div>  

  </div>


    <!-- plugins:js -->
    <script src="js/vendor.bundle.base.js"></script>
    
    <script src="js/vendor.bundle.addons.js"></script>

    <script src="js/off-canvas.js"></script>

    <script src="js/misc.js"></script>
    
    <script src="js/dashboard.js"></script>
 <!--  
    <script src="assets/js/shared/jquery.cookie.js" type="text/javascript"></script>  -->


  </body>
</html>


