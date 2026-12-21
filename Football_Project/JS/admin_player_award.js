// Player Award tab validation and jQuery effects.
function validatePlayerAward() {
    var form = document.forms["playerAwardForm"];
    var id = form["id"].value;
    var name = form["name"].value.trim();
    var type = form["type"].value;

    if (id == "" || id <= 0) {
        alert("Award ID must be more than 0");
        return false;
    }
    if (name == "") {
        alert("Please enter the award name");
        return false;
    }
    if (type == "") {
        alert("Please select the award type");
        return false;
    }
    return true;
}

$(document).ready(function () {
    $("#tab-player-award .admin-msg").hide().fadeIn(700);

    $("#tab-player-award .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
