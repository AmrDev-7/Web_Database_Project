// Wins Award tab validation and jQuery effects.
function validateWinsAward() {
    var form = document.forms["winsAwardForm"];
    var playerId = form["player_id"].value;
    var awardId = form["award_id"].value;
    var timesWon = form["times_won"].value;

    if (playerId == "" || !/^[0-9]+$/.test(playerId) || playerId <= 0) {
        alert("Please select a player");
        return false;
    }
    if (awardId == "" || !/^[0-9]+$/.test(awardId) || awardId <= 0) {
        alert("Please select an award");
        return false;
    }
    if (timesWon == "" || !/^[0-9]+$/.test(timesWon) || timesWon < 1) {
        alert("Times Won must be at least 1");
        return false;
    }
    return true;
}

$(document).ready(function () {
    $("#tab-wins-award .admin-msg").hide().fadeIn(700);

    $("#tab-wins-award .admin-table tr").on({
        mouseenter: function () {
            this.style.backgroundColor = "#e8f1fb";
        },
        mouseleave: function () {
            this.style.backgroundColor = "";
        }
    });
});
