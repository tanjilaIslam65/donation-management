<?php
session_start();
include("config/base.php");
include("config/db.php");
// $result = $db->query("select * from dbase_users");
// print_r($result);
// $_SESSION['user_id'] = 1;
// echo "<h1>home</h1>";
// unset($_SESSION['userId']);
if(!isset($_SESSION['userId'])) {
    include_once('view/pages/login.php');
}else{
    // include("route.php");

?>
<?php
//  ob_start();
if(isset($_POST['logout'])) {
  unset($_SESSION['userId']);
  // session_unset();
  session_destroy();
  header("location: login");  
}
?>
<!DOCTYPE html>
<html lang="en">
<?php include('view/layout/head.php');?> 
<body>
  <div class="container-scroller d-flex">
    <!-- partial:./partials/_sidebar.html -->
     <?php include('view/layout/sidebar.php');?> 
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:./partials/_navbar.html -->
      <?php include('view/layout/navbar.php');?> 
      <!-- partial -->
      <div class="main-panel">
        <?php include 'route.php'; ?>
          <?php include('view/layout/footer.php');?> 
          <!-- row end -->
        </div>
         

        <!-- content-wrapper ends -->
       
        <!-- partial:./partials/_footer.html -->
       
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- base:js -->
<?php include('view/layout/foot.php');?> 
</body>

</html>
<?php } ?>