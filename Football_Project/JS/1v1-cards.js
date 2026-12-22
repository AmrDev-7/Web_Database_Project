const pitchView = document.getElementById("pitch-view");
const stageView = document.getElementById("stage-view");
const resultsView = document.getElementById("results-view");
const selectedCard = document.getElementById("selected-card");
const backBtn = document.getElementById("back-btn");
const againBtn = document.getElementById("again-btn");
const stageMsg = document.getElementById("stage-msg");
const progress = document.getElementById("progress");
const resultList = document.getElementById("result-list");
const resultText = document.getElementById("result-text");
const resultScore = document.getElementById("result-score");

const slots = document.querySelectorAll("#pitch-view .slot");
const choiceCards = document.querySelectorAll(".choice");
const picks = {};       
let currentSlot;         
let currentPlayers;      
let locked;             

function pickedCount() {
  return Object.keys(picks).length;
}
function shuffle(list) {
  return list.slice().sort(function () {
    return Math.random() - 0.5;
  });
}
function makeFace(player) {
  const img = document.createElement("img");
  img.className = "face";
  img.src = player.photo;
  img.alt = player.name;
  img.onerror = function () {
    img.remove();   
  };
  return img;
}
function makeCaption(player, showClub) {
  const caption = document.createElement("div");
  caption.className = "caption";

  const name = document.createElement("div");
  name.className = "name";
  name.textContent = player.name;
  caption.appendChild(name);

  if (showClub) {
    const club = document.createElement("div");
    club.className = "club";
    club.textContent = player.club;
    caption.appendChild(club);
  }
  return caption;
}

function makeFullCard(player) {
  const card = document.createElement("div");
  card.className = "slot full";

  const rating = document.createElement("div");
  rating.className = "rating";
  rating.textContent = player.rating;

  card.appendChild(makeFace(player));
  card.appendChild(rating);
  card.appendChild(makeCaption(player, true));
  return card;
}

function addBadge(card, text, extraClass) {
  const badge = document.createElement("div");
  badge.className = "badge " + extraClass;
  badge.textContent = text;
  card.appendChild(badge);
}

slots.forEach(function (slot) {
  slot.dataset.label = slot.textContent;

  slot.addEventListener("click", function () {
    if (!slot.classList.contains("done")) {
      openStage(slot);
    }
  });
});

// players already taken (by you or the bot) in another position are not shown again
function freePlayers(list) {
  const used = [];
  Object.keys(picks).forEach(function (key) {
    used.push(picks[key].user.id, picks[key].bot.id);
  });
  const free = list.filter(function (player) {
    return used.indexOf(player.id) == -1;
  });
  if (free.length < 3) {
    return list;
  }
  return free;
}

function openStage(slot) {
  currentSlot = slot;
  locked = false;
  currentPlayers = shuffle(freePlayers(playersByPosition[slot.dataset.pos]));

  selectedCard.textContent = slot.dataset.label;
  stageMsg.textContent = "Pick one player. The bot will pick one of the other two.";
  backBtn.textContent = "\u2190 Back to pitch";

  choiceCards.forEach(function (card, i) {
    card.classList.remove("locked", "dim");
    card.innerHTML = "";
    card.appendChild(makeFace(currentPlayers[i]));
    card.appendChild(makeCaption(currentPlayers[i], false));
  });

  pitchView.classList.add("hidden");
  stageView.classList.remove("hidden");
  document.body.classList.add("stage-mode");
  $("#stage-view").hide().fadeIn(500);
}

choiceCards.forEach(function (card, i) {
  card.addEventListener("click", function () {
    pickPlayer(i);
  });
});

function pickPlayer(userIndex) {
  if (locked) {
    return;
  }
  locked = true;

  let botIndex = Math.floor(Math.random() * 3);
  while (botIndex === userIndex) {
    botIndex = Math.floor(Math.random() * 3);
  }

  const userPlayer = currentPlayers[userIndex];
  const botPlayer = currentPlayers[botIndex];
  picks[currentSlot.dataset.pos] = { user: userPlayer, bot: botPlayer };

  choiceCards.forEach(function (card, n) {
    card.classList.add("locked");
    if (n !== userIndex && n !== botIndex) {
      card.classList.add("dim");
    }
  });
  addBadge(choiceCards[userIndex], "You", "");
  addBadge(choiceCards[botIndex], "Bot", "bot");
  stageMsg.textContent = "You picked " + userPlayer.name + ". The bot picked " + botPlayer.name + ".";

   selectedCard.innerHTML = "";
  selectedCard.appendChild(makeFace(userPlayer));
  selectedCard.appendChild(makeCaption(userPlayer, true));
  
  currentSlot.classList.add("done");
  currentSlot.innerHTML = "";
  currentSlot.appendChild(makeFace(userPlayer));
  currentSlot.appendChild(makeCaption(userPlayer, false));

  progress.textContent = "Picked " + pickedCount() + " / 11";
  // back to the pitch by itself after a short look at the picks
  $("#stage-view").delay(1300).fadeOut(400, function () {
    leaveStage();
  });
}

function leaveStage() {
  if (pickedCount() === 11) {
    showResults();
  } else {
    stageView.classList.add("hidden");
    pitchView.classList.remove("hidden");
    document.body.classList.remove("stage-mode");
    $("#pitch-view").hide().fadeIn(500);
  }
}

backBtn.addEventListener("click", function () {
  $("#stage-view").stop(true, true);
  leaveStage();
});

function showResults() {
  stageView.classList.add("hidden");
  document.body.classList.remove("stage-mode");
  resultsView.classList.remove("hidden");
  resultList.innerHTML = "";
  let userWins = 0, botWins = 0;

  slots.forEach(function (slot) {
    const pick = picks[slot.dataset.pos];
    const diff = pick.user.rating - pick.bot.rating;
    const userCard = makeFullCard(pick.user);
    const botCard = makeFullCard(pick.bot);

    if (diff > 0) userWins++;
    if (diff < 0) botWins++;
    if (diff !== 0) {
      userCard.classList.add(diff > 0 ? "winner" : "loser");
      botCard.classList.add(diff < 0 ? "winner" : "loser");
    }

    const label = document.createElement("div");
    label.className = "pos";
    label.textContent = slot.dataset.label;

    const verdict = document.createElement("div");
    verdict.className = "verdict";
    verdict.textContent = diff > 0 ? "You win" : diff < 0 ? "Bot wins" : "Draw";
    label.appendChild(verdict);

    const row = document.createElement("div");
    row.className = "result-row";
    row.append(userCard, label, botCard);
    resultList.appendChild(row);
  });

  resultScore.textContent = "You " + userWins + " - " + botWins + " Bot";
  document.getElementById("scoreInput").value = userWins;
  resultText.textContent = userWins > botWins ? "YOU WON!" : botWins > userWins ? "YOU LOST" : "IT'S A DRAW";
  resultText.className = userWins > botWins ? "won" : botWins > userWins ? "lost" : "";
  window.scrollTo(0, 0);
  $("#results-view").hide().fadeIn(800);
$(".full.winner").animate({ width: "125px" }, 600).animate({ width: "110px" }, 600);
}

againBtn.addEventListener("click", function () {
  Object.keys(picks).forEach(function (key) {
    delete picks[key];
  });
  slots.forEach(function (slot) {
    slot.classList.remove("done");
    slot.textContent = slot.dataset.label;
  });
  progress.textContent = "Picked 0 / 11";
  resultsView.classList.add("hidden");
  pitchView.classList.remove("hidden");
  $("#pitch-view").hide().fadeIn(500);
});