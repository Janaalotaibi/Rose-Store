let userBox = document.querySelector('.header .flex .account-box');

document.querySelector('#user-btn').onclick = () =>{
    userBox.classList.toggle('active');
    navbar.classList.remove('active');
}

let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
    navbar.classList.toggle('active');
    userBox.classList.remove('active');
}

window.onscroll = () =>{
    userBox.classList.remove('active');
    navbar.classList.remove('active');
}


document.addEventListener("DOMContentLoaded", () => {

    // ---------- EMAIL VALIDATION ----------
    const emailInputs = document.querySelectorAll('input[type="email"]');

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    emailInputs.forEach(email => {
        const error = email.nextElementSibling;

        email.addEventListener("input", () => {
            if (email.value === "") {
                clearError(email, error);
            }
            else if (!emailRegex.test(email.value)) {
                showError(email, error, "Please enter a valid email address");
            }
            else {
                showSuccess(email, error);
            }
        });
    });

    // ---------- PASSWORD VALIDATION ----------
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirm-password");

    if (password) {
        const passError = document.getElementById("password-error");

        password.addEventListener("input", () => {
            if (password.value.length < 6) {
                showError(password, passError, "Password must be at least 6 characters");
            } else {
                showSuccess(password, passError);
            }
        });
    }

    // ---------- CONFIRM PASSWORD ----------
    if (confirmPassword) {
        const confirmError = document.getElementById("confirm-error");

        confirmPassword.addEventListener("input", () => {
            if (confirmPassword.value !== password.value) {
                showError(confirmPassword, confirmError, "Passwords do not match");
            } else {
                showSuccess(confirmPassword, confirmError);
            }
        });
    }

    // ---------- HELPER FUNCTIONS ----------
    function showError(input, errorEl, message) {
        if (!errorEl) return;
        errorEl.textContent = message;
        input.classList.add("invalid");
        input.classList.remove("valid");
    }

    function showSuccess(input, errorEl) {
        if (!errorEl) return;
        errorEl.textContent = "";
        input.classList.add("valid");
        input.classList.remove("invalid");
    }

    function clearError(input, errorEl) {
        if (!errorEl) return;
        errorEl.textContent = "";
        input.classList.remove("valid", "invalid");
    }

});
