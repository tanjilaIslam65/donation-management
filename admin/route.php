<?php
if(isset($_GET['page'])) {
   $page = $_GET['page'];
   // echo "<h1>$page</h1>";
   if($page == "dashboard") {
      include_once('view/pages/dashboard.php');
   }elseif($page == "home") {
      include_once('view/pages/home.php');
   }elseif($page == "users") {
      include_once('view/pages/users.php');
   }elseif($page == "manage-users") {
      include_once('view/pages/users/manage-users.php');
   }elseif($page == "create-users") {
      include_once('view/pages/users/create-users.php');
   }elseif($page == "details-users") {
      include_once('view/pages/users/details-users.php');
   }elseif($page == "manage-roles"){
      include_once('view/pages/roles/manage-roles.php');
   }elseif($page == "create-roles"){
      include_once('view/pages/roles/create-roles.php');
   }elseif($page == "login"){
      include_once('view/pages/login.php');
   }elseif($page == "categories"){
      include_once('view/pages/categories/manage-categories.php');
   }elseif($page == "create-categories"){
      include_once('view/pages/categories/create-categories.php');
   }elseif($page == "donors"){
      include_once('view/pages/donors/manage-donors.php');
   }elseif($page == "create-donors"){
      include_once('view/pages/donors/create-donors.php');
   }elseif($page == "receivers"){
      include_once('view/pages/receivers/manage-receivers.php');
   }elseif($page == "create-receivers"){
      include_once('view/pages/receivers/create-receivers.php');
   }elseif($page == "donations"){
      include_once('view/pages/donations/manage-donations.php');
   }elseif($page == "create-donation"){
      include_once('view/pages/donations/create-donation.php');
   }elseif($page == "manage-donations"){
      include_once('view/pages/donations/manage-donations.php');
   }elseif($page == "donation-for-food"){
      include_once('view/pages/donation_categories/donation-for-food.php');
   }elseif($page == "donation-for-orphanage"){
      include_once('view/pages/donation_categories/donation-for-orphanage.php');
   }elseif($page == "donation-for-medical-aid"){
      include_once('view/pages/donation_categories/donation-for-medical-aid.php');
   }elseif($page == "donation-for-education"){
      include_once('view/pages/donation_categories/donation-for-education.php');
   }elseif($page == "donation-for-sadakah"){
      include_once('view/pages/donation_categories/donation-for-sadakah.php');
   }elseif($page == "donation-form"){
      include_once('view/pages/donations/donation-form.php');
   }elseif($page == "donation-invoice"){
      include_once('view/pages/donations/donation-invoice.php');
   }else{
      include_once('view/pages/404.php');
   }
}else{
   include_once('view/pages/dashboard.php');
}
?>