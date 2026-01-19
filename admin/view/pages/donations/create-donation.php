<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Donation Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <div class="card shadow">
      <div class="card-body">
        <h3 class="mb-3">Make a Donation</h3>
        <!--form submit hobe donation_invoice.php  -->
        <form method="post" action="donation-invoice">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="donor_name" class="form-control" value="Tanjila Hossain" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="donor_email" class="form-control" value="tanjila@mail.com" required>
          </div>
          <!-- Mobile Number -->
          <div class="mb-3">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="mobile" class="form-control" placeholder="01926585544" required>
          </div>
          <!-- Category -->
          <div class="mb-3">
            <label class="form-label">Donation Category</label>
            <select name="category" class="form-select" required>
              <option value="Food">Food</option>
              <option value="Orphanage Trust">Orphanage Trust</option>
              <option value="Education">Education</option>
              <option value="Medical">Medical</option>
              <option value="Shelter">Sadakah</option>
              <option value="Shelter">Shelter</option>
              <option value="Shelter">Others</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Amount (BDT)</label>
            <input type="number" name="amount" class="form-control" required step="0.01">
          </div>
          <div class="mb-3">
            <label class="form-label">Payment Method</label>
            <select name="method" class="form-select" required>
              <option value="Bkash">Bkash</option>
              <option value="Nagad">Nagad</option>
              <option value="Rocket">Rocket</option>
              <option value="Card">Card</option>
            </select>
          </div>
          <button class="btn btn-success">Submit Donation</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
