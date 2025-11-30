document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("newsForm");
    const submitBtn = document.getElementById("submitBtn");
    const fotoInput = document.getElementById("foto");
    const imagePreview = document.getElementById("imagePreview");
    const previewImg = document.getElementById("previewImg");
    const removeImageBtn = document.getElementById("removeImageBtn");

    // Preview image saat file dipilih
    if (fotoInput) {
        fotoInput.addEventListener("change", function (e) {
            const file = e.target.files[0];
            if (file) {
                // Cek apakah file adalah gambar
                if (!file.type.startsWith("image/")) {
                    alert("Silakan pilih file gambar!");
                    fotoInput.value = "";
                    return;
                }

                // Buat FileReader untuk preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                    imagePreview.style.display = "block";
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.style.display = "none";
            }
        });
    }

    // Hapus foto dan reset preview
    if (removeImageBtn) {
        removeImageBtn.addEventListener("click", function () {
            fotoInput.value = "";
            previewImg.src = "";
            imagePreview.style.display = "none";
        });
    }

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const judul = document.getElementById("judul").value;
        const isi = document.getElementById("isi").value;
        const foto = document.getElementById("foto").files[0];

        if (!judul || !isi) {
            alert("Mohon isi semua kolom berita!");
            return;
        }

        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.textContent = "Mengirim...";

        try {
            const formData = new FormData();
            formData.append("title", judul);
            formData.append("konten", isi);

            // Hanya append image jika file benar-benar dipilih
            if (foto) {
                console.log(
                    "Uploading image:",
                    foto.name,
                    "Size:",
                    foto.size,
                    "Type:",
                    foto.type
                );
                formData.append("image", foto);
            } else {
                console.log("No image file selected");
            }

            // Debug: log FormData contents
            console.log(
                "FormData prepared. Title:",
                judul.substring(0, 30) + "..."
            );

            // Tambahkan CSRF token
            const csrfToken =
                document.querySelector('meta[name="csrf-token"]')?.content ||
                "";

            const response = await fetch("/user/createNews", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: formData,
            });

            console.log("Response status:", response.status);
            const data = await response.json();
            console.log("Response data:", data);

            if (data.success) {
                alert(
                    "Berita berhasil ditambahkan! Menunggu persetujuan admin."
                );
                window.location.href = "/user/account";
            } else {
                let errorMsg = "Gagal menambahkan berita: ";
                if (data.errors) {
                    // Tampilkan error validation jika ada
                    const errorMessages = Object.values(data.errors)
                        .flat()
                        .join(", ");
                    errorMsg += errorMessages;
                } else {
                    errorMsg += data.message || "Terjadi kesalahan";
                }
                alert(errorMsg);
                submitBtn.disabled = false;
                submitBtn.textContent = "Kirim";
            }
        } catch (error) {
            console.error("Error:", error);
            alert(
                "Terjadi kesalahan saat menambahkan berita. Silakan coba lagi."
            );
            submitBtn.disabled = false;
            submitBtn.textContent = "Submit";
        }
    });
});
