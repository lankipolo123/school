<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/school-main/db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Only fetch registrar users
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'registrar'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $registrar = $result->fetch_assoc();

    if ($registrar && md5($password) == $registrar['password']) { // use password_verify() if hashed differently
        $_SESSION['registrar_username'] = $registrar['username'];
        header("Location: registrar_dashboard.php");
        exit;
    } else {
        $error = "Invalid registrar credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registrar Login</title>
      <link rel="stylesheet" href="/school-main/assets/css/registrar_login.css">
</head>
<body>

<div class="container">
    <h1>Registrar Login</h1>
    <form action="registrar_login.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus />
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required />
        </div>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <button type="submit" class="btn-submit">Login</button>
    </form>
</div>

</body>
</html>
