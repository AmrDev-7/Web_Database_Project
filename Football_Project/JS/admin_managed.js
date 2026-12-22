function validateManaged() {
    var form = document.forms["managedForm"];
    var digits = /^[0-9]+$/;

    if (form["start"].value == "") {
        alert("Please choose a start date");
        return false;
    }
    if (!digits.test(form["matches"].value) || !digits.test(form["wins"].value)) {
        alert("Matches and wins must be numbers");
        return false;
    }
    if (Number(form["wins"].value) > Number(form["matches"].value)) {
        alert("Wins cannot be more than matches");
        return false;
    }
    return true;
}