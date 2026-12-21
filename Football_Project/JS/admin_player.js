// Player tab validation and jQuery effects.
function validatePlayer() {
    var form = document.forms["playerForm"];
    var id = form["id"].value;
    var firstName = form["first_name"].value.trim();
    var lastName = form["last_name"].value.trim();
    var nationality = form["nationality"].value.trim();
    var position = form["position"].value;
    var detailedPosition = form["detailed_position"].value;
    var birthDate = form["birth_date"].value;
    var marketValue = form["market_value"].value;
    var matches = form["matches"].value;
    var goals = form["goals"].value;
    var assists = form["assists"].value;
    var rating = form["overall_rating"].value;

    if (id == "" || id <= 0) {
        alert("Player ID must be more than 0");
        return false;
    }
    if (firstName == "" || lastName == "" || nationality == "") {
        alert("Please enter the player's name and nationality");
        return false;
    }
    if (position == "" || detailedPosition == "") {
        alert("Please select both positions");
        return false;
    }

    if ((position == "Goalkeeper" && detailedPosition != "GK") ||
        (position == "Defender" && detailedPosition != "LB" && detailedPosition != "CB" && detailedPosition != "RB") ||
        (position == "Midfielder" && detailedPosition != "CM" && detailedPosition != "CAM") ||
        (position == "Forward" && detailedPosition != "LW" && detailedPosition != "ST" && detailedPosition != "RW")) {
        alert("The detailed position does not match the main position");
        return false;
    }

    if (birthDate == "") {
        alert("Please enter the birth date");
        return false;
    }
    if (marketValue != "" && (isNaN(marketValue) || marketValue < 0 || marketValue > 9999.99)) {
        alert("Market value must be empty or between 0 and 9999.99");
        return false;
    }
    if (matches == "" || isNaN(matches) || matches < 0 || matches % 1 != 0) {
        alert("Matches must be a whole number of 0 or more");
        return false;
    }
    if (goals == "" || isNaN(goals) || goals < 0 || goals % 1 != 0) {
        alert("Goals must be a whole number of 0 or more");
        return false;
    }
    if (assists == "" || isNaN(assists) || assists < 0 || assists % 1 != 0) {
        alert("Assists must be a whole number of 0 or more");
        return false;
    }
    if (rating == "" || isNaN(rating) || rating < 1 || rating > 99 || rating % 1 != 0) {
        alert("Overall rating must be from 1 to 99");
        return false;
    }
    return true;
}

$(document).ready(function () {
    $("#tab-player .admin-msg").hide().fadeIn(700);

    $("#tab-player .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
