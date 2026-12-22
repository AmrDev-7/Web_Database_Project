function validateUser() {
    let form = document.forms["usersForm"];
    let action = form["action"].value;
    let username = form["username"].value.trim();
    let email = form["email"].value.trim();
    let password = form["password"].value;
    let team = form["favorite_team"].value;

    let usernamePattern = /^[A-Za-z0-9_]{3,20}$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!usernamePattern.test(username)) {
        alert("Username: 3 to 20 letters, numbers or _ only");
        return false;
    }
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email");
        return false;
    }
    if (action == "add" && password.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }
    if (action == "edit" && password != "" && password.length < 6) {
        alert("The new password must be at least 6 characters (or leave it empty)");
        return false;
    }
    if (team == "") {
        alert("Please choose the favorite team");
        return false;
    }
    return true;
}

$(document).ready(function () {
    // the result message appears slowly
    $("#tab-users .admin-msg").hide().fadeIn(700);

    $("#tab-users .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
