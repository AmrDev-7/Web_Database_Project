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
        return false;
    }
    if (difficulty == "") {
        alert("Please choose a difficulty level first!");
        return false;
    }
    return true;
}
$(document).ready(function() {
    $(".setupBox").hide();
    $(".setupBox").fadeIn(450);
    $(".modeCard").mouseenter(function() {
        $(this).stop().animate({
            marginTop: "-4px"
        }, 200);
    });
    $(".modeCard").mouseleave(function() {
        $(this).stop().animate({
            marginTop: "0px"
        }, 200);
    });
    $(".playBtn").mouseenter(function() {
        $(this).stop().animate({
            width: "280px"
        }, 200);
    });
    $(".playBtn").mouseleave(function() {
        $(this).stop().animate({
            width: "270px"
        }, 200);
    });
});