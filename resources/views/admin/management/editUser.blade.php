<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Edit User - {{ $user->userName }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin/editProfile.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }
        .profile-pic {
            text-align: center;
            margin-bottom: 30px;
        }
        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 20px auto;
            overflow: hidden;
            border: 3px solid #ddd;
        }
        .profile-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .profile-form label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .profile-form input,
        .profile-form select,
        .profile-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .profile-form textarea {
            resize: vertical;
            min-height: 80px;
        }
        .edit-photo {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            cursor: pointer;
            text-decoration: underline;
        }
        #submitBtn {
            background-color: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            width: 100%;
        }
        #submitBtn:hover {
            background-color: #218838;
        }
        #submitBtn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        .badge-admin {
            background-color: #dc3545;
            color: white;
        }
        .badge-user {
            background-color: #007bff;
            color: white;
        }
        .back-button {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-button:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    @include('partials.admin_navigation')

    <div class="container">
        <a href="{{ route('admin.management.user') }}" class="back-button">
            <i class="bi bi-arrow-left"></i> Kembali ke Manajemen User
        </a>
        
        <div class="profile-pic">
            <h2>Edit User: {{ $user->userName }}</h2>
            <div class="avatar">
                @if($user->photoProfile && file_exists(public_path('images/' . $user->photoProfile)))
                    <img src="{{ asset('images/' . $user->photoProfile) }}" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover;" />
                @else
                    <div style="width: 100%; height: 100%; background: #ddd; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-person" style="font-size: 60px; color: #999;"></i>
                    </div>
                @endif
            </div>
            <label for="photoProfile" class="edit-photo" style="cursor: pointer;">
                <i class="bi bi-camera"></i> Edit foto
            </label>
        </div>

        <form class="profile-form" id="editUserForm" enctype="multipart/form-data">
            @csrf
            <input type="file" id="photoProfile" name="photoProfile" accept="image/*" style="display: none;" />
            
            <label for="userID">ID User:</label>
            <input type="text" id="userID" value="{{ $user->userID }}" disabled style="background-color: #f5f5f5;" />

            <label for="userName">Username:</label>
            <input type="text" id="userName" name="userName" value="{{ $user->userName ?? '' }}" required />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ $user->email ?? '' }}" required />

            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                Saat ini: {{ $user->role === 'admin' ? 'Admin' : 'User' }}
            </span>

            <label for="birthDate">Tanggal Lahir:</label>
            <input type="date" id="birthDate" name="birthDate" value="{{ $user->birthDate ? \Carbon\Carbon::parse($user->birthDate)->format('Y-m-d') : '' }}" />

            <label for="address">Alamat:</label>
            <textarea id="address" name="address">{{ $user->address ?? '' }}</textarea>

            <label for="password">Password (kosongkan jika tidak ingin mengubah):</label>
            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" />
            
            <label for="password_confirmation">Konfirmasi Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" />

            <button type="submit" id="submitBtn">Perbarui User</button>
            <p id="errorMessage" style="color:red; margin-top:10px; display:none;"></p>
            <p id="successMessage" style="color:green; margin-top:10px; display:none;"></p>
        </form>
    </div>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("editUserForm");
            const submitBtn = document.getElementById("submitBtn");
            const errorMessage = document.getElementById("errorMessage");
            const successMessage = document.getElementById("successMessage");
            const photoInput = document.getElementById("photoProfile");
            
            const editPhotoLabel = document.querySelector(".edit-photo");
            if (editPhotoLabel && photoInput) {
                editPhotoLabel.addEventListener("click", function(e) {
                    e.preventDefault();
                    photoInput.click();
                });
            }
            
            if (photoInput) {
                photoInput.addEventListener("change", function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const avatar = document.querySelector(".avatar");
                            if (avatar) {
                                avatar.innerHTML = '<img src="' + e.target.result + '" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover;" />';
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
            
            if (form) {
                form.addEventListener("submit", function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(form);
                    
                    if (photoInput && photoInput.files.length > 0) {
                        formData.append('photoProfile', photoInput.files[0]);
                    }
                    
                    submitBtn.disabled = true;
                    submitBtn.textContent = "Memperbarui...";
                    errorMessage.style.display = "none";
                    successMessage.style.display = "none";
                    
                    formData.append('_method', 'PUT');
                    
                    fetch("{{ route('admin.user.update', $user->userID) }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: formData,
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            successMessage.textContent = data.message;
                            successMessage.style.display = "block";
                            setTimeout(() => {
                                window.location.href = data.redirect || "{{ route('admin.management.user') }}";
                            }, 1500);
                        } else {
                            let errorText = data.message || "Gagal update user";
                            if (data.errors) {
                                const errorList = Object.values(data.errors).flat().join(', ');
                                errorText += ': ' + errorList;
                            }
                            errorMessage.textContent = errorText;
                            errorMessage.style.display = "block";
                            submitBtn.disabled = false;
                            submitBtn.textContent = "Perbarui User";
                        }
                    })
                    .catch(err => {
                        console.error("Error:", err);
                        errorMessage.textContent = "Terjadi kesalahan saat update user";
                        errorMessage.style.display = "block";
                        submitBtn.disabled = false;
                        submitBtn.textContent = "Update User";
                    });
                });
            }
        });
    </script>
    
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

