<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>User Management</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageUser.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header>
        <div class="topbar"></div>
        <div class="line"></div>
        <h1>TI Unpad News Hub</h1>

        <nav>
            <ul>
                <li><a href="{{ url('admin/news') }}">NEWS</a></li>
                <li><a href="{{ url('admin/search') }}">SEARCH</a></li>

                <li class="manage-wrapper">
                    <a class="manage-button" id="manageButton">MANAGEMENT</a>

                    <div class="manage-popup" id="managePopup">
                        <a href="{{ url('admin/management/user') }}">User</a>
                        <a href="{{ url('admin/management/news') }}">News</a>
                        <a href="{{ url('admin/management/comments') }}">Comments</a>
                    </div>
                </li>

                <li><a href="{{ url('admin/account') }}">ACCOUNT</a></li>
            </ul>
        </nav>
    </header>

    <section class="table-section">
        <h4>Management User</h4>
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>BirthDate</th>
                    <th>Address</th>
                    <th>Total News</th>
                    <th>Total Comments</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr id="user-row-{{ $user->userID }}">
                    <td>{{ $user->userID }}</td>
                    <td>{{ $user->userName }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->birthDate ? \Carbon\Carbon::parse($user->birthDate)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $user->address ?: '-' }}</td>
                    <td>{{ $user->news_count }}</td>
                    <td>{{ $user->comments_count }}</td>
                    <td class="table-action">
                        <button class="action-btn btn-trash" onclick="confirmDelete({{ $user->userID }}, '{{ $user->userName }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Konfirmasi Hapus User</h5>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin untuk menghapus user <strong id="deleteUserName"></strong> (ID: <strong id="deleteUserID"></strong>)?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script>
        let userToDelete = null;
        
        // Confirm Delete Function
        function confirmDelete(userID, userName) {
            userToDelete = userID;
            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('deleteUserID').textContent = userID;
            document.getElementById('deleteModal').style.display = 'block';
        }

        // Close Modal Function
        function closeModal() {
            document.getElementById('deleteModal').style.display = 'none';
            userToDelete = null;
        }

        // Delete User Function - YANG SUDAH DIPERBAIKI
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!userToDelete) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // GUNAKAN ROUTE YANG BARU - PASTIKAN SESUAI DENGAN web.php
            fetch(`/admin/management/user/${userToDelete}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Remove user row from table
                    const userRow = document.getElementById(`user-row-${userToDelete}`);
                    if (userRow) {
                        userRow.remove();
                    }
                    alert('User berhasil dihapus!');
                } else {
                    alert('Gagal menghapus user: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus user: ' + error.message);
            })
            .finally(() => {
                closeModal();
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Management popup script
        document.getElementById('manageButton').addEventListener('click', function() {
            const popup = document.getElementById('managePopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        });

        // Close popup when clicking outside
        document.addEventListener('click', function(event) {
            const manageWrapper = document.querySelector('.manage-wrapper');
            const manageButton = document.getElementById('manageButton');
            const managePopup = document.getElementById('managePopup');
            
            if (!manageWrapper.contains(event.target)) {
                managePopup.style.display = 'none';
            }
        });
    </script>

</body>
</html>