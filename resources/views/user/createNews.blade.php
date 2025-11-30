<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambahkan Berita</title>
    <link rel="stylesheet" href="{{ asset('css/user/createNews.css') }}" />
  </head>
  <body>
    <div class="topbar"></div>
    <div class="line"></div>

    <header>
      <h1>TI Unpad News Hub</h1>
      <nav>
        <ul>
          <li><a href="{{ url('user/news') }}">NEWS</a></li>
          <li><a href="{{ url('user/search') }}">SEARCH</a></li>
          <li><a href="{{ url('user/account') }}">ACCOUNT</a></li>
          <li><a href="{{ url('user/contactUs') }}">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <h2 class="title">Tambahkan Berita</h2>
      <div class="form-container">
        <form id="newsForm">
          <input type="text" id="judul" name="judul" placeholder="Judul" required />
          <textarea id="isi" name="isi" placeholder="Isi Berita" required></textarea>

          <div class="form-actions">
            <label for="foto" class="upload-btn">Upload Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*" hidden />
            <button type="submit" id="submitBtn">Submit</button>
          </div>
        </form>
      </div>
    </main>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script src="{{ asset('js/user/createNews.js') }}"></script>
  </body>
</html>
