function startGame() {
    var mode = "";
    if (document.getElementById("modeMystery").checked) {
        mode = "mystery";
    } else if (document.getElementById("modeNormal").checked) {
        mode = "normal";
    }

    var difficulty = document.getElementById("diffSelect").value;

    if (mode == "") {
        alert("Please select a game mode first!");
        return;
    }

    if (difficulty == "") {
        alert("Please choose a difficulty level first!");
        return;
    }

    try {
        localStorage.setItem("gameMode", mode);
        localStorage.setItem("gameDifficulty", difficulty);
    } catch (e) {}
    window.location.href = "Build_team.html?mode=" + mode + "&difficulty=" + difficulty;
}