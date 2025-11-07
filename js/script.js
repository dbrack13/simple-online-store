document.addEventListener('DOMContentLoaded', function () {
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const verifyPasswordInput = document.getElementById('verify_password');
    const createAccountButton = document.getElementById('create-account-button');

    const passwordFeedback = document.getElementById('password-feedback');
    const verifyFeedback = document.getElementById('verify-feedback');

    function validateInputs() {
        console.log('Validating inputs...'); // Debugging line
        let isValid = true;

        // Username must not be empty
        if (usernameInput.value.trim() === '') {
            console.log('Username is empty'); // Debugging line
            isValid = false;
        }

        // Password must contain at least one number and be at least 8 characters long
        const passwordValue = passwordInput.value;
        const passwordRegex = /^(?=.*[0-9]).{8,}$/;

        if (!passwordRegex.test(passwordValue)) {
            passwordFeedback.textContent = 'Password must contain at least one number and be at least 8 characters long';
            console.log('Password does not meet criteria'); // Debugging line
            isValid = false;
        } else {
            passwordFeedback.textContent = '';
        }

        // Password and verify password must match
        if (passwordValue !== verifyPasswordInput.value) {
            verifyFeedback.textContent = 'Passwords do not match';
            console.log('Passwords do not match'); // Debugging line
            isValid = false;
        } else {
            verifyFeedback.textContent = '';
        }

        // Enable or disable the create account button
        createAccountButton.disabled = !isValid;
        console.log('Button state:', !isValid ? 'Disabled' : 'Enabled'); // Debugging line
    }

    // Add event listeners to inputs
    usernameInput.addEventListener('input', validateInputs);
    passwordInput.addEventListener('input', validateInputs);
    verifyPasswordInput.addEventListener('input', validateInputs);
});