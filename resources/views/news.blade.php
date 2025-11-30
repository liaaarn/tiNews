<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TI Unpad News Hub - News</title>
    
    <link rel="stylesheet" href="{{ asset('css/news.css') }}" />
  </head>
   <body>
    <header>
      <div class="topbar"></div>
      <div class="line"></div>
      <h1>TI Unpad News Hub</h1>
      <nav>
        <ul>
          <li><a href="" class="active">NEWS</a></li>
          <li><a href="{{ url('/search') }}">SEARCH</a></li>
          <li><a href="{{ url('/login') }}">LOGIN</a></li>
          <li><a href="{{ url('/contactUs') }}">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    @foreach($newsChunks as $chunkIndex => $chunk)
      @php
        $newsInChunk = $chunk->values();
      @endphp

      <!-- SECTION 1: 1 besar + 3 kecil -->
      @if($newsInChunk->count() >= 1)
      <main>
        <section class="main-article">
          <a href="{{ url('/news/' . $newsInChunk[0]->newsID) }}" class="news-link">
            <div class="image-wrapper">
              <img src="{{ asset('images/' . $newsInChunk[0]->image) }}" alt="News image" />
              <div class="overlay">
                <h2>{{ $newsInChunk[0]->title }}</h2>
              </div>
            </div>
            <div class="article-content">
              <span class="profile">{{ $newsInChunk[0]->user->userName ?? 'Unknown' }}</span>
              <p>{{ Str::limit(strip_tags($newsInChunk[0]->konten), 200, '...') }}</p>
            </div>
          </a>
        </section>

        @if($newsInChunk->count() >= 4)
        <aside class="sidebar">
          @for($i = 1; $i <= 3; $i++)
            @if(isset($newsInChunk[$i]))
            <div class="sidebar-item">
              <a href="{{ url('/news/' . $newsInChunk[$i]->newsID) }}" class="sidebar-link">
                <img src="{{ asset('images/' . $newsInChunk[$i]->image) }}" alt="Sidebar image" />
                <div>
                  <h4>{{ Str::limit($newsInChunk[$i]->title, 60) }}</h4>
                  <p>{{ \Carbon\Carbon::parse($newsInChunk[$i]->postDate)->format('d F Y') }}</p>
                  <a class="profile">{{ $newsInChunk[$i]->user->userName ?? 'Unknown' }}</a>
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
              <a href="{{ url('/news/' . $newsInChunk[$i]->newsID) }}" class="sidebar-link">
                <img src="{{ asset('images/' . $newsInChunk[$i]->image) }}" alt="Sidebar image" />
                <div>
                  <h4>{{ Str::limit($newsInChunk[$i]->title, 50) }}</h4>
                  <p>{{ \Carbon\Carbon::parse($newsInChunk[$i]->postDate)->format('d F Y') }}</p>
                  <a class="profile2">{{ $newsInChunk[$i]->user->userName ?? 'Unknown' }}</a>
                </div>
              </a>
            </div>
            @endif
          @endfor
        </aside>

        <section class="main2">
          <a href="{{ url('/news/' . $newsInChunk[4]->newsID) }}" class="news-link">
            <div class="main-article2">
              <div class="image-wrapper2">
                <img src="{{ asset('images/' . $newsInChunk[4]->image) }}" alt="News image" />
                <div class="overlay">
                  <h2>{{ Str::limit($newsInChunk[4]->title, 80) }}</h2>
                </div>
              </div>
              <div class="article-content2">
                <span class="profile">{{ $newsInChunk[4]->user->userName ?? 'Unknown' }}</span>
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

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script src="{{ asset('js/news.js') }}"></script>

    <script>
      // Login popup script
      document.getElementById('loginButton').addEventListener('click', function() {
        const popup = document.getElementById('loginPopup');
        popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
      });

      // Close popup when clicking outside
      document.addEventListener('click', function(event) {
        const loginWrapper = document.querySelector('.login-wrapper');
        const loginButton = document.getElementById('loginButton');
        const loginPopup = document.getElementById('loginPopup');
        
        if (!loginWrapper.contains(event.target)) {
          loginPopup.style.display = 'none';
        }
      });
    </script>
  </body>
</html>