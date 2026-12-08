<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$ref = $_GET['ref'] ?? '';
$stmt = $conn->prepare("SELECT b.*, c.name AS car_name FROM bookings b JOIN cars c ON c.id=b.car_id WHERE b.ref_code=?");
$stmt->bind_param('s',$ref); $stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) die('Booking not found.');
$pageTitle = 'E-Ticket ' . $b['ref_code'] . ' | RideEasy';
include __DIR__ . '/includes/header.php';
?>
<div class="steps">
  <span class="step">1. Your Details</span><span class="step">2. Add-ons</span>
  <span class="step">3. Summary</span><span class="step">4. Payment</span><span class="step active">5. Confirmation</span>
</div>
<div class="ticket">
  <h2>✅ Booking Confirmed!</h2>
  <p>A copy has been sent to <strong><?= e($b['email']) ?></strong></p>
  <div class="ref"><?= e($b['ref_code']) ?></div>
  <p><strong><?= e($b['car_name']) ?></strong></p>
  <p><?= e($b['pickup_date']) ?> <?= e($b['pickup_time']) ?> → <?= e($b['return_date']) ?></p>
  <p>Pick-up: <?= e($b['pickup_location']) ?></p>
  <p>Total Paid: <strong><?= money($b['grand_total']) ?></strong> via <?= e($b['payment_method']) ?></p>
  <p class="small" style="margin-top:14px">Show this reference at the counter. Present your Driver's License.</p>
  <button onclick="window.print()" class="btn-primary" style="margin-top:20px">🖨 Print Voucher</button>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>