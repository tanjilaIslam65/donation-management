<?php
if(isset($_SESSION['userId'])){
  header("location: dashboard");
}
if(isset($_POST['email']) && isset($_POST['password'])){
  if($_POST['email'] == "dmproject@mail.com" && $_POST['password'] == "123"){
    $_SESSION['userId'] = 1;
    $_SESSION['userEmail'] = "dmproject@mail.com";
    // $userId = 1;
    // $userEmail = $_POST['email'];
    header("location: dashboard");
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login</title>
  <!-- base:css -->
  <link rel="stylesheet" href="dist/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="dist/cssv/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="dist/css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="dist/images/favicon.png" />
</head>

<body>
  <div class="login-page">
    <div class="card">
      <div class="content-wrapper d-flex align-items-center justify-content-center">
        <div class="card">
         <div class="card-body login-card-body">
            <!-- <div class="auth-form-dark text-left py-5 px-4 px-sm-5"> -->
              <div class="brand-logo">
                <img src="dist/images/logo.png" alt="logo">
              </div>
              <h4>Hello! let's get started</h4>
              <h2 class="font-weight-bold ">Login </h2>
              <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="form-group mb-3">
                  <label for="email">Email</label>
                  <input type="email" name="email" class="form-control" value="dmproject@mail.com" >
                </div>
                <div class="form-group mb-3">
                  <label for="password">Password</label>
                  <input type="password" name="password" class="form-control " value="123"  >
                </div>
                <div class="mt-3">
                  <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">LOG IN</button>
                </div>
                <div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input">
                      Keep me signed in
                    </label>
                  </div>
                  <a href="#" class="auth-link text-black">Forgot password?</a>
                </div>
                <div class="mb-2">
                  <button type="button" class="btn btn-block btn-facebook auth-form-btn">
                    <i class="mdi mdi-facebook mr-2"></i>Connect using facebook
                  </button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Don't have an account? <a href="register.html" class="text-primary">Create</a>
                </div>
              </form>
            </div>
          </div>
        <!-- </div> -->
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="/dist/vjs/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="/dist/js/off-canvas.js"></script>
  <script src="/dist/js/hoverable-collapse.js"></script>
  <script src="/dist/js/template.js"></script>
  <!-- endinject -->
</body>
</html>
