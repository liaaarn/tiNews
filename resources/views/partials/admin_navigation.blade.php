<style>
.topbar {
  background-color: #ccc;
  height: 20px;
}

nav ul {
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
  width: 100%;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 40px;
}

.nav-user-menu {
  position: absolute;
  right: 20px;
}

.nav-user-name {
  color: #fff;
  font-size: 11px;
  font-weight: bold;
  letter-spacing: 0.5px;
  padding: 6px 12px;
  cursor: pointer;
  display: flex;
  align-items: center;
  transition: color 0.3s;
  position: relative;
  text-decoration: none;
}

.nav-user-name:hover,
.nav-user-name.active {
  color: #00c4cc;
}

.nav-user-dropdown {
  position: absolute;
  top: calc(100% + 5px);
  right: 0;
  background: white;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  display: none;
  min-width: 120px;
  z-index: 1000;
  padding-top: 5px;
}

/* Buat area transisi yang bisa di-hover */
.nav-user-dropdown::before {
  content: '';
  position: absolute;
  top: -5px;
  left: -10px;
  right: -10px;
  height: 10px;
  background: transparent;
}

.nav-user-menu:hover .nav-user-dropdown {
  display: block;
}

.nav-user-menu:hover .nav-user-dropdown,
.nav-user-dropdown:hover {
  display: block;
}

.nav-user-dropdown a {
  display: block;
  padding: 8px 12px;
  color: #333;
  text-decoration: none;
  font-size: 12px;
  transition: background 0.2s;
}

.nav-user-dropdown a:hover {
  background: #f0f0f0;
}

.nav-user-dropdown a:first-child {
  border-bottom: 1px solid #eee;
}

/* Management dropdown styles */
.manage-wrapper {
  position: relative;
}

nav ul li a.manage-button,
.manage-button,
a.manage-button {
  cursor: pointer;
  color: white;
  text-decoration: none;
  font-size: 11px !important;
  font-weight: bold;
  letter-spacing: 0.5px;
}

.manage-popup {
  display: none;
  position: absolute;
  top: 35px;
  left: 50%;
  transform: translateX(-50%);
  background: #000;
  width: 180px;
  padding: 10px 0;
  border-radius: 5px;
  z-index: 999;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

.manage-popup a {
  display: block;
  color: white;
  padding: 10px 15px;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.2s;
}

.manage-popup a:hover {
  background: #111;
}

.manage-popup.show {
  display: block;
  animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateX(-50%) translateY(-5px);
  }
  to {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }
}

nav {
  background-color: #000;
  width: 100%;
  padding: 6px 0;
}

nav li {
  display: inline-block;
}

nav a {
  text-decoration: none;
  font-weight: bold;
  color: #fff;
  font-size: 11px;
  letter-spacing: 0.5px;
  transition: 0.3s;
}

nav a:hover,
nav a.active {
  color: #00c4cc;
}

/* Pastikan semua nav links memiliki font-size yang sama - sama seperti navigation user biasa */
nav ul li a,
header nav ul li a,
nav ul li a.manage-button,
nav ul li a.active,
nav ul li a:hover,
nav a.manage-button,
.manage-button,
header nav a.manage-button {
  font-size: 11px !important;
}

header {
  text-align: center;
  padding-bottom: 10px;
}

header h1 {
  font-family: "Times New Roman", serif;
  font-size: 38px;
  margin: 30px 0 20px;
}

.line {
  border-top: 1px solid #000;
  margin: 8px 0;
}
</style>

<header>
  <div class="topbar"></div>
  <div class="line"></div>
  <h1>TI Unpad News Hub</h1>
  <nav>
    <ul>
      @php
        $isAuthenticated = Auth::check();
        $currentUser = $isAuthenticated ? Auth::user() : null;
        $currentUrl = request()->url();
        $currentPath = request()->path();
      @endphp
      
      <li>
        <a href="{{ url('/admin/news') }}" 
           class="{{ (str_contains($currentPath, 'admin/news') && !str_contains($currentPath, 'admin/management')) ? 'active' : '' }}">
          BERITA
        </a>
      </li>
      <li>
        <a href="{{ url('/admin/search') }}" 
           class="{{ str_contains($currentPath, 'admin/search') ? 'active' : '' }}">
          CARI
        </a>
      </li>
      <li class="manage-wrapper">
        <a class="manage-button {{ str_contains($currentPath, 'admin/management') ? 'active' : '' }}" 
           id="manageButton">
          MANAJEMEN
        </a>
        <div class="manage-popup" id="managePopup">
          <a href="{{ url('admin/management/user') }}">Pengguna</a>
          <a href="{{ url('admin/management/news') }}">Berita</a>
          <a href="{{ url('admin/management/comments') }}">Komentar</a>
        </div>
      </li>
      @if($isAuthenticated && $currentUser)
        <li class="nav-user-menu">
          <span class="nav-user-name">{{ $currentUser->userName }}</span>
          <div class="nav-user-dropdown">
            <a href="{{ route('admin.account') }}">Akun</a>
            <a href="#" id="logoutLink">Keluar</a>
          </div>
        </li>
      @else
        <li class="nav-user-menu">
          <a href="{{ route('login', ['redirect' => urlencode($currentUrl)]) }}" 
             class="nav-user-name {{ $currentPath === 'login' ? 'active' : '' }}">
            MASUK
          </a>
        </li>
      @endif
    </ul>
  </nav>
