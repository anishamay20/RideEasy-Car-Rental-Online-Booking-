<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  flash('success','Thanks! Your message has been received. We will reply within 24 hours.');
  header('Location: contact.php'); exit;
}
$pageTitle = 'Contact & Support | RideEasy Car Rental';
$pageDesc  = 'Contact RideEasy for rental inquiries. FAQs on fuel rules, late returns, and booking policies.';
include __DIR__ . '/includes/header.php';
?>
<h2 class="section-title">Contact & Support</h2>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
  <div class="form-box" style="margin:0">
    <h3>Send us a message</h3>
    <form method="POST">
      <div class="form-group"><label>Name</label><input type="text" required></div>
      <div class="form-group"><label>Email</label><input type="email" required></div>
      <div class="form-group"><label>Message</label><textarea rows="4" required></textarea></div>
      <button class="btn-primary" type="submit">Send Message</button>
    </form>
  </div>
  <div>
    <div class="faq-item"><h4>📍 Main Office</h4><p>123 Diversion Road, Batangas City<br>Hotline: +63 43 000 0000<br>Email: support@rideeasy.ph</p></div>
    <div class="faq-item"><h4>📞 Operating Hours</h4><p>Monday to Sunday, 7:00 AM – 10:00 PM</p></div>
  </div>
</div>

<h3 class="section-title" id="faq">Frequently Asked Questions</h3>
<div class="faq-item"><h4>What is your fuel policy?</h4><p>Vehicles are released with a full tank and must be returned full. Refueling charges apply otherwise.</p></div>
<div class="faq-item"><h4>What happens if I return the car late?</h4><p>A late fee of 10% of the daily rate is charged per hour past the return time.</p></div>
<div class="faq-item"><h4>Can I add an additional driver?</h4><p>Yes. Additional Driver add-on is ₱500 and the new driver must present a valid license.</p></div>
<div class="faq-item"><h4>Are child seats available?</h4><p>Yes — available as an add-on for ₱300 per rental.</p></div>
<div class="faq-item"><h4>What payment methods do you accept?</h4><p>Credit Card, GCash, and Bank Transfer.</p></div>

<?php include __DIR__ . '/includes/footer.php'; ?>