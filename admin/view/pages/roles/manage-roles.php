<?php 
include_once("models/roles.class.php");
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
         <h1>Manage Roles</h1>
        <a href="create-roles" class="btn btn-primary mb-3">Create Roles</a><br>  
        
    </div>

    <table class="table table-striped m-4">

        <thead>
             <tr>
            <th>ID</th>
            <th>Name</th>       
            <th>Role_details</th>       
            <th>Actions</th>       
             </tr>
        </thead>
        <tbody>
            <?php $role = DbRoles::readAll();
            foreach($role as $item) { ?>
            <tr>
                <td><?php echo $item['id']; ?></td>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['role_details']; ?></td>
               <form action="">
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
            </tr>

            <?php
            } ?>
            <tr>
                
            </tr>
        </tbody>
       
    </table>
</body>
</html>
