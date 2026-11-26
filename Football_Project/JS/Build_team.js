var mode = localStorage.getItem("gameMode");
var diff = localStorage.getItem("gameDifficulty");
if (!mode) mode = "normal";
if (!diff) diff = "normal";

var names = [
    "Hazard", "Son", "Diaz", "Gordon", "Mitoma", "Mudryk",
    "Henry", "Haaland", "Isak", "Watkins", "Jackson", "Maupay",
    "Salah", "Ronaldo", "Saka", "Palmer", "Bowen", "Antony",
    "De Bruyne", "Gerrard", "Rodri", "Rice", "Mac Allister", "Mainoo", "Phillips",
    "Lampard", "Ozil", "Odegaard", "Maddison", "Eze", "Mount",
    "A. Cole", "Evra", "Robertson", "Gvardiol", "Cucurella", "Mykolenko",
    "Van Dijk", "Terry", "Vidic", "Saliba", "Gabriel", "Maguire", "Holding",
    "Trent", "Walker", "R. James", "B. White", "Trippier", "Wan-Bissaka",
    "Schmeichel", "Cech", "Alisson", "Martinez", "Pickford", "Onana"
];

var rates = [
    93, 91, 86, 82, 77, 68,
    95, 93, 87, 83, 76, 67,
    94, 94, 88, 84, 78, 69,
    94, 93, 91, 86, 82, 76, 68,
    93, 90, 87, 82, 77, 69,
    93, 90, 86, 82, 76, 68,
    93, 93, 91, 87, 83, 76, 67,
    91, 90, 85, 82, 77, 69,
    94, 92, 88, 84, 77, 69
];

var positions = [
    "LW", "LW", "LW", "LW", "LW", "LW",
    "ST", "ST", "ST", "ST", "ST", "ST",
    "RW", "RW", "RW", "RW", "RW", "RW",
    "CM", "CM", "CM", "CM", "CM", "CM", "CM",
    "CAM", "CAM", "CAM", "CAM", "CAM", "CAM",
    "LB", "LB", "LB", "LB", "LB", "LB",
    "CB", "CB", "CB", "CB", "CB", "CB", "CB",
    "RB", "RB", "RB", "RB", "RB", "RB",
    "GK", "GK", "GK", "GK", "GK", "GK"
];

var openSlots, slotTiers, used, choices, target, picked, reveal, total, count;

function get(id) {
    return document.getElementById(id);
}

function has(arr, val) {
    for (var i = 0; i < arr.length; i++) {
        if (arr[i] == val) return true;
    }
    return false;
}

function getTier(rate) {
    if (rate >= 90) return "tierIcon";
    if (rate >= 80) return "tierGold";
    if (rate >= 70) return "tierSilver";
    return "tierBronze";
}

function playAnim(elem, baseClass, animClass) {
    elem.className = baseClass;
    setTimeout(function() {
        elem.className = animClass;
    }, 20);
}

function setCard(i, r, n) {
    get("pickRate" + i).innerHTML = "<strong>" + r + "</strong>";
    get("pickName" + i).innerHTML = "<strong>" + n + "</strong>";
}

function refreshPitch() {
    for (var j = 0; j < 11; j++) {
        if (openSlots[j] == "") {
            get("slot" + j).className = "card " + slotTiers[j];
        } else {
            get("slot" + j).className = "card";
        }
    }
}

function refreshPicks() {
    for (var i = 0; i < 4; i++) {
        if (mode == "mystery" && i < reveal) {
            get("pick" + i).className = "pick pickPassed";
        } else if (mode == "mystery" && i > reveal) {
            get("pick" + i).className = "pick pickHidden";
        } else {
            get("pick" + i).className = "pick " + getTier(rates[choices[i]]);
        }
    }
}

function drawRound() {
    picked = -1;
    reveal = 0;
    choices = [];
    refreshPitch();

    while (choices.length < 4) {
        var r = Math.floor(Math.random() * names.length);
        if (!used[r] && has(openSlots, positions[r]) && !has(choices, r)) {
            choices.push(r);
        }
    }

    for (var i = 0; i < 4; i++) {
        var p = choices[i];
        if (mode == "normal" || i == 0) {
            setCard(i, rates[p], names[p] + "<br>(" + positions[p] + ")");
            playAnim(get("pick" + i), "pick " + getTier(rates[p]), "pick " + getTier(rates[p]) + " cardFlip");
        } else {
            setCard(i, "?", "Hidden");
            playAnim(get("pick" + i), "pick pickHidden", "pick pickHidden cardFlip");
        }
    }

    get("chooseTitle").style.color = "#ffd700";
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
    refreshPitch();

    for (var k = 0; k < 4; k++) {
        if (k == i) {
            get("pick" + k).className = "pick " + getTier(rates[choices[k]]) + " pickSelected";
        } else if (mode == "mystery" && k < reveal) {
            get("pick" + k).className = "pick pickPassed";
        } else if (mode == "mystery" && k > reveal) {
            get("pick" + k).className = "pick pickHidden pickDim";
        } else {
            get("pick" + k).className = "pick " + getTier(rates[choices[k]]) + " pickDim";
        }
    }

    var pos = positions[choices[i]];
    get("chooseTitle").style.color = "#00e1ff";
    get("chooseTitle").innerHTML = "<strong>Put in " + pos + "</strong>";

    for (var j = 0; j < 11; j++) {
        if (openSlots[j] == pos) {
            get("slot" + j).className = "card cardTarget";
        }
    }
}

