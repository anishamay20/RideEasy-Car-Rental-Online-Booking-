<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['booking'])) { header('Location: fleet.php'); exit; }
$b = $_SESSION['booking'];

$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?"); $stmt->bind_param('i',$b['car_id']); $stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

$days = calcDays($b['pickup_date'], $b['return_date']);
$rental = $car['daily_rate'] * $days;
$ADDONS = ['Child Seat' => 300, 'Additional Driver' => 500, 'GPS Device' => 250, 'Full Insurance' => 800];
$addon_total = 0;
foreach (($b['addons'] ?? []) as $a) $addon_total += $ADDONS[$a] ?? 0;
$insurance = 500; // flat
$grand = $rental + $addon_total + $insurance;

$_SESSION['booking']['totals'] = compact('days','rental','addon_total','insurance','grand');

$pageTitle = 'Booking Summary | RideEasy';
include __DIR__ . '/includes/header.php';
?>
<div class="steps">
  <span class="step">1. Your Details</span><span class="step">2. Add-ons</span>
  <span class="step active">3. Summary</span><span class="step">4. Payment</span><span class="step">5. Confirmation</span>
</div>
<div class="form-box">
  <h2>Booking Summary</h2>
  <table class="summary-table">
    <tr><td>Vehicle</td><td align="right"><?= e($car['name']) ?></td></tr>
    <tr><td>Pick-up</td><td align="right"><?= e($b['pickup_date']) ?> <?= e($b['pickup_time']) ?> @ <?= e($b['pickup_location']) ?></td></tr>
    <tr><td>Return</td><td align="right"><?= e($b['return_date']) ?></td></tr>
    <tr><td>Duration</td><td align="right"><?= $days ?> day(s)</td></tr>
    <tr><td>Rental (<?= money($car['daily_rate']) ?> × <?= $days ?>)</td><td align="right"><?= money($rental) ?></td></tr>
    <tr><td>Add-ons (<?= e(implode(', ', $b['addons'] ?? [])) ?: 'None' ?>)</td><td align="right"><?= money($addon_total) ?></td></tr>
    <tr><td>Insurance</td><td align="right"><?= money($insurance) ?></td></tr>
    <tr><td>TOTAL</td><td align="right"><?= money($grand) ?></td></tr>
  </table>
  <a class="btn-primary" href="payment.php">Proceed to Payment →</a>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>