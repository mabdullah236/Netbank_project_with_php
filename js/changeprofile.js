function togglePassword(inputId) {
    var x = document.getElementById(inputId);
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}

function validateForm() {
    let currentPassword = document.getElementById("current-password").value;
    let newPassword = document.getElementById("new-password").value;
    let confirmPassword = document.getElementById("confirm-password").value;
    let errorMessage = "";
    const regex = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{8,}$/;

    if (currentPassword == "") {
        errorMessage += "Current Password is required.<br>";
    }

    if (newPassword == "") {
        errorMessage += "New Password is required.<br>";
    } else if (!(regex.test(newPassword))) {
        errorMessage += "New Password must be contain an uppercase and lower case and a number and a symbol and must be of 8 characters long.<br>";
    }

    if (confirmPassword == "") {
        errorMessage += "Confirm Password is required.<br>";
    } else if (newPassword != confirmPassword) {
        errorMessage += "New Password and Confirm Password must match.<br>";
    }

    document.getElementById("error-message").innerHTML = errorMessage;

    if (errorMessage == "") {
        return true;
    } else
        return false;
}