function passPlayer() {
    if (reveal >= 3 || count == 11) return;

    picked = -1;
    setCard(reveal, "X", "Passed");
    reveal = reveal + 1;
    refreshPitch();
    refreshPicks();

    var p = choices[reveal];
    setCard(reveal, rates[p], names[p] + "<br>(" + positions[p] + ")");
    playAnim(get("pick" + reveal), "pick " + getTier(rates[p]), "pick " + getTier(rates[p]) + " cardFlip");

    get("chooseTitle").style.color = "#ffd700";
    if (reveal == 3) {
        get("passBtn").style.display = "none";
        get("chooseTitle").innerHTML = "<strong>Pick Last Card</strong>";
    } else {
        get("chooseTitle").innerHTML = "<strong>Pick or Pass</strong>";
    }
}

function selectSlot(slot, pos) {
    if (openSlots[slot] == "") return;

    if (picked == -1) {
        get("chooseTitle").style.color = "#ff6b6b";
        get("chooseTitle").innerHTML = "<strong>Pick a Card First!</strong>";
        return;
    }

    var p = choices[picked];
    if (positions[p] != pos) {
        get("chooseTitle").style.color = "#ff6b6b";
        get("chooseTitle").innerHTML = "<strong>Needs " + positions[p] + "!</strong>";
        playAnim(get("slot" + slot), "card", "card cardWrong");
        setTimeout(function() {
            if (openSlots[slot] != "") get("slot" + slot).className = "card";
        }, 420);
        return;
    }

    var tier = getTier(rates[p]);
    slotTiers[slot] = tier;
    get("rate" + slot).innerHTML = rates[p];
    get("rate" + slot).style.color = "#ffd700";
    get("name" + slot).innerHTML = names[p];

    openSlots[slot] = "";
    used[p] = true;
    total = total + rates[p];
    count = count + 1;

    var avg = Math.round(total / count);
    get("teamRat").innerHTML = "<strong>" + avg + "</strong>";
    if (avg >= target) get("teamRat").style.color = "#38e56e";
    else get("teamRat").style.color = "#ffffff";

    if (count == 11) {
        refreshPitch();
        playAnim(get("slot" + slot), "card " + tier, "card " + tier + " cardSlam");
        get("chooseTitle").style.color = "#38e56e";
        get("chooseTitle").innerHTML = "<strong>Squad Complete!</strong>";
        get("passBtn").style.display = "none";
        for (var i = 0; i < 4; i++) {
            setCard(i, "", "Done");
            get("pick" + i).className = "pick pickDim";
        }
        setTimeout(function() { showResult(avg); }, 550);
    } else {
        drawRound();
        playAnim(get("slot" + slot), "card " + tier, "card " + tier + " cardSlam");
    }
}

function showResult(avg) {
    var title = get("modalTitle");
    var msg = get("modalMsg");

    if (avg >= target) {
        title.innerHTML = "YOU WIN!";
        title.style.color = "#38e56e";
        msg.innerHTML = "Your final rating is <strong>" + avg + "</strong> and you beat the <strong>" + target + "+</strong> target!";
    } else {
        title.innerHTML = "GAME OVER";
        title.style.color = "#ff5c5c";
        msg.innerHTML = "Your final rating is <strong>" + avg + "</strong> (Target: <strong>" + target + "+</strong>). Try again!";
    }

    get("resultModal").style.display = "block";
}

function goBack() {
    window.location.href = "CHOOSEMODBUILD.html";
}

function resetGame() {
    get("resultModal").style.display = "none";
    openSlots = ["LW", "ST", "RW", "CM", "CAM", "CM", "LB", "CB", "CB", "RB", "GK"];
    slotTiers = [];
    used = [];
    total = 0;
    count = 0;

    for (var i = 0; i < 11; i++) {
        get("rate" + i).innerHTML = "+";
        get("rate" + i).style.color = "#d6e3d9";
        get("name" + i).innerHTML = "Pick";
        get("slot" + i).className = "card";
    }

    if (diff == "easy") target = Math.floor(Math.random() * 11) + 70;
    else if (diff == "hard") target = Math.floor(Math.random() * 6) + 90;
    else target = Math.floor(Math.random() * 11) + 80;

    get("modeBadge").innerHTML = mode + " • " + diff;
    get("targetRat").innerHTML = "<strong>" + target + "+</strong>";
    get("teamRat").innerHTML = "<strong>0</strong>";
    get("teamRat").style.color = "#38e56e";
    drawRound();
}

resetGame();