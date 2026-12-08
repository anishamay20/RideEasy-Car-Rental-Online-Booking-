<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
if (empty($_SESSION['booking'])) { header('Location: fleet.php'); exit; }
$b = $_SESSION['booking'];

$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?"); $stmt->bind_param('i',$b['car_id']); $stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

$ADDONS = ['Child Seat' => 300, 'Additional Driver' => 500, 'GPS Device' => 250, 'Full Insurance' => 800];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sel = $_POST['addons'] ?? [];
  $_SESSION['booking']['addons'] = $sel;
  header('Location: summary.php'); exit;
}

$pageTitle = 'Add-ons | RideEasy';
include __DIR__ . '/includes/header.php';
?>
<div class="steps">
  <span class="step">1. Your Details</span><span class="step active">2. Add-ons</span>
  <span class="step">3. Summary</span><span class="step">4. Payment</span><span class="step">5. Confirmation</span>
</div>
<div class="form-box">
  <h2>Choose Add-ons</h2>
  <form method="POST">
    <?php foreach($ADDONS as $name=>$price): ?>
      <div style="display:flex;justify-content:space-between;padding:12px;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:10px">
        <label><input type="checkbox" name="addons[]" value="<?= e($name) ?>"> <?= e($name) ?></label>
        <strong>+<?= money($price) ?></strong>
      </div>
    <?php endforeach; ?>
    <button class="btn-primary" type="submit">Continue →</button>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>