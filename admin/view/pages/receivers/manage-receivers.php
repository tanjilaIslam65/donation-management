<?php 
include_once("models/receivers.class.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>  
    <a href="create-users" class="btn btn-primary mb-3">Create User</a><br> 
    <table class="table table-striped">
         <h3>Manage Receivers</h3>
        <thead>
             <tr>
            <th>ID</th>
            <th>Name</th>       
            <th>Email</th>       
            <th>Phone</th>       
            <th>Role</th>       
            <th>Address</th>       
            <th>Status</th>          
            <th>Created At</th>          
            <th>Actions</th>          
             </tr>
        </thead>
        <tbody>
            <?php $role = DbReceivers::allItems();
            foreach($role as $item) { ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['email']; ?></td>
                <td><?php echo $item['phone']; ?></td>
                <td><?php echo $item['role_id']; ?></td>
                <td><?php echo $item['address']; ?></td>
                <td><?php echo $item['status']; ?></td>
                <td><?php echo $item['created_at']; ?></td>
            
                <td class="d-flex gap-2">                     
                    <form action="products-details" method="get">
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


            </tr>
            
            <?php
            } ?>

        </tbody>
       
    </table>
</body>
</html>
