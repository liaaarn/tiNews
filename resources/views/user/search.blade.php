<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Search</title>
    <link rel="stylesheet" href="{{ asset('css/user/search.css') }}" />
  </head>
  <body>
    <header>
      <div class="topbar"></div>
      <div class="line"></div>
      <h1>TI Unpad News Hub</h1>
      <nav>
        <ul>
          <li><a href="{{ url('user/news') }}">NEWS</a></li>
          <li><a href="" class="active">SEARCH</a></li>
          <li><a href="{{ url('user/account') }}">ACCOUNT</a></li>
          <li><a href="{{ url('user/contactUs') }}">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    <section class="search-section">
      <form action="{{ url('/user/search') }}" method="GET" id="searchForm">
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
              
              <a href="{{ url('/user/news/' . $news->newsID) }}">baca selengkapnya</a>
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
    </script>
  </body>
</html>
