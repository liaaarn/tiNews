<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Tambahkan Berita</title>
    <link rel="stylesheet" href="{{ asset('css/admin/createNews.css') }}" />
  </head>
  <body>
    @include('partials.admin_navigation')

    <main>
      <h2 class="title">Tambahkan Berita</h2>
      <div class="form-container">
        <form id="newsForm">
          <input type="text" id="judul" name="judul" placeholder="Judul" required />
          <textarea id="isi" name="isi" placeholder="Isi Berita" required></textarea>

          <div class="form-actions">
            <label for="foto" class="upload-btn">Upload Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*" hidden />
            <button type="submit" id="submitBtn">Kirim</button>
          </div>
        </form>
      </div>
    </main>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script src="{{ asset('js/admin/createNews.js') }}"></script>
    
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
