var mode = selectedMode;
var diff = selectedDifficulty;
var names = [];
var rates = [];
var positions = [];
var playerIds = [];
var imageUrls = [];

for (var i = 0; i < playersData.length; i++) {
    names[i] = playersData[i].short_name;
    rates[i] = playersData[i].rating * 1;
    positions[i] = playersData[i].player_position;
    playerIds[i] = playersData[i].player_id * 1;
    imageUrls[i] = playersData[i].image_url || "";
}

var openSlots, slotTiers, used, choices, target, picked, reveal, total, count;
var slotPlayerIds;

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

function playAnim(elem, baseClass) {
    elem.className = baseClass;
    $(elem).stop(true, true).fadeTo(100, 0.45).fadeTo(180, 1);
}

function setCard(i, r, n, playerIndex) {
    get("pickRate" + i).innerHTML = "<strong>" + r + "</strong>";
    get("pickName" + i).innerHTML = "<strong>" + n + "</strong>";

    $("#pick" + i + " .pickPhoto").remove();

    if (playerIndex !== undefined && imageUrls[playerIndex] != "") {
        $("#pick" + i).prepend(
            '<img class="pickPhoto" src="' + imageUrls[playerIndex] + '" alt="">'
        );
    }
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

    var attempts = 0;

    while (choices.length < 4 && attempts < names.length * 10) {
        var r = Math.floor(Math.random() * names.length);

        if (!used[r] && has(openSlots, positions[r]) && !has(choices, r)) {
            choices.push(r);
        }

        attempts++;
    }

    if (choices.length < 4) {
        get("chooseTitle").style.color = "#ff6b6b";
        get("chooseTitle").innerHTML = "<strong>Not enough available players!</strong>";
        $("#passBtn").hide();
        alert("Not enough available players for this round.");
        return;
    }

    for (var i = 0; i < 4; i++) {
        var p = choices[i];

        if (mode == "normal" || i == 0) {
            setCard(i, rates[p], names[p] + "<br>(" + positions[p] + ")", p);
            playAnim(get("pick" + i), "pick " + getTier(rates[p]));
        } else {
            setCard(i, "?", "Hidden");
            playAnim(get("pick" + i), "pick pickHidden");
        }
    }

    get("chooseTitle").style.color = "#ffd700";

    if (mode == "mystery") {
        get("chooseTitle").innerHTML = "<strong>Pick or Pass</strong>";
        $("#passBtn").show();
    } else {
        get("chooseTitle").innerHTML = "<strong>Choose Player</strong>";
        $("#passBtn").hide();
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

            $("#slot" + j).stop(true, true)
                .fadeTo(150, 0.55)
                .fadeTo(150, 1);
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

    setCard(reveal, rates[p], names[p] + "<br>(" + positions[p] + ")", p);
    playAnim(get("pick" + reveal), "pick " + getTier(rates[p]));

    get("chooseTitle").style.color = "#ffd700";

    if (reveal == 3) {
        $("#passBtn").hide();
        get("chooseTitle").innerHTML = "<strong>Pick Last Card</strong>";
    } else {
        get("chooseTitle").innerHTML = "<strong>Pick or Pass</strong>";
    }
}

function prepareSaveForm(avg) {
    var slotPositions = ["LW", "ST", "RW", "CM", "CAM", "CM", "LB", "CB", "CB", "RB", "GK"];

    get("saveTeamRating").value = avg;
    get("saveMode").value = mode;
    get("saveDifficulty").value = diff;

    for (var i = 0; i < 11; i++) {
        get("savePlayer" + i).value = slotPlayerIds[i];
        get("saveSlot" + i).value = slotPositions[i];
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

        playAnim(get("slot" + slot), "card cardWrong");

        $("#slot" + slot).stop(true, true)
            .fadeTo(100, 0.3)
            .fadeTo(180, 1, function() {
                if (openSlots[slot] != "") {
                    get("slot" + slot).className = "card";
                }
            });

        return;
    }

    var tier = getTier(rates[p]);

    slotTiers[slot] = tier;
    slotPlayerIds[slot] = playerIds[p];

    get("rate" + slot).innerHTML = rates[p];
    get("rate" + slot).style.color = "#ffd700";
    get("name" + slot).innerHTML = names[p];

    // Show the player's image inside the selected pitch card
    if (imageUrls[p] != "") {
        $("#slot" + slot).prepend(
            '<img class="pitchPhoto" src="' + imageUrls[p] + '" alt="">'
        );
    }

    openSlots[slot] = "";
    used[p] = true;

    total = total + rates[p];
    count = count + 1;

    var avg = Math.round(total / count);

    get("teamRat").innerHTML = "<strong>" + avg + "</strong>";

    if (avg >= target) {
        get("teamRat").style.color = "#38e56e";
    } else {
        get("teamRat").style.color = "#ffffff";
    }

    refreshPitch();

    if (count == 11) {
        get("chooseTitle").style.color = "#38e56e";
        get("chooseTitle").innerHTML = "<strong>Squad Complete!</strong>";

        $("#passBtn").hide();

        for (var i = 0; i < 4; i++) {
            setCard(i, "", "Done");
            get("pick" + i).className = "pick pickDim";
        }

        prepareSaveForm(avg);

        $("#slot" + slot).stop(true, true)
            .fadeTo(120, 0.35)
            .fadeTo(180, 1, function() {
                showResult(avg);
            });

    } else {
        drawRound();
        playAnim(get("slot" + slot), "card " + tier);
    }
}

function showResult(avg) {
    var title = get("modalTitle");
    var msg = get("modalMsg");

    if (avg >= target) {
        title.innerHTML = "YOU WIN!";
        title.style.color = "#38e56e";

        msg.innerHTML = "Your final rating is <strong>" + avg +
            "</strong> and you beat the <strong>" + target +
            "+</strong> target!";

    } else {
        title.innerHTML = "GAME OVER";
        title.style.color = "#ff5c5c";

        msg.innerHTML = "Your final rating is <strong>" + avg +
            "</strong> (Target: <strong>" + target +
            "+</strong>). Try again!";
    }

    $("#resultModal").stop(true, true).fadeIn(350);
}

function goBack() {
    window.location.href = "CHOOSEMODBUILD.php";
}

function resetGame() {
    $("#resultModal").stop(true, true).fadeOut(200);

    openSlots = ["LW", "ST", "RW", "CM", "CAM", "CM", "LB", "CB", "CB", "RB", "GK"];
    slotTiers = [];
    slotPlayerIds = [];
    used = [];
    total = 0;
    count = 0;

    for (var i = 0; i < 11; i++) {
        get("rate" + i).innerHTML = "+";
        get("rate" + i).style.color = "#d6e3d9";
        get("name" + i).innerHTML = "Pick";
        get("slot" + i).className = "card";

        // Remove the old player image when resetting
        $("#slot" + i + " .pitchPhoto").remove();
    }

    if (diff == "easy") {
        target = Math.floor(Math.random() * 11) + 70;
    } else if (diff == "hard") {
        target = Math.floor(Math.random() * 6) + 90;
    } else {
        target = Math.floor(Math.random() * 11) + 80;
    }

    get("modeBadge").innerHTML = mode + " • " + diff;
    get("targetRat").innerHTML = "<strong>" + target + "+</strong>";
    get("teamRat").innerHTML = "<strong>0</strong>";
    get("teamRat").style.color = "#38e56e";

    drawRound();
}

$(document).ready(function() {
    $(".card, .pick").mouseenter(function() {
        $(this).stop().animate({opacity: 0.8}, 120);
    });

    $(".card, .pick").mouseleave(function() {
        $(this).stop().animate({opacity: 1}, 120);
    });

    resetGame();
});