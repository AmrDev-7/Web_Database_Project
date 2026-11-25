var mode = localStorage.getItem("gameMode");
var diff = localStorage.getItem("gameDifficulty");
if (!mode) mode = "normal";
if (!diff) diff = "normal";

var names = ["Hazard","Son","Diaz","Rashford","Henry","Haaland","Watkins","Nunez","Ronaldo","Salah","Saka","Antony","Gerrard","De Bruyne","Rodri","Rice","Mainoo","Lampard","Ozil","Odegaard","Mount","A. Cole","Robertson","Shaw","Mykolenko","Van Dijk","Terry","Vidic","Saliba","Maguire","Trent","Walker","R. James","Trippier","Schmeichel","Cech","Alisson","Onana"];
var rates = [93,91,86,80,95,94,85,81,95,94,90,76,94,94,92,88,79,93,90,89,78,93,89,83,77,93,93,92,89,80,91,90,86,82,94,93,91,81];
var positions = ["LW","LW","LW","LW","ST","ST","ST","ST","RW","RW","RW","RW","CM","CM","CM","CM","CM","CAM","CAM","CAM","CAM","LB","LB","LB","LB","CB","CB","CB","CB","CB","RB","RB","RB","RB","GK","GK","GK","GK"];

var openSlots, used, choices, target, picked, reveal, total, count;

function get(id) {
    return document.getElementById(id);
}

function has(arr, val) {
    for (var i = 0; i < arr.length; i++) {
        if (arr[i] == val) return true;
    }
    return false;
}

function setCard(i, r, n) {
    get("pickRate" + i).innerHTML = "<strong>" + r + "</strong>";
    get("pickName" + i).innerHTML = "<strong>" + n + "</strong>";
}

function clearHighlight() {
    for (var i = 0; i < 4; i++) {
        if (mode == "mystery" && i < reveal) get("pick" + i).className = "pickDim";
        else get("pick" + i).className = "pick";
    }
    for (var j = 0; j < 11; j++) {
        if (openSlots[j] == "") get("slot" + j).className = "cardFilled";
        else get("slot" + j).className = "card";
    }
}

function drawRound() {
    picked = -1;
    reveal = 0;
    choices = [];
    clearHighlight();

    while (choices.length < 4) {
        var r = Math.floor(Math.random() * names.length);
        if (!used[r] && has(openSlots, positions[r]) && !has(choices, r)) {
            choices.push(r);
        }
    }

    for (var i = 0; i < 4; i++) {
        var p = choices[i];
        if (mode == "normal" || i == 0) setCard(i, rates[p], names[p] + "<br>(" + positions[p] + ")");
        else setCard(i, "?", "Hidden");
    }

    if (mode == "mystery") {
        get("chooseTitle").innerHTML = "<strong>Pick or Pass</strong>";
        get("passBtn").style.display = "block";
    } else {
        get("chooseTitle").innerHTML = "<strong>Choose Player</strong>";
        get("passBtn").style.display = "none";
    }
}

function choosePlayer(i) {
    if (count == 11) return;
    if (mode == "mystery" && i != reveal) return;

    picked = i;
    clearHighlight();

    for (var k = 0; k < 4; k++) {
        if (k == i) get("pick" + k).className = "pickActive";
        else get("pick" + k).className = "pickDim";
    }

    var pos = positions[choices[i]];
    get("chooseTitle").innerHTML = "<strong>Put in " + pos + "</strong>";

    for (var j = 0; j < 11; j++) {
        if (openSlots[j] == pos) get("slot" + j).className = "cardTarget";
    }
}

function passPlayer() {
    if (reveal >= 3 || count == 11) return;

    picked = -1;
    setCard(reveal, "X", "Passed");
    reveal = reveal + 1;
    clearHighlight();

    var p = choices[reveal];
    setCard(reveal, rates[p], names[p] + "<br>(" + positions[p] + ")");
    get("chooseTitle").innerHTML = "<strong>Pick or Pass</strong>";
    if (reveal == 3) get("passBtn").style.display = "none";
}

function selectSlot(slot, pos) {
    if (openSlots[slot] == "") return;
    if (picked == -1) {
        alert("Choose a player card first!");
        return;
    }

    var p = choices[picked];
    if (positions[p] != pos) {
        alert("Wrong position! " + names[p] + " is " + positions[p]);
        return;
    }

    get("rate" + slot).innerHTML = rates[p];
    get("rate" + slot).style.color = "#ffd700";
    get("name" + slot).innerHTML = names[p];

    openSlots[slot] = "";
    used[p] = true;
    total = total + rates[p];
    count = count + 1;

    var avg = Math.round(total / count);
    get("teamRat").innerHTML = "<strong>" + avg + "</strong>";

    if (count == 11) {
        clearHighlight();
        get("chooseTitle").innerHTML = "<strong>Squad Complete!</strong>";
        get("passBtn").style.display = "none";
        for (var i = 0; i < 4; i++) setCard(i, "", "Done");
        if (avg >= target) alert("You Win! Rating: " + avg + " (Target: " + target + "+)");
        else alert("Game Over! Rating: " + avg + " (Target: " + target + "+)");
    } else {
        drawRound();
    }
}

function resetGame() {
    openSlots = ["LW","ST","RW","CM","CAM","CM","LB","CB","CB","RB","GK"];
    used = [];
    total = 0;
    count = 0;

    for (var i = 0; i < 11; i++) {
        get("rate" + i).innerHTML = "+";
        get("rate" + i).style.color = "#d6e3d9";
        get("name" + i).innerHTML = "Pick";
    }

    if (diff == "easy") target = Math.floor(Math.random() * 11) + 70;
    else if (diff == "hard") target = Math.floor(Math.random() * 6) + 90;
    else target = Math.floor(Math.random() * 11) + 80;

    get("targetRat").innerHTML = "<strong>" + target + "+</strong>";
    get("teamRat").innerHTML = "<strong>0</strong>";
    drawRound();
}

resetGame();