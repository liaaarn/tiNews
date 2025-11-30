<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Account</title>
    <link rel="stylesheet" href="{{ asset('css/user/account.css') }}" />
    
  </head>
  <body>
    <div class="topbar"></div>
    <div class="line"></div>

    <header>
      <h1 >TI Unpad News Hub</h1>
      <nav>
        <ul>
          <li><a href="{{ url('user/news') }}">NEWS</a></li>
          <li><a href="{{ url('user/search') }}">SEARCH</a></li>
          <li><a href="#" class="account">ACCOUNT</a></li>
          <li><a href="{{ url('user/contactUs') }}">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    <div class="container">
      <main class="main-content">
        <section class="search-section">
          <div class="user-card">
            <div class="user-photo-section">
              <div class="user-photo">
                <img src="../../images/kuceng.png" alt="Foto Profil" />
              </div>
              <p class="user-id">C0001</p>
            </div>
            <div class="user-info">
              <h2>Hi, Nadya!</h2>
              <p>Nadya Happy Siahaan</p>
              <p>1 Januari 2006</p>
              <p>nadya@example.com</p>
              <p>Bandung, Indonesia</p>
            </div>
            <div class="button-group">
              <button class="edit-button">Edit</button>
              <button class="logout-button" id="logoutBtn">Logout</button>
            </div>
          </div>
          <button class="add-news-button" id="addNewsBtn">Tambahkan berita</button>

          <h3 class="section-title">Berita yang diunggah:</h3>

          <div class="search-results">
            <div class="card">
              <h4>
                AI di Dunia Pendidikan: Mahasiswa Indonesia Kembangkan Aplikasi
                Belajar Otomatis
              </h4>
              <p>
                Berita tentang inovasi mahasiswa dalam menciptakan aplikasi
                berbasis AI yang dapat merangkum materi kuliah dan menyediakan
                kuis interaktif.
              </p>
              <a href="{{ url('user/readMore') }}">read more</a>
            </div>

            <div class="card">
              <h4>
                Revolusi Industri 4.0: Peran AI dalam Otomatisasi Pekerjaan dan
                Tantangannya
              </h4>
              <p>
                Liputan mendalam mengenai bagaimana AI memengaruhi berbagai
                sektor industri, termasuk potensi efisiensi dan risiko
                pengurangan lapangan kerja...
              </p>
              <a href="#">read more</a>
            </div>

            <div class="card">
              <h4>
                AI dan Kreativitas: Dari Musik Hingga Seni Digital, Mesin Kini
                Bisa Berkarya
              </h4>
              <p>
                Artikel tentang perkembangan AI di bidang seni, mulai dari
                pembuatan musik, ilustrasi digital, hingga film pendek yang
                dihasilkan oleh algoritma.
              </p>
              <a href="#">read more</a>
            </div>
          </div>
        </section>
      </main>
    </div>

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script src="{{ asset('js/user/account.js') }}"></script>
  </body>
</html>
