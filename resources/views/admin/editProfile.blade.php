<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Ubah Profil</title>
    <link rel="stylesheet" href="{{ asset('css/admin/editProfile.css') }}">
</head>
<body>
    @include('partials.admin_navigation')

    <div class="container">
        <div class="profile-pic">
            <h2>Ubah Profil</h2>
            <div class="avatar">
                @if($user->photoProfile)
                    <img src="{{ asset('images/' . $user->photoProfile) }}" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;" />
                @else
                    <div style="width: 100%; height: 100%; background: #ddd; border-radius: 50%;"></div>
                @endif
            </div>
            <label for="photoProfile" class="edit-photo" style="cursor: pointer;">Ubah foto</label>
        </div>

        <form class="profile-form" id="editProfileForm" enctype="multipart/form-data">
            <input type="file" id="photoProfile" name="photoProfile" accept="image/*" style="display: none;" />
            
            <label for="userName">Nama Pengguna:</label>
            <input type="text" id="userName" name="userName" value="{{ $user->userName ?? '' }}" required />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $user->email ?? '' }}" required />

            <label for="birthDate">Tanggal Lahir:</label>
            <input type="date" id="birthDate" name="birthDate" value="{{ $user->birthDate ? \Carbon\Carbon::parse($user->birthDate)->format('Y-m-d') : '' }}" />

            <label for="address">Alamat:</label>
            <textarea id="address" name="address">{{ $user->address ?? '' }}</textarea>

            <label for="password">Kata Sandi (kosongkan jika tidak ingin mengubah):</label>
            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" />

            <button type="submit" id="submitBtn">Simpan</button>
            <p id="errorMessage" style="color:red; margin-top:10px; display:none;"></p>
            <p id="successMessage" style="color:green; margin-top:10px; display:none;"></p>
        </form>
    </div>

     <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>


    <script src="{{ asset('js/admin/editProfile.js') }}"></script>
    
    <script>
      // Prevent cache issues - force fresh page load
      window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
          window.location.reload(true);
        }
      });
      
      if (window.performance && window.performance.navigation.type === 2) {
        window.location.reload(true);
      }
    </script>
</body>
</html>
