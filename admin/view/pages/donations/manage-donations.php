<?php
// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "donation_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Selected category from dropdown
$selected_category = $_GET['category'] ?? 'All';

// Build query based on category
if ($selected_category === 'All') {
    $sql = "SELECT * FROM donations";
    $total_sql = "SELECT SUM(amount) as total_amount FROM donations";
} else {
    $sql = "SELECT * FROM donations WHERE category = ?";
    $total_sql = "SELECT SUM(amount) as total_amount FROM donations WHERE category = ?";
}

// Prepare statement for data
if ($selected_category === 'All') {
    $stmt = $conn->prepare($sql);
} else {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $selected_category);
}
$stmt->execute();
$result = $stmt->get_result();

// Prepare statement for total amount
if ($selected_category === 'All') {
    $total_stmt = $conn->prepare($total_sql);
} else {
    $total_stmt = $conn->prepare($total_sql);
    $total_stmt->bind_param("s", $selected_category);
}
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_amount = $total_row['total_amount'] ?? 0;

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Donation List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <h3 class="mb-3">Donations</h3>
    
    <!-- Category Filter -->
    <form method="get" class="mb-3">
      <label>Filter by Category:</label>
      <select name="category" class="form-select w-auto d-inline-block">
        <option value="All" <?= $selected_category==='All'?'selected':'' ?>>All</option>
        <option value="Food" <?= $selected_category==='Food'?'selected':'' ?>>Food</option>
        <option value="Orphanage" <?= $selected_category==='Orphanage'?'selected':'' ?>>Orphanage</option>
        <option value="Education" <?= $selected_category==='Education'?'selected':'' ?>>Education</option>
        <option value="Shelter" <?= $selected_category==='Shelter'?'selected':'' ?>>Shelter</option>
        <option value="Medical" <?= $selected_category==='Medical'?'selected':'' ?>>Medical</option>
      </select>
      <button class="btn btn-primary">Filter</button>
    </form>

    <!-- Donation Table -->
    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile</th>
          <th>Category</th>
          <th>Amount</th>
          <th>Method</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['donor_name']) ?></td>
          <td><?= htmlspecialchars($row['donor_email']) ?></td>
          <td><?= htmlspecialchars($row['mobile']) ?></td>
          <td><?= htmlspecialchars($row['category']) ?></td>
          <td>৳<?= number_format($row['amount'],2) ?></td>
          <td><?= htmlspecialchars($row['method']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <!-- Total Amount -->
    <h4 class="text-end">Total Amount: ৳<?= number_format($total_amount,2) ?></h4>
  </div>
</body>
</html>
