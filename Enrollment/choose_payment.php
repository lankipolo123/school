<?php
session_start();

if (isset($_GET['lrn'])) {
    $_SESSION['lrn'] = $_GET['lrn'];  // Save LRN in session
}

$lrn = $_SESSION['lrn'] ?? $_POST['lrn'] ?? '';

if (!$lrn) {
    die("LRN is missing. Please go back and try again.");
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Online Payment</title>
    <link rel="stylesheet" href="/school-main/assets/css/choose_payment.css">
</head>
<body>

<div class="box">
    <!-- Step 1: Show account info -->
    <div id="step1" class="step active">
        <h2>Online Payment - Step 1</h2>
        <p><strong>Choose a payment method:</strong></p>

        <div id="gcashInfo" style="display:none;">
            <h4>GCash Number</h4>
            <p>0917-123-4567</p>
        </div>

        <div id="bankInfo" style="display:none;">
            <h4>Bank Account Number</h4>
            <p>1234-5678-9012</p>
        </div>

        <div class="note">
            AFTER PAYING, PLEASE SCREENSHOT THE PROOF OF PAYMENT AND TAKE NOTE OF THE REFERENCE NUMBER.
        </div>

        <br>
        <button onclick="nextStep()">Next</button>
        <button onclick="goBackOnce()">Cancel</button>
    </div>

    <!-- Step 2: Show form -->
    <div id="step2" class="step">
        <h2>Online Payment - Step 2</h2>
        <form action="submit_payment.php" method="POST" enctype="multipart/form-data">
           <input type="hidden" name="lrn" value="<?php echo $lrn; ?>"> 
           <input type="hidden" name="payment_type" id="payment_type" value="">

            <label for="reference_number">Reference Number:</label><br>
            <input type="text" name="reference_number" required><br><br>

            <label for="amount">Amount:</label><br>
            <input type="number" name="amount" required><br><br>

            <label for="screenshot">Upload Screenshot:</label><br>
            <input type="file" name="payment_screenshot" accept="image/*" required><br><br>

            <button type="submit">Submit Payment</button>
            <button type="button" onclick="goBack()">Cancel</button>
        </form>
    </div>
</div>

<!-- External JS -->
<script src="/school-main/Assets/Js/choose_payment.js"></script>

</body>
</html>
