document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("editProfileForm");
    const submitBtn = document.getElementById("submitBtn");
    const errorMessage = document.getElementById("errorMessage");
    const successMessage = document.getElementById("successMessage");
    const photoInput = document.getElementById("photoProfile");
    
    // Handle photo upload click
    const editPhotoLabel = document.querySelector(".edit-photo");
    if (editPhotoLabel && photoInput) {
        editPhotoLabel.addEventListener("click", function(e) {
            e.preventDefault();
            photoInput.click();
        });
    }
    
    // Preview photo
    if (photoInput) {
        photoInput.addEventListener("change", function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatar = document.querySelector(".avatar");
                    if (avatar) {
                        avatar.innerHTML = '<img src="' + e.target.result + '" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" />';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Handle form submit
    if (form) {
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            // Pastikan file photo terambil jika ada
            if (photoInput && photoInput.files.length > 0) {
                formData.append('photoProfile', photoInput.files[0]);
            }
            
            // Hapus password dari formData jika kosong
            if (!formData.get('password') || formData.get('password').trim() === '') {
                formData.delete('password');
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = "Memperbarui...";
            errorMessage.style.display = "none";
            successMessage.style.display = "none";
            
            fetch("/admin/updateProfile", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData,
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    successMessage.textContent = data.message || "Profile berhasil diupdate!";
                    successMessage.style.display = "block";
                    // Redirect setelah 1 detik
                    setTimeout(() => {
                        window.location.href = data.redirect || "/admin/account";
                    }, 1000);
                } else {
                    errorMessage.textContent = data.message || "Gagal update profile";
                    errorMessage.style.display = "block";
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Simpan";
                }
            })
            .catch(err => {
                console.error("Error:", err);
                errorMessage.textContent = "Terjadi kesalahan saat update profile";
                errorMessage.style.display = "block";
                submitBtn.disabled = false;
                submitBtn.textContent = "Submit";
            });
        });
    }
});
