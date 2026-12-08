<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'RideEasy — Car Rental & Online Booking';
$pageDesc  = $pageDesc  ?? 'Book sedans, SUVs, and vans online. Real-time availability, transparent pricing, instant e-ticket.';
$pageUrl   = SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($pageUrl) ?>">

<!-- Open Graph -->
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= e($pageUrl) ?>">

<!-- Local / Business Schema (SEO) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "AutoRental",
  "name": "RideEasy Car Rental",
  "url": "<?= SITE_URL ?>",
  "telephone": "+63-43-000-0000",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "123 Diversion Road, Batangas City",
    "addressLocality": "Batangas City",
    "addressRegion": "Batangas",
    "addressCountry": "PH"
  },
  "openingHours": "Mo-Su 07:00-22:00",
  "priceRange": "₱1,600 - ₱3,800"
}
</script>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a href="<?= SITE_URL ?>/index.php" class="logo">🚗 RideEasy</a>
    <nav>
      <a href="<?= SITE_URL ?>/index.php">Home</a>
      <a href="<?= SITE_URL ?>/fleet.php">Fleet</a>
      <a href="<?= SITE_URL ?>/about.php">About</a>
      <a href="<?= SITE_URL ?>/contact.php">Contact</a>
      <a href="<?= SITE_URL ?>/book.php" class="btn-cta">Book Now</a>
    </nav>
  </div>
</header>
<main class="container">
<?php if ($m = flash('success')): ?><div class="flash success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="flash error"><?= e($m) ?></div><?php endif; ?>