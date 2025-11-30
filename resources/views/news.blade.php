<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>TI Unpad News Hub - News</title>
    
    @php
      $isAdmin = Auth::check() && Auth::user()->role === 'admin';
    @endphp
    
    <link rel="stylesheet" href="{{ asset($isAdmin ? 'css/admin/news.css' : 'css/news.css') }}" />
  </head>
   <body>
    @if($isAdmin)
      @include('partials.admin_navigation')
    @else
      @include('partials.navigation')
    @endif
    
    @php
      $newsBaseUrl = $isAdmin ? '/admin/news/' : '/news/';
    @endphp

    @if(isset($newsChunks) && $newsChunks->count() > 0)
      @foreach($newsChunks as $chunkIndex => $chunk)
      @php
        $newsInChunk = $chunk->values();
      @endphp

      <!-- SECTION 1: 1 besar + 3 kecil -->
      @if($newsInChunk->count() >= 1)
      <main>
        <section class="main-article">
          <a href="{{ url($newsBaseUrl . $newsInChunk[0]->newsID) }}" class="news-link">
            <div class="image-wrapper">
              <img src="{{ asset('images/' . $newsInChunk[0]->image) }}" alt="Gambar Berita" />
              <div class="overlay">
                <h2>{{ $newsInChunk[0]->title }}</h2>
              </div>
            </div>
            <div class="article-content">
              <span class="profile">
                @php
                  // Deteksi apakah berita dari admin atau user berdasarkan role
                  $user = $newsInChunk[0]->user;
                  echo $user ? $user->userName : 'Tidak Diketahui';
                @endphp
              </span>
              <p>{{ Str::limit(strip_tags($newsInChunk[0]->konten), 200, '...') }}</p>
            </div>
          </a>
        </section>

        @if($newsInChunk->count() >= 4)
        <aside class="sidebar">
          @for($i = 1; $i <= 3; $i++)
            @if(isset($newsInChunk[$i]))
            <div class="sidebar-item">
              <a href="{{ url($newsBaseUrl . $newsInChunk[$i]->newsID) }}" class="sidebar-link">
                <img src="{{ asset('images/' . $newsInChunk[$i]->image) }}" alt="Gambar Sidebar" />
                <div>
                  <h4>{{ Str::limit($newsInChunk[$i]->title, 60) }}</h4>
                  <p>{{ \Carbon\Carbon::parse($newsInChunk[$i]->postDate)->format('d F Y') }}</p>
                  <span class="profile">
                    @php
                      // Deteksi apakah berita dari admin atau user berdasarkan role
                      $user = $newsInChunk[$i]->user;
                      echo $user ? $user->userName : 'Tidak Diketahui';
                    @endphp
                  </span>
                </div>
              </a>
            </div>
            @endif
          @endfor
        </aside>
        @endif
      </main>
      @endif

      <!-- GARIS ANTARA SECTION 1 DAN SECTION 2 DALAM CHUNK YANG SAMA -->
      @if($newsInChunk->count() >= 5)
      <div class="line"></div>
      @endif

      <!-- SECTION 2: 1 besar + 4 kecil -->
      @if($newsInChunk->count() >= 5)
      <main2>
        

        <aside class="sidebar2">
          @for($i = 5; $i <= 8; $i++)
            @if(isset($newsInChunk[$i]))
            <div class="sidebar-item2">
              <a href="{{ url($newsBaseUrl . $newsInChunk[$i]->newsID) }}" class="sidebar-link">
                <img src="{{ asset('images/' . $newsInChunk[$i]->image) }}" alt="Gambar Sidebar" />
                <div>
                  <h4>{{ Str::limit($newsInChunk[$i]->title, 50) }}</h4>
                  <p>{{ \Carbon\Carbon::parse($newsInChunk[$i]->postDate)->format('d F Y') }}</p>
                  <span class="profile2">
                    @php
                      // Deteksi apakah berita dari admin atau user berdasarkan role
                      $user = $newsInChunk[$i]->user;
                      echo $user ? $user->userName : 'Tidak Diketahui';
                    @endphp
                  </span>
                </div>
              </a>
            </div>
            @endif
          @endfor
        </aside>

        <section class="main2">
          <a href="{{ url($newsBaseUrl . $newsInChunk[4]->newsID) }}" class="news-link">
            <div class="main-article2">
              <div class="image-wrapper2">
                <img src="{{ asset('images/' . $newsInChunk[4]->image) }}" alt="News image" />
                <div class="overlay">
                  <h2>{{ Str::limit($newsInChunk[4]->title, 80) }}</h2>
                </div>
              </div>
              <div class="article-content2">
                <span class="profile">
                  @php
                    // Deteksi apakah berita dari admin atau user berdasarkan role
                    $user = $newsInChunk[4]->user;
                    echo $user ? $user->userName : 'Tidak Diketahui';
                  @endphp
                </span>
                <p>{{ Str::limit(strip_tags($newsInChunk[4]->konten), 200, '...') }}</p>
              </div>
            </div>
          </a>
        </section>
        
      </main2>
      @endif

      <!-- GARIS ANTARA CHUNK -->
      @if(!$loop->last)
      <div class="line"></div>
      @endif

      @endforeach
    @else
      <main style="padding: 40px; text-align: center;">
        <p>Tidak ada berita tersedia.</p>
      </main>
    @endif

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script src="{{ asset('js/news.js') }}"></script>

    <script>
      // Force reload jika halaman dimuat dari cache (back button)
      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          // Halaman dimuat dari cache, reload dengan no-cache
          window.location.reload();
        }
      });
      
      // Pastikan selalu fetch fresh data dari server
      if (window.performance && window.performance.navigation.type === 2) {
        // Navigation type 2 = back/forward button
        window.location.reload(true);
      }
      
      @if(!$isAdmin)
      // Login popup script (hanya untuk user biasa)
      const loginButton = document.getElementById('loginButton');
      if (loginButton) {
        loginButton.addEventListener('click', function() {
          const popup = document.getElementById('loginPopup');
          if (popup) {
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
          }
        });
      }

      // Close popup when clicking outside
      document.addEventListener('click', function(event) {
        const loginWrapper = document.querySelector('.login-wrapper');
        const loginButton = document.getElementById('loginButton');
        const loginPopup = document.getElementById('loginPopup');
        
        if (loginWrapper && loginButton && loginPopup && !loginWrapper.contains(event.target)) {
          loginPopup.style.display = 'none';
        }
      });
      @else
      // Management popup script (hanya untuk admin)
      const manageButton = document.getElementById('manageButton');
      if (manageButton) {
        manageButton.addEventListener('click', function(event) {
          event.preventDefault();
          const popup = document.getElementById('managePopup');
          if (popup) {
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
          }
        });
      }

      // Close popup when clicking outside
      document.addEventListener('click', function(event) {
        const manageWrapper = document.querySelector('.manage-wrapper');
        const managePopup = document.getElementById('managePopup');
        
        if (manageWrapper && managePopup && !manageWrapper.contains(event.target)) {
          managePopup.style.display = 'none';
        }
      });
      @endif
    </script>
  </body>
</html>