function showGame(number) {
  if (number <= 5) {
    $("#game" + number).fadeIn(600, function () {
      showGame(number + 1);
    });
  }
}

$(document).ready(function () {
  $(".game").hide();
  showGame(1);

  $("#how1").click(function () { $("#rules1").slideToggle(); });
  $("#how2").click(function () { $("#rules2").slideToggle(); });
  $("#how3").click(function () { $("#rules3").slideToggle(); });
  $("#how4").click(function () { $("#rules4").slideToggle(); });
  $("#how5").click(function () { $("#rules5").slideToggle(); });
});