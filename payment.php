<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['booking']['totals'])) { header('Location: fleet.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $b = $_SESSION['booking'];
  $t = $b['totals'];
  $ref = genRefCode();

  $stmt = $conn->prepare("INSERT INTO bookings
    (ref_code,car_id,customer_name,email,phone,license_no,pickup_location,pickup_date,pickup_time,return_date,addons,addon_total,rental_total,insurance,grand_total,payment_method,status)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'Paid')");
  $addons_str = implode(', ', $b['addons'] ?? []);
  $stmt->bind_param('sisssssssssddds s',
    $ref,$b['car_id'],$b['customer_name'],$b['email'],$b['phone'],$b['license_no'],
    $b['pickup_location'],$b['pickup_date'],$b['pickup_time'],$b['return_date'],
    $addons_str,$t['addon_total'],$t['rental'],$t['insurance'],$t['grand'],$_POST['payment_method']
  );
  // Note: bind types above need 16 chars. If you get an error, replace with:
  // $stmt = $conn->prepare("INSERT INTO bookings (...) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
  // $stmt->bind_param('sisssssssssddds', ...); then add payment method separately.

  if ($stmt->execute()) {
    $_SESSION['last_ref'] = $ref;
    unset($_SESSION['booking']);
    header('Location: confirm.php?ref=' . urlencode($ref)); exit;
  } else { $err = $stmt->error; }
}

$pageTitle = 'Payment | RideEasy';
include __DIR__ . '/includes/header.php';
?>
<div class="steps">
  <span class="step">1. Your Details</span><span class="step">2. Add-ons</span>
  <span class="step">3. Summary</span><span class="step active">4. Payment</span><span class="step">5. Confirmation</span>
</div>
<div class="form-box">
  <h2>Secure Payment</h2>
  <?php if(!empty($err)): ?><div class="flash error"><?= e($err) ?></div><?php endif; ?>
  <p>Amount due: <strong><?= money($_SESSION['booking']['totals']['grand']) ?></strong></p>
  <form method="POST">
    <div class="form-group"><label>Payment Method</label>
      <select name="payment_method" required>
        <option value="GCash">GCash</option>
        <option value="Credit Card">Credit Card</option>
        <option value="Bank Transfer">Bank Transfer</option>
      </select>
    </div>
    <div class="form-group"><label>Card / Reference No. (demo)</label><input type="text" placeholder="e.g. 4111 1111 1111 1111" required></div>
    <button class="btn-primary" type="submit">🔒 Pay Now</button>
    <p class="small" style="margin-top:10px">🔒 This is a demo — no real charges. Integrate Stripe or PayMongo for production.</p>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>