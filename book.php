<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$car_id = (int)($_GET['car_id'] ?? $_POST['car_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?"); $stmt->bind_param('i',$car_id); $stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
if (!$car) die('Car not found.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $_SESSION['booking'] = [
    'car_id' => $car_id,
    'customer_name' => $_POST['customer_name'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'license_no' => $_POST['license_no'],
    'pickup_location' => $_POST['pickup_location'],
    'pickup_date' => $_POST['pickup_date'],
    'pickup_time' => $_POST['pickup_time'],
    'return_date' => $_POST['return_date'],
  ];
  header('Location: addons.php'); exit;
}

$pageTitle = 'Book ' . $car['name'] . ' | RideEasy';
$pageDesc  = 'Complete your car rental booking for the ' . $car['name'] . '.';
include __DIR__ . '/includes/header.php';
?>
<div class="steps">
  <span class="step active">1. Your Details</span>
  <span class="step">2. Add-ons</span>
  <span class="step">3. Summary</span>
  <span class="step">4. Payment</span>
  <span class="step">5. Confirmation</span>
</div>
<div class="form-box">
  <h2>Book: <?= e($car['name']) ?> — <?= money($car['daily_rate']) ?>/day</h2>
  <form method="POST">
    <input type="hidden" name="car_id" value="<?= (int)$car_id ?>">
    <div class="form-group"><label>Full Name</label><input type="text" name="customer_name" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
    <div class="form-group"><label>Driver's License No.</label><input type="text" name="license_no" required></div>
    <div class="form-group"><label>Pick-up Location</label><input type="text" name="pickup_location" value="Batangas City Main Office" required></div>
    <div class="form-group"><label>Pick-up Date</label><input type="date" name="pickup_date" id="pickup_date" min="<?= date('Y-m-d') ?>" value="<?= e($_GET['pickup_date'] ?? '') ?>" required></div>
    <div class="form-group"><label>Pick-up Time</label><input type="time" name="pickup_time" required></div>
    <div class="form-group"><label>Return Date</label><input type="date" name="return_date" id="return_date" min="<?= date('Y-m-d') ?>" value="<?= e($_GET['return_date'] ?? '') ?>" required></div>
    <button class="btn-primary" type="submit">Continue →</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>