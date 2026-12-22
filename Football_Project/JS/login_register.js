
function validateRegister() {
    let form = document.forms["registerForm"];
    let username = form["username"].value.trim();
    let email = form["email"].value.trim();
    let password = form["password"].value;
    let confirmPassword = form["confirm_password"].value;
    let team = form["favorite_team"].value;

    let usernamePattern = /^[A-Za-z0-9_]{3,20}$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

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

    if (error != "") {
        document.getElementById("registerError").innerHTML = error;

        $("#registerError").hide().fadeIn(400);
        $(".register_fieldset").stop(true, true)
            .animate({ marginLeft: "-12px" }, 70)
            .animate({ marginLeft: "12px" }, 70)
            .animate({ marginLeft: "0px" }, 70);

        return false;
    }
    return true;
}

$(document).ready(function () {

    $(".login_containor").hide().fadeIn(800);

    $(".login_success").hide().slideDown(600);
    $(".login_error").hide();
    if ($(".login_error").text().trim() != "") {
        $(".login_error").slideDown(600);
    }
});