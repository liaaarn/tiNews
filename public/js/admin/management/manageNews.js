document.getElementById("manageButton")?.addEventListener("click", function () {
    document.getElementById("managePopup").classList.toggle("show");
});

document.addEventListener("click", function (e) {
    const popup = document.getElementById("managePopup");
    const button = document.getElementById("manageButton");

    if (!popup.contains(e.target) && e.target !== button) {
        popup.classList.remove("show");
    }
});
