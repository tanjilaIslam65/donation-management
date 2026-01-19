<?php
require_once("models/users.class.php");
$item = [];
if (isset($_GET["id"])) {
    $item = DbUsers::readById($_GET["id"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div class="m-4">
        <h1>Details of Users</h1>
          <a href="create-users" class="btn btn-primary mb-3">Create Users</a><br>  
      </div>
      <?php if (!empty($item)) { ?>
    <table border="2" class="table table-striped">
        <thead>
           <tr>
                <th><h6>ID</h6></th>
                <th><h6>Name</h6></th>
                <th><h6>Email</h6></th>
                <th><h6>Role_name</h6></th>
             
            </tr>       
        </thead>
        <tbody>
            <!-- <?php $items = DbUsers::allItems();
            // print_r($items);
       
             ?> -->
            <tr>
                <td><?php echo $items["id"]; ?></td>
                <td><?php echo $items["name"]; ?></td>
                <td><?php echo $items["email"]; ?></td>
                <td><?php echo $items["rolename"]; ?></td>
            </tr>
          
        </tbody>

    </table>
    <?php }else {
        echo "<p>No data found.</p>";
    } ?>
</body>
</html>