document
    .getElementById("loginButton")
    .addEventListener("click", function (event) {
        event.stopPropagation();
        document.getElementById("loginPopup").classList.toggle("show");
    });

document.addEventListener("click", function (event) {
    const popup = document.getElementById("loginPopup");
    if (!popup.contains(event.target) && event.target.id !== "loginButton") {
        popup.classList.remove("show");
    }
});
