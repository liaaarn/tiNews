<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buat Akun</title>
  </head>
  <link rel="stylesheet" href="{{ asset('css/user/create.css') }}" />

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

    <div class="create-box">
  <h2>Buat Akun</h2>
  <form id="createForm" action="{{ route('user.register.process') }}" method="POST">
    @csrf

    <label for="userName">Nama Pengguna</label>
    <input type="text" id="userName" name="userName" required autocomplete="username" />

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required autocomplete="email" />

    <label for="password">Kata Sandi</label>
    <input type="password" id="password" name="password" required autocomplete="new-password" />

    <button type="submit">Buat Akun</button>
</form>


  <button type="button" id="loginBtn">Masuk ke Akun</button>

  <p id="errorMessage" style="color:red; margin-top:10px;"></p>
  <p id="successMessage" style="color:green; margin-top:10px;"></p>
</div>


    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script src="{{ asset('js/user/create.js') }}"></script>
  </body>
</html>
