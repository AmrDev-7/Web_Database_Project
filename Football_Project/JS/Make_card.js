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