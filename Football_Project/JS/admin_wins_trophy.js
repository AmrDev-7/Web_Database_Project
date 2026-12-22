// Trophy Winners tab (admin_tabs/wins_trophy.php) - Martinous
// 1) form validation before sending
function validateWinsTrophy() {
    var form = document.forms["winsTrophyForm"];

    if (form["team_id"].value == "" || form["trophy_id"].value == "") {
        alert("Please choose the club and the trophy");
        return false;
    }
    if (!/^[0-9]+$/.test(form["titles"].value) || Number(form["titles"].value) < 1) {
        alert("Number of titles must be 1 or more");
        return false;
    }
    return true;
}

// 2) jQuery effects
$(document).ready(function () {
    $("#tab-wins-trophy .admin-msg").hide().fadeIn(700);

    $("#tab-wins-trophy .admin-table tr").on({
        mouseenter: function () {
            $(this).css("background-color", "#fdf3d0");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
