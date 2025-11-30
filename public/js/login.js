document.querySelector("#loginBtn").addEventListener("click", function (e) {
    e.preventDefault();

    const username = document.querySelector("#username").value;
    const password = document.querySelector("#password").value;
    const remember = document.querySelector('input[name="remember"]').checked;
    
    // Get redirect URL from URL params or default to /news
    const urlParams = new URLSearchParams(window.location.search);
    const redirect = urlParams.get('redirect') || '/news';

    fetch("/login?redirect=" + encodeURIComponent(redirect), {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },
        body: JSON.stringify({ username, password, remember }),
    })
        .then((res) => res.json())
        .then((data) => {
            if (data.success) {
                // Pastikan redirect URL valid
                const redirectUrl = data.redirect || '/news';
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
                errorMsg.textContent = "Terjadi kesalahan saat login";
            } else {
                alert("Terjadi kesalahan saat login");
            }
        });
});
