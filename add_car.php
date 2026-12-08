<?php
require_once __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $img = '';
  if (!empty($_FILES['image']['name'])) {
    $img = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $img);
  }
  $stmt = $conn->prepare("INSERT INTO cars (name,type,transmission,fuel_type,capacity,daily_rate,mileage_limit,image,description,rating) VALUES (?,?,?,?,?,?,?,?,?,?)");
  $stmt->bind_param('ssssiidssd',
    $_POST['name'],$_POST['type'],$_POST['transmission'],$_POST['fuel_type'],
    $_POST['capacity'],$_POST['daily_rate'],$_POST['mileage_limit'],$img,
    $_POST['description'],$_POST['rating']);
  $stmt->execute();
  header('Location: dashboard.php'); exit;
}
?>
<!DOCTYPE html><html><head><title>Add Car</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="form-box" style="margin-top:30px">
  <h2>Add New Car</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group"><label>Name</label><input name="name" required></div>
    <div class="form-group"><label>Type</label><select name="type"><option>Sedan</option><option>SUV</option><option>Van</option></select></div>
    <div class="form-group"><label>Transmission</label><select name="transmission"><option>Automatic</option><option>Manual</option></select></div>
    <div class="form-group"><label>Fuel Type</label><input name="fuel_type" value="Gasoline"></div>
    <div class="form-group"><label>Capacity</label><input type="number" name="capacity" value="5"></div>
    <div class="form-group"><label>Daily Rate</label><input type="number" step="0.01" name="daily_rate" required></div>
    <div class="form-group"><label>Mileage Limit (km)</label><input type="number" name="mileage_limit" value="200"></div>
    <div class="form-group"><label>Image</label><input type="file" name="image" accept="image/*"></div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
    <div class="form-group"><label>Rating</label><input type="number" step="0.1" name="rating" value="4.5"></div>
    <button class="btn-primary">Save</button>
  </form>
</div></body></html>