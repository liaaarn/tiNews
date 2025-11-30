<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akun</title>
    <link rel="stylesheet" href="{{ asset('css/user/account.css') }}" />
    
  </head>
  <body>
    @include('partials.navigation')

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
              <p class="user-id">{{ str_pad($user->userID, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="user-info">
              <h2>Halo, {{ $user->userName ?? 'Pengguna' }}!</h2>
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
                  <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <h4 style="flex: 1; margin: 0;">{{ $newsItem->title }}</h4>
                    @php
                      $status = $newsItem->status ?? 'waiting';
                      $statusColors = [
                        'waiting' => '#ffc107',
                        'approved' => '#28a745',
                        'published' => '#28a745',
                        'rejected' => '#dc3545'
                      ];
                      $statusText = [
                        'waiting' => 'Menunggu Persetujuan',
                        'approved' => 'Disetujui',
                        'published' => 'Dipublikasikan',
                        'rejected' => 'Ditolak'
                      ];
                      $color = $statusColors[$status] ?? '#6c757d';
                      $text = $statusText[$status] ?? ucfirst($status);
                    @endphp
                    <span style="background-color: {{ $color }}; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; white-space: nowrap; margin-left: 10px;">
                      {{ $text }}
                    </span>
                  </div>
                  <p>{{ Str::limit(strip_tags($newsItem->konten), 150, '...') }}</p>
                  @if($status === 'approved' || $status === 'published')
                    <a href="{{ url('/news/' . $newsItem->newsID) }}">baca selengkapnya</a>
                  @else
                    <span style="color: #6c757d; font-style: italic;">Berita akan muncul setelah disetujui admin</span>
                  @endif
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

    <script src="{{ asset('js/user/account.js') }}"></script>
  </body>
</html>
