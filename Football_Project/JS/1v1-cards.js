const pitchView = document.getElementById("pitch-view");
const stageView = document.getElementById("stage-view");
const selectedCard = document.getElementById("selected-card");
const backBtn = document.getElementById("back-btn");
const slots = document.querySelectorAll("#pitch-view .slot");

slots.forEach(function (slot) {
  slot.addEventListener("click", function () {
    selectedCard.textContent = slot.textContent.trim();
    pitchView.classList.add("hidden");
    stageView.classList.remove("hidden");
    document.body.classList.add("stage-mode");
  });
});

backBtn.addEventListener("click", function () {
  stageView.classList.add("hidden");
  pitchView.classList.remove("hidden");
  document.body.classList.remove("stage-mode");
});