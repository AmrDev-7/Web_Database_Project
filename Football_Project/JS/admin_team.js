// Team tab (admin_tabs/team.php)
// 1) form validation before sending (lecture 7: document.forms)
function validateTeam() {
    let form = document.forms["teamForm"];
    let id = form["id"].value;
    let name = form["name"].value.trim();
    let city = form["city"].value.trim();
    let founded = form["founded"].value;
    let stadium = form["stadium"].value;

    if (id == "" || id <= 0) {
        alert("ID must be a number more than 0");
        return false;
    }
    if (name == "" || city == "") {
        alert("Please write the team name and city");
        return false;
    }
    if (founded == "" || founded < 1850 || founded > 2026) {
        alert("Founded year must be between 1850 and 2026");
        return false;
    }
    if (stadium == "") {
        alert("Please choose the team's stadium");
        return false;
    }
    return true;
}

// 2) jQuery effects (lecture 9)
$(document).ready(function () {
    // the result message appears slowly
    $("#tab-team .admin-msg").hide().fadeIn(700);

    // highlight the row under the mouse
    $("#tab-team .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
