<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tambahkan Berita</title>
    <link rel="stylesheet" href="{{ asset('css/admin/createNews.css') }}" />
  </head>
  <body>
    <div class="topbar"></div>
    <div class="line"></div>

    <header>
      <h1>TI Unpad News Hub</h1>
      <nav>
        <ul>
            <li><a href="{{ url('admin/news') }}">NEWS</a></li>
            <li><a href="{{ url('admin/search') }}">SEARCH</a></li>
            <li class="manage-wrapper">
            <a class="manage-button" id="manageButton">MANAGEMENT</a>
             <div class="manage-popup" id="managePopup">
                <a href="{{ url('admin/management/user') }}">User</a>
                <a href="{{ url('admin/management/news') }}">News</a>
                <a href="{{ url('admin/management/comments') }}">Comments</a>
            </div>
            </li>
            <li><a href="" class="account">ACCOUNT</a></li>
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

    <script src="{{ asset('js/admin/createNews.js') }}"></script>
  </body>
</html>
