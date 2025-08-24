<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['registration'] = array_merge($_SESSION['registration'] ?? [], $_POST);

    // Redirect to final submission page after saving all data
    header('Location: submit_registration.php');
    exit();
}

$data = $_SESSION['registration'] ?? [];

$schooltype = $data['schooltype'] ?? '';
$sname = $data['sname'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Early Registration Form</title>
  <link rel="stylesheet" href="/school-main/assets/css/early_registration_school.css">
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
    <h1>Early Registration Form</h1>
    <form action="early_registrationschool.php" method="POST" enctype="multipart/form-data">

       

            <fieldset id="educationalAttainmentFieldset">
                <legend>Educational Attainment</legend>
                <div class="form-group">
                    <label for="schooltype">Type of School</label>
                    <select id="schooltype" name="schooltype">
                        <option value="">Select Type</option>
                    <option value="public">Public</option>
                    <option value="private">Private</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sname">School Name</label>
                <input type="text" id="sname" name="sname" required>
            </div>
        </fieldset>

        <button type="submit" class="btn-submit">Submit</button>

    </form>
</div>



</body>
</html>
