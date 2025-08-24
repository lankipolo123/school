// choose_payment.js

// Set this dynamically based on user choice
let selectedMethod = localStorage.getItem("paymentMethod") || "gcash"; // default

const paymentType = document.getElementById("payment_type");
if (paymentType) {
    paymentType.value = selectedMethod;
}

if (selectedMethod === "gcash") {
    document.getElementById("gcashInfo").style.display = "block";
} else if (selectedMethod === "bank") {
    document.getElementById("bankInfo").style.display = "block";
}

function nextStep() {
    document.getElementById("step1").classList.remove("active");
    document.getElementById("step2").classList.add("active");
}

function goBack() {
    document.getElementById("step2").classList.remove("active");
    document.getElementById("step1").classList.add("active");
}

function goBackOnce() {
    window.history.back();
}

// Expose functions globally for onclick attributes
window.nextStep = nextStep;
window.goBack = goBack;
window.goBackOnce = goBackOnce;
