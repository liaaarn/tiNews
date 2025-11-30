<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="{{ asset('css/user/editProfile.css') }}">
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
          <li><a href="{ url('user/account') }}" class="account">ACCOUNT</a></li>
          <li><a href="{{ url('user/contactUs') }}">CONTACT US</a></li>
        </ul>
      </nav>
    </header>

    <div class="container">
        <div class="profile-pic">
            <h2>Edit Profile</h2>
            <div class="avatar"></div>
            <a href="#" class="edit-photo">Edit photo</a>
        </div>

        <form class="profile-form">
            <label for="name">Username:</label>
            <input type="text" id="name" name="name" />

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" />

            <label for="address">Address:</label>
            <textarea id="address" name="address"></textarea>

            <button type="submit" id="submitBtn">Submit</button>
        </form>
    </div>

     <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>


    <script src="{{ asset('js/user/editProfile.js') }}"></script>
</body>
</html>
