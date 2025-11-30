<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>
  </head>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}" />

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
      <h2>Log In</h2>
      <form id="loginForm">
        @csrf
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username" required />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password" required />

        <div class="remember-me">
          <label>
            <input type="checkbox" name="remember"> Remember Me
          </label>
        </div>
        
        <button type="button" id="loginBtn">Login</button>
        <p id="errorMessage" style="color:red; margin-top:10px;"></p>
      </form>
      <a href="{{ route('user.register') }}">
      <button type="button">Create Account</button>
    </a>
  </div>
  <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>
    <script src="{{ asset('js/login.js') }}"></script>
  </body>
</html>
