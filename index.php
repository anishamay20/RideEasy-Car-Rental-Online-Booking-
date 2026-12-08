<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'RideEasy — Car Rental & Online Booking | Book Sedans, SUVs, Vans Online';
$pageDesc  = 'Book car rentals online in Batangas. Real-time availability, transparent pricing, and instant e-ticket. Rent sedans, SUVs, and vans today.';

$top = $conn->query("SELECT * FROM cars WHERE availability=1 ORDER BY rating DESC LIMIT 3");

// Handle homepage search redirect
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loc = urlencode($_POST['pickup_location'] ?? '');
    $d   = urlencode($_POST['pickup_date'] ?? '');
    $t   = urlencode($_POST['pickup_time'] ?? '');
    header("Location: fleet.php?loc=$loc&date=$d&time=$t");
    exit;
}
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1>Rent a Car in Minutes — Anywhere, Anytime</h1>
  <p>Real-time online booking for sedans, SUVs, and vans. Transparent pricing, no hidden fees.</p>
  <form method="POST" class="search-form">
    <input type="text" name="pickup_location" placeholder="Pick-up location" required>
    <input type="date" name="pickup_date" min="<?= date('Y-m-d') ?>" required>
    <input type="time" name="pickup_time" required>
    <button type="submit">🔍 Search Cars</button>
  </form>
</section>

<h2 class="section-title">⭐ Top-Rated Vehicles</h2>
<div class="grid">
  <?php while($c = $top->fetch_assoc()): ?>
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
      <p class="small">⭐ <?= e($c['rating']) ?> rating</p>
      <p style="margin-top:10px"><a class="btn-primary" href="vehicle.php?id=<?= (int)$c['id'] ?>">View Details</a></p>
    </div>
  </div>
  <?php endwhile; ?>
</div>

<p style="text-align:center;margin-top:30px"><a class="btn-primary" href="fleet.php">Browse Full Fleet →</a></p>

<?php include __DIR__ . '/includes/footer.php'; ?>