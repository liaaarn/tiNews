<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Admin - Search</title>
    <link rel="stylesheet" href="{{ asset('css/admin/search.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  </head>
  <body>
    @include('partials.admin_navigation')

    <section class="search-section">
      <form action="{{ url('/admin/search') }}" method="GET" id="searchForm">
        <input 
          type="text" 
          name="keyword" 
          id="searchInput"
          placeholder="Masukkan kata kunci dan tekan Enter" 
          value="{{ $keyword ?? '' }}"
          autocomplete="off"
        />
      </form>
      
      <h3>Berita Relevan:</h3>

      <div class="search-results">
        @if(isset($results) && $results->count() > 0)
          @foreach($results as $news)
            <div class="card">
              <h4>{!! \App\Http\Controllers\SearchController::highlightKeyword($news->title, $keyword) !!}</h4>
              
              <p>
                @if(isset($news->matched_sentences) && count($news->matched_sentences) > 0)
                  @foreach($news->matched_sentences as $index => $sentence)
                    @if($index > 0) <br><br> @endif
                    {!! \App\Http\Controllers\SearchController::highlightKeyword($sentence, $keyword) !!}
                  @endforeach
                @else
                  {!! \App\Http\Controllers\SearchController::highlightKeyword(Str::limit($news->konten, 200), $keyword) !!}
                @endif
              </p>
              
              <a href="{{ url('/admin/news/' . $news->newsID) }}">baca selengkapnya</a>
            </div>
          @endforeach
        @elseif(isset($keyword) && !empty($keyword))
          <div class="no-results">
            <p>Tidak ada hasil ditemukan untuk "<b>{{ $keyword }}</b>"</p>
            <p>Coba kata kunci yang berbeda</p>
          </div>
        @else
        @endif
      </div>
    </section>

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script>
      // Prevent cache issues - force fresh page load
      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          // Halaman dimuat dari cache, reload dengan no-cache
          window.location.reload(true);
        }
      });
      
      // Pastikan selalu fetch fresh data dari server
      if (window.performance && window.performance.navigation.type === 2) {
        // Navigation type 2 = back/forward button
        window.location.reload(true);
      }
      
      // Auto submit form saat typing (debounced)
      let searchTimeout;
      const searchInput = document.getElementById('searchInput');
      const searchForm = document.getElementById('searchForm');

      searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          searchForm.submit();
        }
      });

      // Focus dan set kursor ke akhir ketika page loads
      window.addEventListener('load', function() {
        if (searchInput.value) {
          searchInput.focus();
          searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
        } else {
          searchInput.focus();
        }
      });


      // Management popup script
      document.getElementById('manageButton').addEventListener('click', function(event) {
        event.preventDefault();
        const popup = document.getElementById('managePopup');
        popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
      });

      // Close popup when clicking outside
      document.addEventListener('click', function(event) {
        const manageWrapper = document.querySelector('.manage-wrapper');
        const managePopup = document.getElementById('managePopup');
        
        if (!manageWrapper.contains(event.target)) {
          managePopup.style.display = 'none';
        }
      });

    </script>
  </body>
</html>