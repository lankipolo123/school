<?php 
session_start();

// Prefill variables from session if available
$mother = $_SESSION['registration']['mother'] ?? '';
$father = $_SESSION['registration']['father'] ?? '';
$gname = $_SESSION['registration']['gname'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save submitted data into session (merge with existing)
    $_SESSION['registration'] = array_merge($_SESSION['registration'] ?? [], $_POST);

    // Redirect to next step
    header('Location: early_registrationschool.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Early Registration Form</title>
      <link rel="stylesheet" href="/school-main/assets/css/early_registrationparent.css">
</head>
<body>

<div class="top-bar">
    ESCUELA DE STO. ROSARIO - Official Website
</div>

<div class="menu">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="portal.php">Portal</a></li>
    </ul>
</div>

<div class="container">
    <h1>Parent's Information</h1>
    <form action="early_registrationparent.php" method="POST" enctype="multipart/form-data">

       
        
            <div class="form-group">
                <label for="mother">Mother's Name</label>
                <input type="text" id="mother" name="mother" required>
            </div>
            <div class="form-group">
                <label for="father">Father's Name</label>
                <input type="text" id="father" name="father" required>
            </div>
            <div class="form-group">
                <label for="gname">Guardian's Name (Optional)</label>
                <input type="text" id="gname" name="gname" placeholder="Enter Guardian's Name (Optional)">
            </div>



        <button type="submit" class="btn-next">Next</button>

    </form>
</div>



</body>
</html>
