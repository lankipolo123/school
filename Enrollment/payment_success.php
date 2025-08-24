<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Successful - Escuela De Sto. Rosario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="Enrollment/">

  <link rel="stylesheet" href="/school-main/assets/css/payment_success.css">
</head>
<body>

<header>
  <h1>Escuela De Sto. Rosario</h1>
  <p>Official School Website</p>
</header>

<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="#about">About Us</a></li>
    <li><a href="#portal">Portal</a></li>
    <li><a href="tuition_fees.php">Tuition Fees</a></li>
  </ul>
</nav>

<div class="banner">
  <img src="Esrbanner.jpg" alt="ESR Banner">
</div>

<div class="success-box">
  <img src="success_icon.png" alt="Success Icon">
  <h2>Payment Submitted Successfully!</h2>
  <p>Thank you for your payment. Your transaction is now being reviewed by our finance department.</p>
  <p>Please keep your reference number and wait for confirmation via SMS or Email.</p>
  <a href="index.php" class="btn-primary">Return to Home</a>
</div>

<footer>
  &copy; 2025 Escuela De Sto. Rosario. All Rights Reserved.
</footer>

</body>
</html>
