function validateRegisterForm() {
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const regCode = document.getElementById('reg_code').value.trim();

    if (username.length < 3) {
        alert("Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.");
        return false;
    }
    if (!email.includes('@') || !email.includes('.')) {
        alert("Παρακαλώ εισάγετε έγκυρο email.");
        return false;
    }
    if (password.length < 6) {
        alert("Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
        return false;
    }
    if (regCode === "") {
        alert("Ο ειδικός κωδικός εγγραφής είναι υποχρεωτικός.");
        return false;
    }
    return true;
}

function validateLoginForm() {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    if (email === "" || password === "") {
        alert("Συμπληρώστε email και κωδικό πρόσβασης.");
        return false;
    }
    return true;
}