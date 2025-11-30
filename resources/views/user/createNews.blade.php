<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambahkan Berita</title>
    <link rel="stylesheet" href="{{ asset('css/user/createNews.css') }}" />
  </head>
  <body>
    @include('partials.navigation')

    <main>
      <h2 class="title">Tambahkan Berita</h2>
      <div class="form-container">
        <form id="newsForm" enctype="multipart/form-data">
          @csrf
          <input type="text" id="judul" name="judul" placeholder="Judul" required />
          <textarea id="isi" name="isi" placeholder="Isi Berita" required></textarea>

          <div class="form-actions">
            <label for="foto" class="upload-btn">Upload Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*" hidden />
            
            <!-- Preview Image -->
            <div id="imagePreview" style="display: none;">
              <img id="previewImg" src="" alt="Preview" />
              <button type="button" id="removeImageBtn">Hapus Foto</button>
            </div>
            
            <button type="submit" id="submitBtn">Kirim</button>
          </div>
        </form>
      </div>
    </main>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script src="{{ asset('js/user/createNews.js') }}"></script>
  </body>
</html>
