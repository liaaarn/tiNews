<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="{{ asset('css/admin/editProfile.css') }}">
</head>
<body>
    <div class="topbar"></div>
    <div class="line"></div>

    <header>
      <h1 >TI Unpad News Hub</h1>
      <nav>
        <ul>
            <li><a href="{{ url('admin/news') }}">NEWS</a></li>
            <li><a href="{{ url('admin/search') }}">SEARCH</a></li>
            <li><a href="{{ url('admin/management') }}">MANAGEMENT</a></li>
            <li><a href="" class="account">ACCOUNT</a></li>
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
            <label for="name">Admin Name:</label>
            <input type="text" id="name" name="name" />

            <label for="password">Password:</label>
            <input type="text" id="password" name="password" />

            <button type="submit" id="submitBtn">Submit</button>
        </form>
    </div>

     <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>


    <script src="{{ asset('js/admin/editProfile.js') }}"></script>
</body>
</html>
