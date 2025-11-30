<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Akun</title>
    <link rel="stylesheet" href="{{ asset('css/admin/account.css') }}" />
    
  </head>
  <body>
    @include('partials.admin_navigation')

    <div class="container">
      <main class="main-content">
        <section class="search-section">
          <div class="user-card">
            <div class="user-photo-section">
              <div class="user-photo">
                @if($user->photoProfile && file_exists(public_path('images/' . $user->photoProfile)))
                  <img src="{{ asset('images/' . $user->photoProfile) }}" alt="Foto Profil" onerror="this.onerror=null; this.src='{{ asset('images/kuceng.png') }}';" />
                @else
                  <img src="{{ asset('images/kuceng.png') }}" alt="Foto Profil" onerror="this.style.display='none';" />
                @endif
              </div>
              <p class="user-id">A{{ str_pad($user->userID, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="user-info">
              <h2>Halo, Admin {{ $user->userName ?? 'Admin' }}!</h2>
              <p>{{ $user->userName ?? '' }}</p>
              @if($user->birthDate)
                <p>{{ \Carbon\Carbon::parse($user->birthDate)->format('d F Y') }}</p>
              @else
                <p></p>
              @endif
              <p>{{ $user->email ?? '' }}</p>
              <p>{{ $user->address ?? '' }}</p>
            </div>
            <div class="button-group">
              <button class="edit-button" id="editBtn">Ubah</button>
              <button class="logout-button" id="logoutBtn">Keluar</button>
            </div>
          </div>
          <button class="add-news-button" id="addNewsBtn">Tambahkan berita</button>

          <h3 class="section-title">Berita yang diunggah:</h3>

          <div class="search-results">
            @if(isset($userNews) && $userNews->count() > 0)
              @foreach($userNews as $newsItem)
            <div class="card">
                  <h4>{{ $newsItem->title }}</h4>
                  <p>{{ Str::limit(strip_tags($newsItem->konten), 150, '...') }}</p>
                  <a href="{{ url('/admin/news/' . $newsItem->newsID) }}">baca selengkapnya</a>
            </div>
              @endforeach
            @else
            <div class="card">
                <p>Belum ada berita yang diunggah.</p>
            </div>
            @endif
          </div>
        </section>
      </main>
    </div>

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script src="{{ asset('js/admin/account.js') }}"></script>
    <script src="{{ asset('js/admin/news.js') }}"></script>
    
    <script>
      // Prevent cache issues - force fresh page load
      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          window.location.reload(true);
        }
      });
      
      if (window.performance && window.performance.navigation.type === 2) {
        window.location.reload(true);
      }
    </script>
  </body>
</html>
