function validatePlayedFor() {
    let form = document.forms["playedForForm"];
    let start = form["start_date"].value;
    let end = form["end_date"].value;

    if (form["player_id"].value == "" || form["team_id"].value == "" || start == "") {
        alert("Please choose the player, the team and the start date");
        return false;
    }
    if (end != "" && end <= start) {
        alert("End date must be after the start date (or leave it empty)");
        return false;
    }
    if (form["matches_played_with_team"].value < 0 || form["goals_with_team"].value < 0 || form["assists_with_team"].value < 0) {
        alert("Matches, goals and assists must be 0 or more");
        return false;
    }
    return true;
}

$(document).ready(function () {
    $("#tab-played-for .admin-msg").hide().fadeIn(700);

    $("#tab-played-for .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
