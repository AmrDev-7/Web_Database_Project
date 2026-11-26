function selectMode(mode) {
    if (mode == "mystery") {
        document.getElementById("modeMystery").checked = true;
        document.getElementById("cardMystery").className = "modeCard modeSelected";
        document.getElementById("cardNormal").className = "modeCard";
    } else {
        document.getElementById("modeNormal").checked = true;
        document.getElementById("cardNormal").className = "modeCard modeSelected";
        document.getElementById("cardMystery").className = "modeCard";
    }
}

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

    localStorage.setItem("gameMode", mode);
    localStorage.setItem("gameDifficulty", difficulty);
    window.location.href = "Build_team.html";
}