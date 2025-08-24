<?php
include($_SERVER['DOCUMENT_ROOT'] . '/school-main/db_connection.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check if username and password match
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // If a user is found, fetch user details
        $row = $result->fetch_assoc();
        $admin_name = $row['name']; // Get the name associated with the admin

        // Optionally store the admin name in session for later use
        $_SESSION['admin_name'] = $admin_name;
        
        // Redirect to the admin dashboard with a welcome message
        echo "Welcome, " . $admin_name;
        header("Location: admin_dashboard.php"); 
        exit();
    } else {
        // Invalid credentials
        echo "Invalid login credentials!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="/school-main/assets/css/components/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        /* Two-column auth layout */
        .login-wrapper { position: relative; min-height: calc(100vh - 70px); display: flex; align-items: center; justify-content: flex-end; overflow: hidden; }
        .form-panel { width: 520px; display: flex; align-items: center; position: relative; z-index: 1; margin-right: 40px; }
        .banner-panel { position: absolute; inset: 0; background: url('/school-main/assets/images/admin_banner.jpg') center/cover no-repeat; z-index: 0; }
        .form-card { width: 100%; background: rgba(255,255,255,0.95); padding: 28px; box-shadow: 0 12px 30px rgba(0,0,0,0.25); border-radius: 12px; text-align: center; backdrop-filter: saturate(120%) blur(2px); }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-submit {
            background-color: #008000;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #006400;
        }
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php include($_SERVER['DOCUMENT_ROOT'].'/school-main/assets/includes/navbar.php'); ?>

<div class="login-wrapper">
    <div class="banner-panel" aria-hidden="true"></div>
    <div class="form-panel">
    <div class="form-card">
        <h1>Admin Login</h1>
        <form action="admin_login.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <button type="submit" class="btn-submit">Login</button>
        </form>
    </div>
    </div>
</div>

</body>
</html>