</header>

<script>
// Prevent cache issues - force fresh auth check
(function() {
  // Clear any cached auth data
  if (window.location.search.includes('logout=') || window.location.search.includes('_nocache=')) {
    try {
      localStorage.clear();
      sessionStorage.clear();
    } catch(e) {
      console.warn('Could not clear storage:', e);
    }
  }
  
  // Force reload jika halaman dimuat dari cache (back button)
  window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
      // Halaman dimuat dari cache, reload untuk memastikan auth status fresh
      window.location.reload(true);
    }
  });
})();

document.addEventListener('DOMContentLoaded', function() {
  const logoutLink = document.getElementById('logoutLink');
  const userMenu = document.querySelector('.nav-user-menu');
  const userDropdown = document.querySelector('.nav-user-dropdown');
  let hideTimeout;
  
  // Handle logout
  if (logoutLink) {
    logoutLink.addEventListener('click', async function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      // Prevent double click
      if (logoutLink.disabled) return;
      logoutLink.disabled = true;
      logoutLink.style.opacity = '0.5';
      logoutLink.style.cursor = 'wait';
      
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
        
        // Cari CSRF token dari berbagai sumber
        let csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
        
        // Jika tidak ada di meta tag, cari di form
        if (!csrfToken) {
          const csrfInput = document.querySelector('input[name="_token"]');
          if (csrfInput) {
            csrfToken = csrfInput.value;
          }
        }
        
        // Jika CSRF token tidak ditemukan, gunakan form submit sebagai fallback
        if (!csrfToken) {
          console.warn('CSRF token not found, using direct redirect fallback');
          
          // Langsung redirect ke login dengan parameter logout
          window.location.href = '/login?logout=' + Date.now() + '&_nocache=1';
          return; // Exit early
        }
        
        let data = { success: false, redirect: '/login' };
        
        try {
          const response = await fetch("/logout", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": csrfToken,
              "Accept": "application/json",
            },
            credentials: 'same-origin',
            body: JSON.stringify({})
          });
          
          if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
          }
          
          try {
            data = await response.json();
          } catch (e) {
            // Jika response bukan JSON, anggap berhasil
            console.warn('Logout response is not JSON, assuming success:', e);
            data = { success: true, redirect: '/login' };
          }
        } catch (error) {
          console.error("Logout fetch error:", error);
          // Jika fetch gagal, langsung redirect ke login (cleanup sudah dilakukan di server)
          data = { success: true, redirect: '/login' };
        }
        
        if (data && data.success) {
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
          logoutLink.disabled = false;
          logoutLink.style.opacity = '1';
          logoutLink.style.cursor = 'pointer';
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
  
  // Improved hover behavior with delay for user menu
  if (userMenu && userDropdown) {
    userMenu.addEventListener('mouseenter', function() {
      clearTimeout(hideTimeout);
      userDropdown.style.display = 'block';
    });
    
    userMenu.addEventListener('mouseleave', function() {
      hideTimeout = setTimeout(function() {
        if (!userMenu.matches(':hover') && !userDropdown.matches(':hover')) {
          userDropdown.style.display = 'none';
        }
      }, 200);
    });
    
    userDropdown.addEventListener('mouseenter', function() {
      clearTimeout(hideTimeout);
      userDropdown.style.display = 'block';
    });
    
    userDropdown.addEventListener('mouseleave', function() {
      hideTimeout = setTimeout(function() {
        userDropdown.style.display = 'none';
      }, 200);
    });
  }
  
  // Management popup script
  const manageButton = document.getElementById('manageButton');
  const managePopup = document.getElementById('managePopup');
  const manageWrapper = document.querySelector('.manage-wrapper');
  let manageHideTimeout;
  
  if (manageButton && managePopup && manageWrapper) {
    // Show on hover
    manageWrapper.addEventListener('mouseenter', function() {
      clearTimeout(manageHideTimeout);
      managePopup.style.display = 'block';
      managePopup.classList.add('show');
    });
    
    // Hide with delay when mouse leaves
    manageWrapper.addEventListener('mouseleave', function() {
      manageHideTimeout = setTimeout(function() {
        if (!manageWrapper.matches(':hover') && !managePopup.matches(':hover')) {
          managePopup.style.display = 'none';
          managePopup.classList.remove('show');
        }
      }, 200);
    });
    
    // Keep popup visible when hovering over it
    managePopup.addEventListener('mouseenter', function() {
      clearTimeout(manageHideTimeout);
      managePopup.style.display = 'block';
      managePopup.classList.add('show');
    });
    
    managePopup.addEventListener('mouseleave', function() {
      manageHideTimeout = setTimeout(function() {
        managePopup.style.display = 'none';
        managePopup.classList.remove('show');
      }, 200);
    });
    
    // Also support click toggle
    manageButton.addEventListener('click', function(event) {
      event.preventDefault();
      if (managePopup.style.display === 'block') {
        managePopup.style.display = 'none';
        managePopup.classList.remove('show');
      } else {
        managePopup.style.display = 'block';
        managePopup.classList.add('show');
      }
    });

    // Close popup when clicking outside
    document.addEventListener('click', function(event) {
      if (manageWrapper && !manageWrapper.contains(event.target)) {
        managePopup.style.display = 'none';
        managePopup.classList.remove('show');
      }
    });
  }
});
</script>

