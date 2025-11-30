document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("newsForm");

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const judul = document.getElementById("judul").value;
        const isi = document.getElementById("isi").value;
        const foto = document.getElementById("foto").files[0];

        if (!judul || !isi) {
            alert("Mohon isi semua kolom berita!");
            return;
        }

        alert("Berita berhasil ditambahkan!");
        window.location.href = "/admin/account";
    });
});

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
