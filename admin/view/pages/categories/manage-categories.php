<?php 
require_once("models/categories.class.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="manage-categories" class="btn btn-primary mb-3">Create Category</a><br>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $items = DbCategories::allItems();
            // print_r($items);
            foreach($items as $category){ 
             ?>
            <tr>
                <td><?php echo $category["id"]; ?></td>
                <td><?php echo $category["name"]; ?></td>
                <td><?php echo $category["description"]; ?></td>
                <td><?php echo $category["created_at"]; ?></td>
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


            <?php } ?>
            <tr>
                
            </tr>
    </table>
</body>
</html>