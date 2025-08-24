<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Escuela De Sto. Rosario</title>

  <!-- CSS -->
  <link rel="stylesheet" href="/school-main/assets/css/pages/index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <link rel="stylesheet" href="/school-main/assets/css/components/navbar.css">
</head> 
<body>

  <!-- Responsive Navbar -->
  <?php include($_SERVER['DOCUMENT_ROOT'] . '/school-main/assets/includes/navbar.php'); ?>

  <!-- Banner -->
  <section class="banner" id="home" role="img" aria-label="School Banner Image">
    <div class="banner-text">
      <div class="center-button">
        <a href="early_registration.php" class="btn-primary">Early Registration</a>
      </div>
    </div>
  </section>

  <main class="main-container">
    <!-- About -->
    <section class="left" id="about">
      <h2>Our Vision</h2>
      <p>… your mission/vision text …</p>
    </section>

    <!-- Courses -->
    <section class="right" aria-label="Courses offered section">
      <h2>Courses Offered</h2>
      <ul>
        <li>Senior High School (Grades 11 & 12)</li>
        <li>Junior High School (Grades 7 to 10)</li>
        <li>Grade School</li>
        <li>Pre-school</li>
      </ul>

      <h2>Admin Portal</h2>
      <a href="admin_login.php" class="btn-secondary">Admin Login</a>
      <a href="registrar_login.php" class="btn-secondary">Registrar Login</a>
      <a href="cashier_login.php" class="btn-secondary">Cashier Login</a>
    </section>
  </main>

  <link rel="stylesheet" href="/school-main/assets/css/components/footer.css">
  <?php include($_SERVER['DOCUMENT_ROOT'] . '/school-main/assets/includes/footer.php'); ?>

</body>
</html>
