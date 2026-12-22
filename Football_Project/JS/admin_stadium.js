function validateStadium() {
    let form = document.forms["stadiumForm"];
    let id = form["id"].value;
    let name = form["name"].value.trim();
    let city = form["city"].value.trim();
    let capacity = form["capacity"].value;

    if (id == "" || id <= 0) {
        alert("ID must be a number more than 0");
        return false;
    }
    if (name == "" || city == "") {
        alert("Please write the stadium name and city");
        return false;
    }
    if (capacity == "" || capacity <= 0) {
        alert("Capacity must be more than 0");
        return false;
    }
    return true;
}

$(document).ready(function () {
    // the result message appears slowly
    $("#tab-stadium .admin-msg").hide().fadeIn(700);

    $("#tab-stadium .admin-table td").parent().on({
        mouseenter: function () {
            $(this).css("background-color", "#e8f1fb");
        },
        mouseleave: function () {
            $(this).css("background-color", "");
        }
    });
});
