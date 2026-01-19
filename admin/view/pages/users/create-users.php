<?php 
require_once("models/users.class.php");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role_name = $_POST['role_name'];

    $user = new DbUsers(null,$name, $email, $role_name);
    $result = $user->create();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create user</title>
</head>
<body>
      
    <div class="container">
        <h1>Create User</h1>
         <a href="manage-users" class="btn btn-primary mb-3">Back</a>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group mb-3">
              <label for="role_name" class="form-label">Role_name</label>
              <input type="text" class="form-control" name="role_name" id="role_name">
            </div>
             <!-- <div class="form-group mb-3">
                 <label for="phone" class="form-label">Phone</label>
                   <input type="text" class="form-control" name="phone" id="phone">
             </div> -->
            <!-- <div class="form-group mb-3">
                  <label for="role_id" class="form-label">Role Id</label>
                  <input type="text" class="form-control" name="role_id" id="role_id">
                 </div>
            <div class="form-group mb-3">
                 <label for="status" class="form-label">Status</label>
                   <input type="text" class="form-control" name="status" id="status">
             </div> -->
            <div>
                 <button type="submit" class="btn btn-primary">Submit</button>    
            </div>
            <h3 class="text-success"><?php echo $result; ?></h3>
        </form>
    </div>
</body>
</html>