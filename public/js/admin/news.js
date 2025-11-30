document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("manageButton");
    const popup = document.getElementById("managePopup");

    btn.addEventListener("click", function (event) {
        popup.classList.toggle("show");
        event.stopPropagation();
    });

    document.addEventListener("click", function (e) {
        if (!popup.contains(e.target) && !btn.contains(e.target)) {
            popup.classList.remove("show");
        }
    });
});
