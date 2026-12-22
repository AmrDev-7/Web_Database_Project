// Played For tab (admin_tabs/played_for.php) - Kareem
// 1) form validation before sending (lecture 7: document.forms)
function validatePlayedFor() {
    let form = document.forms["playedForForm"];
    let start = form["start_date"].value;
    let end = form["end_date"].value;

    if (form["player_id"].value == "" || form["team_id"].value == "" || start == "") {
        alert("Please choose the player, the team and the start date");
        return false;
    }
    // dates written as YYYY-MM-DD can be compared as text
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

// 2) jQuery effects (lecture 9)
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
