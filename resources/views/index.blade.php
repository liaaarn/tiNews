<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Welcome</title>
  </head>
  <link rel="stylesheet" href="{{ asset('css/index.css') }}" />

  <body>
    <div class="line"></div>
    <header>
      <div class="left">Jatinangor</div>
      <h1>TI Unpad News Hub</h1>
      <div class="right">
        Teknik <br />
        Informatika
      </div>
    </header>
    <div class="line"></div>
    <div class="line"></div>
    <main>
      <div class="content">
        <h2>Selamat datang di TI Unpad News Hub</h2>
        <p>
          Tempatnya berita aktual dan artikel inspiratif. <br />
          Jangan lewatkan kesempatan untuk selalu update dan meperluas
          pengetahuan Anda
        </p>
        <a href="{{ url('/news') }}" class="btn">Let's Go!!! <span>-></span></a>
      </div>
    </main>

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>
  </body>
</html>
