document.addEventListener("DOMContentLoaded", function() {
    const loginBtn = document.querySelector("#adminLoginBtn");
    const form = document.getElementById("adminLoginForm");

    if (loginBtn) {
        loginBtn.addEventListener("click", function (e) {
            e.preventDefault();

            const username = document.querySelector("#username").value;
            const password = document.querySelector("#password").value;
            const remember = document.querySelector('input[name="remember"]').checked;
            
            // Get redirect URL from URL params or default to /admin/news
            const urlParams = new URLSearchParams(window.location.search);
            const redirect = urlParams.get('redirect') || '/admin/news';

            fetch("/admin/login?redirect=" + encodeURIComponent(redirect), {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                        .content,
                    "Accept": "application/json",
                },
                body: JSON.stringify({ username, password, remember }),
            })
                .then(async (res) => {
                    // Cek jika response bukan JSON
                    const contentType = res.headers.get("content-type");
                    if (!contentType || !contentType.includes("application/json")) {
                        const text = await res.text();
                        throw new Error(`Server returned ${res.status}: ${text.substring(0, 100)}`);
                    }
                    return res.json();
                })
                .then((data) => {
                    if (data.success) {
                        // Pastikan redirect URL valid
                        const redirectUrl = data.redirect || '/admin/news';
                        window.location.href = redirectUrl;
                    } else {
                        const errorMsg = document.getElementById("errorMessage");
                        if (errorMsg) {
                            errorMsg.textContent = data.message || "Login gagal";
                        } else {
                            alert(data.message || "Login gagal");
                        }
                    }
                })
                .catch((err) => {
                    console.error("Error:", err);
                    const errorMsg = document.getElementById("errorMessage");
                    if (errorMsg) {
                        errorMsg.textContent = err.message || "Terjadi kesalahan saat login. Pastikan username dan password benar.";
                    } else {
                        alert(err.message || "Terjadi kesalahan saat login. Pastikan username dan password benar.");
                    }
                });
        });
    }

    // Handle form submit dengan Enter key
    if (form) {
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            loginBtn.click();
        });
    }
});

