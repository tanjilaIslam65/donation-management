<?php 
require_once("models/roles.class.php");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role_id = $_POST['role_details'];
    $status = $_POST['status'];

    $role = new DbRoles(null, $name, $role_details, $status);
    $result = $role->create();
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
        <h1>Create Role</h1>
         <a href="manage-roles" class="btn btn-primary mb-3">Back</a>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="role_details" class="form-label">Role_details</label>
                <input type="text" class="form-control" id="role_details" name="role_details" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <input type="text" class="form-control" id="status" name="status" required>
            </div>
            <div>
                 <button type="submit" class="btn btn-primary">Submit</button>    
            </div>
            <h3 class="text-success"><?php echo $result; ?></h3>
        </form>
    </div>
</body>
</html>