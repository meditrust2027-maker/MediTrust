<?php
session_start();
// لو مش داخل كأدمن، اطرده لصفحة الدخول
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}
require 'backend/db.php';
// تأكد من إضافة حماية بسيطة هنا للتأكد أنك أنت الأدمن
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - PharmaSecure</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="main-wrapper" style="max-width: 600px; margin: 50px auto;">
        <h2>Add New Medicine to Database</h2>
        <form action="admin_process.php" method="POST" style="background: var(--card-bg); padding: 20px; border-radius: 10px;">
            <div class="form-group"><label>Product Name</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Leaflet Text</label><textarea name="leaflet" required></textarea></div>
            <div class="form-group"><label>QR Code Hash (Scan result)</label><input type="text" name="qr_hash" required></div>
            <div class="form-group"><label>Expiry Date</label><input type="date" name="expiry" required></div>
            <button type="submit" class="btn-primary">Save to System</button>
        </form>
    </div>
</body>
</html>