const photoInput = document.getElementById("photo-input");
const cardPhoto = document.getElementById("card-photo");
const dropArea = document.getElementById("drop-area");
const placeholder = document.getElementById("photo-placeholder");
const removeBtn = document.getElementById("remove-photo-btn");
const downloadBtn = document.getElementById("download-btn");
const randomBtn = document.getElementById("random-btn");
const cardElement = document.getElementById("card-to-download");

// 1. رفع وعرض الصورة
function showPhoto(file) {
    if (file && file.type.startsWith("image/")) {
        cardPhoto.src = URL.createObjectURL(file);
        cardPhoto.style.display = "block";
        placeholder.style.display = "none";
        dropArea.classList.add("has-photo");
        removeBtn.style.display = "block";
    }
}

removeBtn.addEventListener("click", function () {
    cardPhoto.src = "";
    cardPhoto.style.display = "none";
    placeholder.style.display = "block";
    dropArea.classList.remove("has-photo");
    removeBtn.style.display = "none";
    photoInput.value = "";
});

photoInput.addEventListener("change", function () {
    showPhoto(this.files[0]);
});

dropArea.addEventListener("dragover", function (e) {
    e.preventDefault();
    dropArea.style.backgroundColor = "rgba(255, 255, 255, 0.35)";
});

dropArea.addEventListener("dragleave", function () {
    dropArea.style.backgroundColor = "transparent";
});

dropArea.addEventListener("drop", function (e) {
    e.preventDefault();
    dropArea.style.backgroundColor = "transparent";
    const file = e.dataTransfer.files[0];
    showPhoto(file);
});

// 2. لعبة توليد كارت عشوائي (Random Stats & Position)
randomBtn.addEventListener("click", function () {
    const positions = ["ST", "LW", "RW", "CAM", "CM", "CDM", "CB", "LB", "RB", "GK"];
    const randomPos = positions[Math.floor(Math.random() * positions.length)];
    document.getElementById("card-pos").value = randomPos;

    const statInputs = document.querySelectorAll(".stat-num");
    let total = 0;

    statInputs.forEach(function (input) {
        // رقم عشوائي بين 65 و 99
        const randomStat = Math.floor(Math.random() * 35) + 65;
        input.value = randomStat;
        total += randomStat;
    });

    // حساب التقييم الكلي بناءً على الطاقات العشوائية
    document.getElementById("card-ovr").value = Math.round(total / 6);

    // jQuery: the card fades out and back in, like a new card was drawn
    $("#card-to-download").stop(true, true).fadeTo(150, 0.3).fadeTo(350, 1);
});

// 3. تحميل الكارت كصورة PNG
downloadBtn.addEventListener("click", function () {
    const wasRemoveVisible = removeBtn.style.display === "block";
    removeBtn.style.display = "none";
    if (!wasRemoveVisible) {
        dropArea.style.visibility = "hidden";
    }

    html2canvas(cardElement, { backgroundColor: null, scale: 2 }).then(function (canvas) {
        if (wasRemoveVisible) {
            removeBtn.style.display = "block";
        } else {
            dropArea.style.visibility = "visible";
        }

        const playerName = document.querySelector(".player-name").value.trim() || "player-card";
        const link = document.createElement("a");
        link.download = playerName + ".png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
});

// 4. Save Card: copy the card values into the hidden inputs of the form, then check them
//    (the form goes to card_action.php -> INSERT or UPDATE in the User_Card table)
function fillAndCheckCard() {
    const form = document.forms["saveCardForm"];
    const name = document.getElementById("card-name").value.trim();
    const position = document.getElementById("card-pos").value.trim().toUpperCase();
    const positions = ["GK", "LB", "CB", "RB", "CDM", "CM", "CAM", "LW", "RW", "ST"];
    const fields = ["ovr", "pac", "dri", "sho", "def", "pas", "phy"];

    if (name == "" || name.length > 15) {
        return cardProblem("The name must be 1 to 15 letters");
    }
    if (positions.indexOf(position) == -1) {
        return cardProblem("Position must be one of: " + positions.join(", "));
    }
    for (let i = 0; i < fields.length; i++) {
        const value = document.getElementById("card-" + fields[i]).value;
        if (!/^[0-9]+$/.test(value) || Number(value) < 1 || Number(value) > 99) {
            return cardProblem("Rating and stats must be whole numbers from 1 to 99");
        }
    }

    form["card_name"].value = name;
    form["position"].value = position;
    form["rating"].value = document.getElementById("card-ovr").value;
    form["pac"].value = document.getElementById("card-pac").value;
    form["dri"].value = document.getElementById("card-dri").value;
    form["sho"].value = document.getElementById("card-sho").value;
    form["def"].value = document.getElementById("card-def").value;
    form["pas"].value = document.getElementById("card-pas").value;
    form["phy"].value = document.getElementById("card-phy").value;
    return true;
}

// shows the problem and shakes the card (jQuery animate), then stops the form
function cardProblem(text) {
    alert(text);
    $("#card-to-download").stop(true, true)
        .animate({ left: "-12px" }, 70).animate({ left: "12px" }, 70)
        .animate({ left: "-8px" }, 70).animate({ left: "0px" }, 70);
    return false;
}

// 5. jQuery effects
$(document).ready(function () {
    // the card appears slowly, then the message slides down
    $("#card-to-download").hide().fadeIn(700);
    $(".card-msg").hide().slideDown(500);

    // my saved cards appear one after another
    $(".mini-card").each(function (i) {
        $(this).hide().delay(150 * i).fadeIn(400);
    });

    // a saved card moves up a little when the mouse is on it
    $(".mini-card").on({
        mouseenter: function () {
            $(this).stop().animate({ marginTop: "0px" }, 150);
        },
        mouseleave: function () {
            $(this).stop().animate({ marginTop: "8px" }, 150);
        }
    });
});
