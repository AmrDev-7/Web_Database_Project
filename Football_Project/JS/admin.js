function openTab(name) {
    $(".admin-panel").hide();
    $("#panel-" + name).fadeIn();
    $(".tab-btn").fadeTo(200, 0.6);
    $("#btn-" + name).fadeTo(200, 1);
}

function addTab(name) {
    $("#btn-" + name).click(function () {
        openTab(name);
    });
}

$(document).ready(function () {
   const names = ["stadium", "team", "users", "player", "player_award", "played_for", "wins_award", "manager", "managed", "trophy", "wins_trophy"];
    for (let i = 0; i < names.length; i++) {
        addTab(names[i]);
    }
    // an unknown ?tab= opens the first tab
    if (names.indexOf(currentTab) == -1) {
        openTab("stadium");
    } else {
        openTab(currentTab);
    }
});