document.addEventListener("DOMContentLoaded", () => {
    const editButton = document.getElementById("editBtn") || document.querySelector(".edit-button");
    if (editButton) {
        editButton.addEventListener("click", () => {
            window.location.href = "/user/editProfile";
        });
    }

    const logoutButton = document.getElementById("logoutBtn");
    if (logoutButton) {
        logoutButton.addEventListener("click", async function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Prevent double click
            if (logoutButton.disabled) return;
            logoutButton.disabled = true;
            logoutButton.style.opacity = '0.5';
            logoutButton.style.cursor = 'wait';
            
            try {
                // Clear localStorage and sessionStorage
                try {
                    localStorage.clear();
                    sessionStorage.clear();
                } catch (e) {
                    console.warn('Could not clear storage:', e);
                }
                
                // Clear service worker cache if available
                if ('caches' in window) {
                    try {
                        const cacheNames = await caches.keys();
                        await Promise.all(cacheNames.map(name => caches.delete(name)));
                    } catch (e) {
                        console.warn('Could not clear caches:', e);
                    }
                }
                
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
                
                const response = await fetch("/logout", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        "Accept": "application/json",
                    },
                    credentials: 'same-origin', // Include cookies
                });
                
                let data;
                try {
                    data = await response.json();
                } catch (e) {
                    // Jika response bukan JSON, anggap berhasil dan redirect
                    data = { success: true, redirect: '/login' };
                }
                
                if (data.success) {
                    // Clear all cookies manually (fallback)
                    document.cookie.split(";").forEach(function(c) { 
                        document.cookie = c.replace(/^ +/, "").replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/"); 
                    });
                    
                    // Force hard reload dengan cache busting
                    const redirectUrl = (data.redirect || "/login") + "?logout=" + Date.now() + "&_nocache=1";
                    
                    // Gunakan replace untuk menghindari back button issues
                    setTimeout(() => {
                        window.location.replace(redirectUrl);
                    }, 100);
                    
                    // Fallback jika replace tidak bekerja
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 500);
                } else {
                    logoutButton.disabled = false;
                    logoutButton.style.opacity = '1';
                    logoutButton.style.cursor = 'pointer';
                    alert("Keluar gagal: " + (data.message || "Terjadi kesalahan"));
                }
            } catch (error) {
                console.error("Logout error:", error);
                // Force redirect even on error dengan cache busting
                const redirectUrl = "/login?logout=" + Date.now() + "&_nocache=1&error=1";
                
                setTimeout(() => {
                    window.location.replace(redirectUrl);
                }, 100);
                
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 500);
            }
        });
    }

    const addNewsBtn = document.getElementById("addNewsBtn");
    if (addNewsBtn) {
        addNewsBtn.addEventListener("click", () => {
            window.location.href = "/user/createNews";
        });
    }
});
