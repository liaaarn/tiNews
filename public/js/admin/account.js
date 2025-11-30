document.addEventListener("DOMContentLoaded", () => {
    const editButton = document.querySelector(".edit-button");
    if (editButton) {
        editButton.addEventListener("click", () => {
            window.location.href = "/admin/editProfile";
        });
    }

    const logoutButton = document.getElementById("logoutBtn");
    if (logoutButton) {
        logoutButton.addEventListener("click", () => {
            window.location.href = "/";
        });
    }

    const addNewsBtn = document.getElementById("addNewsBtn");
    if (addNewsBtn) {
        addNewsBtn.addEventListener("click", () => {
            window.location.href = "/admin/createNews";
        });
    }
});
