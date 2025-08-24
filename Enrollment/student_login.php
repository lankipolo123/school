<?php
include($_SERVER['DOCUMENT_ROOT'] . '/school-main/db_connection.php');
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if student is enrolled
    $checkStudent = $conn->prepare("SELECT * FROM students_registration WHERE emailaddress = ? AND enrollment_status = 'enrolled'");
    $checkStudent->bind_param("s", $email);
    $checkStudent->execute();
    $studentResult = $checkStudent->get_result();

    if ($studentResult->num_rows > 0) {
        $checkAccount = $conn->prepare("SELECT * FROM student_accounts WHERE email = ?");
        $checkAccount->bind_param("s", $email);
        $checkAccount->execute();
        $accountResult = $checkAccount->get_result();

        if ($accountResult->num_rows == 0) {
            $insertAccount = $conn->prepare("INSERT INTO student_accounts (email) VALUES (?)");
            $insertAccount->bind_param("s", $email);
            $insertAccount->execute();
        }

        $getAccount = $conn->prepare("SELECT * FROM student_accounts WHERE email = ?");
        $getAccount->bind_param("s", $email);
        $getAccount->execute();
        $accountResult = $getAccount->get_result();
        $account = $accountResult->fetch_assoc();

        if ($account['is_first_login']) {
            $_SESSION['student_email'] = $email;
            header("Location: set_student_password.php");
            exit();
        } else {
            if (password_verify($password, $account['password'])) {
                $_SESSION['student_email'] = $email;
                header("Location: student_portal.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        }

    } else {
        $error = "Email not found or student not enrolled.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>

    <!-- Page CSS -->
    <link rel="stylesheet" href="/school-main/assets/css/pages/student_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Navbar CSS should be last to override page styles -->
    <link rel="stylesheet" href="/school-main/assets/css/components/navbar.css">
</head>
<body>

<!-- Reusable Navbar -->
<?php include($_SERVER['DOCUMENT_ROOT'].'/school-main/assets/includes/navbar.php'); ?>

<!-- Student Login Form (left) with banner (right) -->
<div class="login-wrapper">
    <div class="form-panel">
        <div class="form-card">
            <h2>Student Login</h2>
            <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
            <form method="POST" action="student_login.php">
                <input type="email" name="email" placeholder="Student Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <p class="forgot-password">
                    <a href="forgot_password.php"><strong>Forgot Password?</strong></a>
                </p>
                <button type="submit" class="btn-submit">Login</button>
            </form>
        </div>
    </div>
    <div class="banner-panel" aria-hidden="true"></div>
</div>

</body>
</html>
