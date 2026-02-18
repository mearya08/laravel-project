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

  <style>
    .navbar .dropdown-toggle::after {
      display: none !important;
    }

  </style>
  </head>

  <body>


    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
          
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <ul class="navbar-nav">
            <li class="nav-item font-weight-semibold d-none d-lg-block">Help : +91 Lucky </li>
          </ul>

          <ul class="navbar-nav ml-auto">
            <!-- <li class="nav-item dropdown">
              
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="messageDropdown">
                    
              </div>
            </li> -->

            <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                  
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <!-- </button> -->
                <img class="img-xs rounded-circle" src="images/lg.png" alt="Profile image">          
                <i class="fa fa-caret-square-o-down" style="font-size:20px"></i>
              </a>
                    
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="images/lg.png" alt="Profile image">
                  <p class="mb-1 mt-3 font-weight-semibold">Green Valley</p>
                </div>
                      
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="dropdown-item">
                    Sign Out <i class="dropdown-item-icon "></i>
                  </button>
                </form>  
                    <!-- <a class="dropdown-item">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a> -->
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
                  <img class="img-xs rounded-circle" src="images/lg.png" alt="profile image">
                  <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                  <p class="profile-name">Green Valley</p>
                  <p class="designation">Resorts</p>
                </div>
              </a>
            </li>


            <li class="nav-item nav-category">Menus</li>
            <!-- <li class="nav-item">
              <a class="nav-link" href="dashboard.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Dashboard</span>
              </a>
            </li> -->
    
            
            <li class="nav-item">
              <a class="nav-link" href="{{ route('contact.enquiry') }}">
                <i class="menu-icon typcn typcn-bell"></i>
                <span class="menu-title">Contact Enquries</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.package.create') }}">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Add Packages</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.package.index') }}">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">View Packages</span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.bookings') }}">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Booking Request</span>
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.booked-list') }}">
                <i class="menu-icon typcn typcn-user-outline"></i>
                <span class="menu-title">Confirmed Bookings</span>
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
                  <!-- <h4 class="page-title">Dashboard</h4> -->
                  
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
                          <!-- <h4 class="card-title mb-0">Dashboard</h4> -->
                          <br>           
                        </div>


      <!--Content--->
 <div class="content-wrapper d-flex align-items-center auth-bg-1 theme-one">
          <div class="row w-100">
            <div class="col-lg-6 mx-auto">
              <div class="auto-form-wrapper">

                <h1>Welcome to Dashboard</h1>



        <!-- <form action="#">
                  <div class="form-group">
                    <label class="label">LR No</label>
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="LR No">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          
                           <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                   <div class="form-group">
                    <label class="label">Date Of Parcel Arrived</label>
                    <div class="input-group">
                      <input type="Date" class="form-control" placeholder="Date Of Parcel Arrived">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                 
                  <div class="form-group">
                    <label class="label">Name</label>
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Name of Parcel">
                      <div class="input-group-append">
                        <span class="input-group-text">
                         <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                   <div class="form-group">
                    <label class="label">Quantity</label>
                    <div class="input-group">
                      <input type="number" class="form-control" placeholder="Quantity">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                    <div class="form-group">
                    <label class="label">Payment Topay/Paid</label>
                    <div class="input-group">
                      <select class="form-control">
                        <option>Topay</option>
                        <option>Paid</option>
                      </select>
                      <div class="input-group-append">
                        <span class="input-group-text">
                         <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                   <div class="form-group">
                    <label class="label">Amount</label>
                    <div class="input-group">
                      <input type="number" class="form-control" placeholder="Amount">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                 

                 <div class="form-group">
                    <label class="label">Report</label>
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Report">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="fa fa-check-circle-o"></i>
                        </span>
                      </div>
                    </div>
                  </div>


                  <div class="form-group">
                    <button class="btn btn-primary submit-btn btn-block">Submit</button>
                  </div>
           
                </form> -->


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
              <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © Green Valley Resorts 2025</span>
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