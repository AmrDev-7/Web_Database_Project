// Trophies tab (admin_tabs/trophy.php) - Martinous
// 1) form validation before sending
function validateTrophy() {
    var form = document.forms["trophyForm"];

    if (!/^[0-9]+$/.test(form["id"].value) || Number(form["id"].value) < 1) {
        alert("The ID must be a number (1 or more)");
        return false;
    }
    if (form["name"].value.trim() == "") {
        alert("Please write the trophy name");
        return false;
    }
    if (form["category"].value == "") {
        alert("Please choose a category");
        return false;
    }
    return true;
}

// 2) jQuery effects
$(document).ready(function () {
    $("#tab-trophy .admin-msg").hide().fadeIn(700);

    $("#tab-trophy .admin-table tr").on({
        mouseenter: function () {
            $(this).css("background-color", "#fdf3d0");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
