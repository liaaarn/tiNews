<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hubungi Kami</title>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('css/contactUs.css') }}" />
  </head>

  <body>
    @include('partials.navigation')

    <main>
      <div class="contact-wrapper">
        <div class="contact-box">
          <h2 class="contact-title">Hubungi Kami</h2>

          <div class="contact-info">

            <div class="item">
              <i class="bi bi-envelope-fill icon"></i>
              <span>tiunpadnewshub@mail.unpad.ac.id</span>
            </div>

            <div class="item">
              <i class="bi bi-telephone-fill icon"></i>
              <span>081234567821</span>
            </div>

            <div class="item">
              <i class="bi bi-instagram icon"></i>
              <span>tiunpadnewshub</span>
            </div>

            <div class="item">
              <i class="bi bi-twitter-x icon"></i>
              <span>@tiunpadnewshub</span>
            </div>

          </div>
        </div>
      </div>
    </main>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

  </body>
</html>
