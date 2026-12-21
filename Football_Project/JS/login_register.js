// JavaScript for the Login / Register page (they count as one page).
// Step 1.2: check the Register form BEFORE it is sent to register_action.php (lecture 7: form validation + regular expressions).

function validateRegister() {
    // 1) read what the user typed
    let form = document.forms["registerForm"];
    let username = form["username"].value.trim();
    let email = form["email"].value.trim();
    let password = form["password"].value;
    let confirmPassword = form["confirm_password"].value;
    let team = form["favorite_team"].value;

    // 2) the rules (regular expressions)
    let usernamePattern = /^[A-Za-z0-9_]{3,20}$/;           // 3-20 letters, numbers or _
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;         // something@something.something

    // 3) check one rule after the other; the first problem stops the form
    let error = "";
    if (username == "" || email == "" || password == "" || confirmPassword == "") {
        error = "Please fill all fields";
    } else if (!usernamePattern.test(username)) {
        error = "Username: 3 to 20 letters, numbers or _ only";
    } else if (!emailPattern.test(email)) {
        error = "Please enter a valid email";
    } else if (password.length < 6) {
        error = "Password must be at least 6 characters";
    } else if (password != confirmPassword) {
        error = "The two passwords are not the same";
    } else if (team == "") {
        error = "Please choose your favorite team";
    }

    // 4) show the problem on the page and stop, or let the form go
    if (error != "") {
        document.getElementById("registerError").innerHTML = error;
        return false;    // false = do NOT send the form
    }
    return true;         // true = send the form to register_action.php
}