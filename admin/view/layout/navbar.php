
 <nav class="navbar col-lg-12 col-12 px-0 py-0 py-lg-4 d-flex flex-row">
        <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <!-- <span class="mdi mdi-menu"></span> -->
          </button>
          <div class="navbar-brand-wrapper">
            <a class="navbar-brand brand-logo" href="home.php"><img src="dist/images/logo.png" alt="logo"/></a>
            <a class="navbar-brand brand-logo-mini" href="home.php"><img src="dist/images/logo.png" alt="logo"/></a>
          </div>
          <h4 class="font-weight-bold mb-0 d-none d-md-block mt-1">Welcome To Our Donation Management System</h4>
          <ul class="navbar-nav navbar-nav-right">
       
            <!-- <li class="nav-item dropdown mr-2">
              <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center" id="notificationDropdown" href="#" data-toggle="dropdown">
               
              </a>
              
            </li> -->
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
        <div class="navbar-menu-wrapper navbar-search-wrapper d-none d-lg-flex align-items-center">
          <ul class="navbar-nav mr-lg-2">
            <li class="nav-item nav-search d-none d-lg-block">
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Search Here..." aria-label="search" aria-describedby="search">
              </div>
            </li>
          </ul>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                <img src="dist/assets-image/newpic.jpg" alt="profile"/>
                <span class="nav-profile-name">Tanjila Islam</span>
              </a>
            </li>
            <li class="nav-item">
                <form method="post" class="form-control">
                  <input type="hidden" name="logout" value="0">
                  <input type="submit"class="btn btn-info" value= "Logout">
                </form>
            </li>
          </ul>
        </div>
      </nav>