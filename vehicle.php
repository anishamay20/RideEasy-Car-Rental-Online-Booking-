<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?");
$stmt->bind_param('i', $id); $stmt->execute();
$c = $stmt->get_result()->fetch_assoc();
if (!$c) { http_response_code(404); die('Vehicle not found.'); }

$pageTitle = "Rent a {$c['capacity']}-Seater {$c['name']} - " . money($c['daily_rate']) . "/day | RideEasy";
$pageDesc  = "Rent the {$c['name']} ({$c['type']}, {$c['transmission']}). " . money($c['daily_rate']) . " per day. Book online with instant confirmation.";
include __DIR__ . '/includes/header.php';
?>
<!-- Product Schema for SEO (Google rich results) -->
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Product",
  "name":"<?= e($c['name']) ?>",
  "description":"<?= e($c['description']) ?>",
  "image":"<?= SITE_URL ?>/uploads/<?= e($c['image']) ?>",
  "brand":{"@type":"Brand","name":"RideEasy"},
  "aggregateRating":{"@type":"AggregateRating","ratingValue":"<?= e($c['rating']) ?>","reviewCount":"42"},
  "offers":{
    "@type":"Offer",
    "price":"<?= e($c['daily_rate']) ?>",
    "priceCurrency":"PHP",
    "availability":"https://schema.org/<?= $c['availability']?'InStock':'OutOfStock' ?>",
    "url":"<?= SITE_URL ?>/vehicle.php?id=<?= (int)$c['id'] ?>"
  }
}
</script>

<div class="vehicle-hero">
  <div class="vehicle-img" style="<?= $c['image'] && file_exists(__DIR__.'/uploads/'.$c['image']) ? "background-image:url('".SITE_URL."/uploads/".e($c['image'])."');color:transparent" : '' ?>">
    <?= $c['image'] && file_exists(__DIR__.'/uploads/'.$c['image']) ? '' : '🚗' ?>
  </div>
  <div>
    <h1><?= e($c['name']) ?></h1>
    <p class="small">⭐ <?= e($c['rating']) ?> · <?= e($c['type']) ?> · <?= e($c['transmission']) ?></p>
    <p style="margin:14px 0"><?= e($c['description']) ?></p>
    <div class="spec"><span>Passenger Capacity</span><strong><?= (int)$c['capacity'] ?> seats</strong></div>
    <div class="spec"><span>Fuel Type</span><strong><?= e($c['fuel_type']) ?></strong></div>
    <div class="spec"><span>Mileage Limit</span><strong><?= (int)$c['mileage_limit'] ?> km/day</strong></div>
    <div class="spec"><span>Transmission</span><strong><?= e($c['transmission']) ?></strong></div>
    <div class="spec"><span>Daily Rate</span><strong><?= money($c['daily_rate']) ?></strong></div>
    <p style="margin-top:20px"><a class="btn-primary" href="book.php?car_id=<?= (int)$c['id'] ?>">📅 Check Availability & Book</a></p>
  </div>
</div>

<h3 class="section-title">📅 Check Availability</h3>
<form class="form-box" action="book.php" method="GET">
  <input type="hidden" name="car_id" value="<?= (int)$c['id'] ?>">
  <div class="form-group"><label>Pick-up Date</label><input type="date" name="pickup_date" min="<?= date('Y-m-d') ?>" required></div>
  <div class="form-group"><label>Return Date</label><input type="date" name="return_date" min="<?= date('Y-m-d') ?>" required></div>
  <button class="btn-primary" type="submit">Continue to Booking</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>