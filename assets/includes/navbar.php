<?php
$requestUri = $_SERVER['REQUEST_URI'] ?? '';

$basePath = '/school-main';
$enrollmentPath = $basePath . '/Enrollment';

$homeUrl = $basePath . '/index.php';
$aboutUrl = $basePath . '/index.php#about';
$portalUrl = $enrollmentPath . '/student_login.php';
$tuitionUrl = $enrollmentPath . '/tuition_fees.php';

$isHome = (strpos($requestUri, '/school-main/index.php') !== false) || (rtrim($requestUri, '/') === '/school-main');
$isPortal = (strpos($requestUri, '/Enrollment/student_login') !== false) || (strpos($requestUri, '/student_portal') !== false) || (strpos($requestUri, '/set_student_password') !== false);
$isTuition = (strpos($requestUri, '/tuition_fees') !== false);
$isAbout = $isHome && (strpos($requestUri, '#about') !== false); // fallback, anchors are client-side
?>
<nav class="site-nav">
    <input type="checkbox" id="check" hidden aria-hidden="true">
    <div class="nav-left">
        <a href="<?php echo $homeUrl; ?>" class="logo">
            <img src="/school-main/assets/images/School_logo.png" alt="School Logo" class="logo-img">
        </a>
    </div>

    <!-- Mobile drawer (hamburger) -->
    <div class="nav-drawer">
        <div class="drawer-links">
            <a class="<?php echo $isHome ? 'active' : ''; ?>" href="<?php echo $homeUrl; ?>">Home</a>
            <a class="<?php echo $isAbout ? 'active' : ''; ?>" href="<?php echo $aboutUrl; ?>">About Us</a>
            <a class="<?php echo $isTuition ? 'active' : ''; ?>" href="<?php echo $tuitionUrl; ?>">Tuition Fees</a>
        </div>
        <div class="drawer-actions">
            <a class="btn-link" href="<?php echo $enrollmentPath; ?>/admin_login.php">Staff</a>
            <a class="btn-link <?php echo $isPortal ? 'active' : ''; ?>" href="<?php echo $portalUrl; ?>">Student</a>
        </div>
    </div>

    <!-- Desktop navigation groups -->
    <div class="nav-right">
        <a class="<?php echo $isHome ? 'active' : ''; ?>" href="<?php echo $homeUrl; ?>">Home</a>
        <a class="<?php echo $isAbout ? 'active' : ''; ?>" href="<?php echo $aboutUrl; ?>">About Us</a>
        <a class="<?php echo $isTuition ? 'active' : ''; ?>" href="<?php echo $tuitionUrl; ?>">Tuition Fees</a>
    </div>
    <div class="nav-actions">
        <a class="btn-link" href="<?php echo $enrollmentPath; ?>/admin_login.php">Staff</a>
        <a class="btn-link <?php echo $isPortal ? 'active' : ''; ?>" href="<?php echo $portalUrl; ?>">Student</a>
    </div>

    <label for="check" class="checkbtn" aria-label="Toggle navigation" role="button">
        <i class="fas fa-bars"></i>
    </label>
</nav>
