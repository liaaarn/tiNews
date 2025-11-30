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
        window.location.href = "/user/account";
    });
});
