<?php 
require_once("models/donations.class.php");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $amount = $_POST['amount'];
    $phone = $_POST['phone'];
    $category_id = $_POST['category_id'];
    $donor_id = $_POST['donor_id'];
    $description = $_POST['description'];
  
    $user = new DbDonations(null, $name, $amount,$phone, $category_id, $donor_id= null, $description=null);
    $result = $user->createDonation();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Donations</title>
</head>
<body>
    <div class="container">
        <div>
             <h1 style="color: green" >Make a Donation</h1>
             <a href="dashboard" class="btn btn-primary mb-3">Back</a>
        </div>
      
        <form action="" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="text" class="form-label">Amount</label>
                <input type="text" class="form-control" id="amount" name="amount" required>
            </div>
             <div class="form-group mb-3">
                 <label for="phone">Phone</label>
                   <input type="text" class="form-control" name="phone" id="phone">
             </div>
            <div class="form-group mb-3">
                  <label for="category_id">Category Id</label>
                  <input type="text" class="form-control" name="category_id" id="category_id">
                 </div>
            <div class="form-group mb-3">
                  <label for="donor_id">Donor Id</label>
                  <input type="text" class="form-control" name="donor_id" id="donor_id">
                 </div>
            <div class="form-group mb-3">
                 <label for="description">Description</label>
                   <input type="text" class="form-control" name="description" id="description">
             </div>
            <div>
                 <button type="submit" class="btn btn-primary">Submit</button>    
            </div>
            <h3 class="text-success"><?php echo $result; ?></h3>
        </form>
    </div>
</body>
</html>