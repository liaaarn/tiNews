<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us</title>
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('css/user/contactUs.css') }}" />
  </head>

  <body>
    <header>
      <div class="topbar"></div>
      <div class="line"></div>
      <h1>TI Unpad New Hub</h1>
      <nav>
        <ul>
          <li><a href="{{ url('user/news') }}">NEWS</a></li>
          <li><a href="{{ url('user/search') }}">SEARCH</a></li>
          <li><a href="{{ url('user/account') }}">ACCOUNT</a></li>
          <li><a href="{{ url('user/contactUs') }}" class="active">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <div class="contact-wrapper">
        <div class="contact-box">
          <h2 class="contact-title">Contact Us</h2>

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
