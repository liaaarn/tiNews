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
</style>

<header>
  <div class="topbar"></div>
  <div class="line"></div>
  <h1>TI Unpad News Hub</h1>
  <nav>
    <ul>
      @php
        // Pastikan cek auth status dengan benar - Auth::check() sudah otomatis mengecek dari session
        $isAuthenticated = Auth::check();
        $currentUser = $isAuthenticated ? Auth::user() : null;
        $currentUrl = request()->url();
        $currentPath = request()->path();
      @endphp
      
      <li>
        <a href="{{ url('/news') }}" 
           class="{{ ($currentPath === 'news' || $currentPath === '/') ? 'active' : '' }}">
          BERITA
        </a>
      </li>
      <li>
        <a href="{{ url('/search') }}" 
           class="{{ str_contains($currentPath, 'search') ? 'active' : '' }}">
          CARI
        </a>
      </li>
      <li>
        <a href="{{ url('/contactUs') }}" 
           class="{{ str_contains($currentPath, 'contactUs') ? 'active' : '' }}">
          HUBUNGI KAMI
        </a>
      </li>
      @if($isAuthenticated && $currentUser)
        <li class="nav-user-menu">
          <span class="nav-user-name">{{ $currentUser->userName }}</span>
          <div class="nav-user-dropdown">
            <a href="{{ route('user.account') }}">Akun</a>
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
        
        // Jika masih tidak ada, coba ambil dari cookie atau generate ulang
        if (!csrfToken) {
          console.warn('CSRF token not found in meta or form, attempting to fetch new one');
          // Coba fetch token baru dari server
          try {
            const tokenResponse = await fetch('/api/csrf-token', { credentials: 'same-origin' });
            if (tokenResponse.ok) {
              const tokenData = await tokenResponse.json();
              csrfToken = tokenData.token || tokenData.csrf_token || '';
            }
          } catch (e) {
            console.warn('Could not fetch CSRF token:', e);
          }
        }
        
        // Jika CSRF token tidak ditemukan, gunakan form submit sebagai fallback
        if (!csrfToken) {
          console.warn('CSRF token not found, using form submit fallback');
          
          // Buat form dan submit
          const form = document.createElement('form');
          form.method = 'POST';
          form.action = '/logout';
          form.style.display = 'none';
          
          // CSRF token akan di-generate oleh Laravel secara otomatis jika ada di session
          // atau kita bisa fetch dulu
          
          // Coba fetch CSRF token terlebih dahulu
          try {
            const response = await fetch(window.location.href, { 
              method: 'GET',
              credentials: 'same-origin'
            });
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const metaToken = doc.querySelector('meta[name="csrf-token"]')?.content;
            if (metaToken) {
              csrfToken = metaToken;
            }
          } catch (e) {
            console.warn('Could not fetch CSRF token:', e);
          }
          
          // Jika masih tidak ada token, gunakan form dengan @csrf Laravel
          if (csrfToken) {
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);
          }
          
          document.body.appendChild(form);
          
          // Submit form dan redirect
          setTimeout(() => {
            window.location.href = '/login?logout=' + Date.now();
          }, 100);
          form.submit();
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
          // Dan tambahkan timeout untuk memastikan redirect terjadi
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
  
  // Improved hover behavior with delay
  if (userMenu && userDropdown) {
    // Show dropdown on hover
    userMenu.addEventListener('mouseenter', function() {
      clearTimeout(hideTimeout);
      userDropdown.style.display = 'block';
    });
    
    // Hide dropdown with delay when mouse leaves
    userMenu.addEventListener('mouseleave', function() {
      hideTimeout = setTimeout(function() {
        // Check if mouse is still not over menu or dropdown
        if (!userMenu.matches(':hover') && !userDropdown.matches(':hover')) {
          userDropdown.style.display = 'none';
        }
      }, 200); // 200ms delay
    });
    
    // Keep dropdown visible when hovering over it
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
});
</script>
