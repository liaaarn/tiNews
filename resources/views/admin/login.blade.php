<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
  </head>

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

    <div class="login-box">
      <h2>Masuk Admin</h2>
      <form id="adminLoginForm">
        @csrf
        <label for="username">Nama Pengguna</label>
        <input type="text" id="username" name="username" placeholder="Nama Pengguna" required />

        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" placeholder="Kata Sandi" required />

        <div class="remember-me">
          <label>
            <input type="checkbox" name="remember"> Ingat Saya
          </label>
        </div>
        
        <button type="button" id="adminLoginBtn">Masuk</button>
        <p id="errorMessage" style="color:red; margin-top:10px;"></p>
      </form>
      <a href="{{ route('login') }}">
        <button type="button">Masuk Pengguna</button>
      </a>
    </div>
    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>
    <script src="{{ asset('js/admin/login.js') }}"></script>
  </body>
</html>

