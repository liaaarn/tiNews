<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Manajemen User</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageUser.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-admin {
            background-color: #dc3545;
            color: white;
        }
        .badge-user {
            background-color: #007bff;
            color: white;
        }
        .search-filter-section {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: end;
        }
        .search-filter-section .form-group {
            flex: 1;
            min-width: 200px;
        }
        .search-filter-section label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
            font-size: 13px;
        }
        .search-filter-section input,
        .search-filter-section select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
        }
        .btn-search {
            padding: 8px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-search:hover {
            background-color: #0056b3;
        }
        .btn-reset {
            padding: 8px 20px;
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-reset:hover {
            background-color: #545b62;
        }
        .table-section {
            overflow-x: auto;
        }
        .action-btn {
            margin: 0 3px;
        }
        .btn-edit {
            background-color: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background-color: #218838;
        }
        table th {
            cursor: pointer;
            user-select: none;
        }
        table th:hover {
            background-color: #e9ecef;
        }
        .sort-icon {
            margin-left: 5px;
            font-size: 10px;
        }
    </style>
</head>

<body>
    @include('partials.admin_navigation')

    <section class="table-section">
        <h4>Manajemen Pengguna</h4>
        
        <!-- Search, Filter, and Sort Section -->
        <form method="GET" action="{{ route('admin.management.user') }}" id="searchForm">
            <div class="search-filter-section">
                <div class="form-group">
                    <label for="search">Cari</label>
                    <input type="text" id="search" name="search" placeholder="Cari berdasarkan ID, Username, atau Email" 
                           value="{{ request('search') }}">
                </div>
                
                <div class="form-group">
                    <label for="role">Filter berdasarkan Role</label>
                    <select id="role" name="role">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sort_by">Urutkan Berdasarkan</label>
                    <select id="sort_by" name="sort_by">
                        <option value="userID" {{ request('sort_by') == 'userID' ? 'selected' : '' }}>ID User</option>
                        <option value="userName" {{ request('sort_by') == 'userName' ? 'selected' : '' }}>Username</option>
                        <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="birthDate" {{ request('sort_by') == 'birthDate' ? 'selected' : '' }}>Tanggal Lahir</option>
                        <option value="news_count" {{ request('sort_by') == 'news_count' ? 'selected' : '' }}>Total Berita</option>
                        <option value="comments_count" {{ request('sort_by') == 'comments_count' ? 'selected' : '' }}>Total Komentar</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sort_order">Urutan</label>
                    <select id="sort_order" name="sort_order">
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Naik</option>
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Turun</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
                
                <div class="form-group">
                    <a href="{{ route('admin.management.user') }}" class="btn-reset">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th onclick="sortTable('userID')">
                        ID User
                        <span class="sort-icon">{{ request('sort_by') == 'userID' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('userName')">
                        Username
                        <span class="sort-icon">{{ request('sort_by') == 'userName' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Role</th>
                    <th onclick="sortTable('email')">
                        Email
                        <span class="sort-icon">{{ request('sort_by') == 'email' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('birthDate')">
                        Tanggal Lahir
                        <span class="sort-icon">{{ request('sort_by') == 'birthDate' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Alamat</th>
                    <th onclick="sortTable('news_count')">
                        Total Berita
                        <span class="sort-icon">{{ request('sort_by') == 'news_count' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('comments_count')">
                        Total Komentar
                        <span class="sort-icon">{{ request('sort_by') == 'comments_count' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr id="user-row-{{ $user->userID }}">
                    <td>{{ $user->userID }}</td>
                    <td>{{ $user->userName }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-admin">
                                <i class="bi bi-shield-check"></i> Admin
                            </span>
                        @else
                            <span class="badge badge-user">
                                <i class="bi bi-person"></i> User
                            </span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->birthDate ? \Carbon\Carbon::parse($user->birthDate)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $user->address ?: '-' }}</td>
                    <td>{{ $user->news_count }}</td>
                    <td>{{ $user->comments_count }}</td>
                    <td class="table-action">
                        <button class="action-btn btn-edit" onclick="window.location.href='{{ route('admin.user.edit', $user->userID) }}'">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="action-btn btn-trash" onclick="confirmDelete({{ $user->userID }}, '{{ $user->userName }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        Tidak ada user ditemukan.
                    </td>
                </tr>
                @endforelse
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
        
        // Sort table function
        function sortTable(column) {
            const form = document.getElementById('searchForm');
            const currentSort = form.querySelector('[name="sort_by"]').value;
            const currentOrder = form.querySelector('[name="sort_order"]').value;
            
            form.querySelector('[name="sort_by"]').value = column;
            form.querySelector('[name="sort_order"]').value = (currentSort === column && currentOrder === 'asc') ? 'desc' : 'asc';
            form.submit();
        }
        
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

        // Delete User Function
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!userToDelete) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/admin/management/user/${userToDelete}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const userRow = document.getElementById(`user-row-${userToDelete}`);
                    if (userRow) {
                        userRow.remove();
                    }
                    alert('User berhasil dihapus!');
                    // Reload page to refresh the list
                    window.location.reload();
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
