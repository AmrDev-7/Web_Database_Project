///////////////////////////////////////////////////
// For show navbar in all pages 
function returnResponse(response) {
    return response.text();
}
function show_navbar(data) {
    let nav = document.getElementById("navbar");
    nav.innerHTML = data;
}
fetch("/Football_Project/navbar.html")
    .then(returnResponse)
    .then(show_navbar);
///////////////////////////////////////////////////