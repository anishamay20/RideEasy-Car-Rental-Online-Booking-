<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$type = $_GET['type'] ?? '';
$trans= $_GET['transmission'] ?? '';
$max  = $_GET['max_price'] ?? '';

$sql = "SELECT * FROM cars WHERE availability=1";
$params = []; $types = '';
if ($type) { $sql .= " AND type=?"; $params[]=$type; $types.='s'; }
if ($trans){ $sql .= " AND transmission=?"; $params[]=$trans; $types.='s'; }
if ($max)  { $sql .= " AND daily_rate<=?"; $params[]=(float)$max; $types.='d'; }
$sql .= " ORDER BY daily_rate ASC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$pageTitle = 'Our Fleet — Sedans, SUVs, Vans for Rent | RideEasy';
$pageDesc  = 'Browse our complete fleet of rental cars in Batangas. Filter by type, transmission, and price. Book online instantly.';
include __DIR__ . '/includes/header.php';
?>
<h2 class="section-title">Our Fleet</h2>
<form method="GET" class="filters">
  <select name="type">
    <option value="">All Types</option>
    <?php foreach(['Sedan','SUV','Van'] as $t): ?>
    <option value="<?= $t ?>" <?= $type===$t?'selected':'' ?>><?= $t ?></option>
    <?php endforeach; ?>
  </select>
  <select name="transmission">
    <option value="">Any Transmission</option>
    <option value="Automatic" <?= $trans==='Automatic'?'selected':'' ?>>Automatic</option>
    <option value="Manual" <?= $trans==='Manual'?'selected':'' ?>>Manual</option>
  </select>
  <input type="number" name="max_price" placeholder="Max daily price" value="<?= e($max) ?>">
  <button class="btn-primary" type="submit">Filter</button>
  <a class="btn-secondary" href="fleet.php">Reset</a>
</form>

<div class="grid">
<?php if ($res->num_rows === 0): ?>
  <p>No vehicles match your filters.</p>
<?php endif; ?>
<?php while($c = $res->fetch_assoc()): ?>
  <div class="card">
    <div class="card-img" style="<?= $c['image'] && file_exists(__DIR__.'/uploads/'.$c['image']) ? "background-image:url('".SITE_URL."/uploads/".e($c['image'])."');color:transparent" : '' ?>">
      <?= $c['image'] && file_exists(__DIR__.'/uploads/'.$c['image']) ? '' : '🚗' ?>
    </div>
    <div class="card-body">
      <h3><?= e($c['name']) ?></h3>
      <span class="badge"><?= e($c['type']) ?></span>
      <span class="badge"><?= e($c['transmission']) ?></span>
      <span class="badge"><?= (int)$c['capacity'] ?> seats</span>
      <div class="price"><?= money($c['daily_rate']) ?> / day</div>
      <p style="margin-top:10px"><a class="btn-primary" href="vehicle.php?id=<?= (int)$c['id'] ?>">View & Book</a></p>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>