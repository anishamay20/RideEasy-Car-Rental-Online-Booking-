<?php
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$cars = $conn->query("SELECT * FROM cars ORDER BY id DESC");
$bookings = $conn->query("SELECT b.*, c.name AS car_name FROM bookings b JOIN cars c ON c.id=b.car_id ORDER BY b.id DESC LIMIT 20");
?>
<!DOCTYPE html><html><head><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="container" style="padding:30px 20px">
  <h1>Admin Dashboard</h1>
  <p><a href="logout.php" class="btn-secondary">Logout</a> <a href="add_car.php" class="btn-primary">+ Add Car</a></p>

  <h2 style="margin-top:30px">Fleet</h2>
  <table class="summary-table">
    <tr><th>ID</th><th>Name</th><th>Type</th><th>Rate</th><th>Available</th></tr>
    <?php while($c = $cars->fetch_assoc()): ?>
    <tr><td><?= $c['id'] ?></td><td><?= e($c['name']) ?></td><td><?= e($c['type']) ?></td>
    <td><?= money($c['daily_rate']) ?></td><td><?= $c['availability']?'Yes':'No' ?></td></tr>
    <?php endwhile; ?>
  </table>

  <h2 style="margin-top:30px">Recent Bookings</h2>
  <table class="summary-table">
    <tr><th>Ref</th><th>Customer</th><th>Car</th><th>Dates</th><th>Total</th><th>Status</th></tr>
    <?php while($b = $bookings->fetch_assoc()): ?>
    <tr><td><?= e($b['ref_code']) ?></td><td><?= e($b['customer_name']) ?></td><td><?= e($b['car_name']) ?></td>
    <td><?= e($b['pickup_date']) ?> → <?= e($b['return_date']) ?></td>
    <td><?= money($b['grand_total']) ?></td><td><?= e($b['status']) ?></td></tr>
    <?php endwhile; ?>
  </table>
</div></body></html>