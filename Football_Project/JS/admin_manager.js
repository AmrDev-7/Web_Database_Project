function validateManager() {
    var form = document.forms["managerForm"];
    var digits = /^[0-9]+$/;

    if (!digits.test(form["id"].value) || !digits.test(form["matches"].value) || !digits.test(form["wins"].value)) {
        alert("ID, matches and wins must be numbers");
        return false;
    }
    if (form["first"].value == "" || form["last"].value == "" || form["nationality"].value == "" || form["birth"].value == "") {
        alert("Please fill all fields");
        return false;
    }
    if (Number(form["wins"].value) > Number(form["matches"].value)) {
        alert("Wins cannot be more than matches");
        return false;
    }
    return true;
}