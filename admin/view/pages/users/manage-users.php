<?php 
require_once("models/users.class.php");

$msg = "";
if(isset($_POST['delete_id'])) {
  $id = $_POST['delete_id'];
  $msg = DbUsers::delete($id);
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
        <h1>Manage Users</h1>
          <a href="create-users" class="btn btn-primary mb-3">Create Users</a><br>  
      </div>
    <table  class="table table-striped m-4">
        <thead>
           <tr>
                <th><h6>ID</h6></th>
                <th><h6>Name</h6></th>
                <th><h6>Email</h6></th>
                <th><h6>Role_name</h6></th>
                <th><h6>Actions</h6></th>
            </tr>
            
        </thead>
        <tbody>
            <?php $items = DbUsers::allItems();
            // print_r($items);
            foreach($items as $user){ 
             ?>
            <tr>
                <td><?php echo $user["id"]; ?></td>
                <td><?php echo $user["name"]; ?></td>
                <td><?php echo $user["email"]; ?></td>
                <td><?php echo $user["rolename"]; ?></td>
               
                <td class="d-flex gap-2">                     
                    <form action="details-users" method="get">
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <input type="submit" class="btn btn-info" value="Details">
                    </form>
        
                    <form action="products-edit" method="get">
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <input type="submit" class="btn btn-primary" value="   Edit  ">
                    </form>
                    <form method="post">
                        <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                        <input type="submit" class="btn btn-danger" value="Delete">
                    </form>
        
                </td>

            <?php echo  "</tr>"; } ?>
        </tbody>

    </table>
</body>
</html>