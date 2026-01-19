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

function h($s){ return htmlspecialchars($s, ENT_QUOTES); }


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donor_name  = $_POST['donor_name'] ?? '';
    $donor_email = $_POST['donor_email'] ?? '';
    $mobile      = $_POST['mobile'] ?? '';
    $category    = $_POST['category'] ?? '';
    $amount      = floatval($_POST['amount'] ?? 0);
    $method      = $_POST['method'] ?? 'Unknown';
    $invoice_no  = "DN".date("YmdHis"); 
    $date        = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO donations (donor_name, donor_email, mobile, category, amount, method) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("ssssds", $donor_name, $donor_email, $mobile, $category, $amount, $method);
    $stmt->execute();
    $stmt->close();
} else {
    die("Invalid Request");
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Donation Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .invoice-box { background:#fff; padding:25px; border:1px solid #ccc; border-radius:8px; }
    @media print { 
      .no-print { display:none } 
    }
  </style>
</head>
<body class="bg-light p-4">
  <div class="container">
    <div class="invoice-box">
      <div class="d-flex justify-content-between">
        <h3>Donation Invoice</h3>
        <button class="btn btn-primary no-print" onclick="window.print()">Print</button>
      </div>
      <hr>
      <p><strong>Invoice No:</strong> <?= h($invoice_no) ?></p>
      <p><strong>Date:</strong> <?= h($date) ?></p>

      <h5 class="mt-3">Donor Details</h5>
      <p>
        <strong>Name:</strong> <?= h($donor_name) ?><br>
        <strong>Email:</strong> <?= h($donor_email) ?><br>
        <strong>Mobile:</strong> <?= h($mobile) ?><br>
        <strong>Category:</strong> <?= h($category) ?>
      </p>

      <h5 class="mt-3">Donation Details</h5>
      <table class="table table-bordered">
        <tr>
          <th>Payment Method</th>
          <th>Amount (BDT)</th>
        </tr>
        <tr>
          <td><?= h($method) ?></td>
          <td>৳<?= number_format($amount, 2) ?></td>
        </tr>
      </table>

      <h4 class="text-end">Total: ৳<?= number_format($amount, 2) ?></h4>

      <p class="mt-4 text-center"><em>Thank you for your kind donation!</em></p>
    </div>
  </div>
</body>
</html>
