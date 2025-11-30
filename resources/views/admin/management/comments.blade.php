<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Manajemen Komentar</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageComments.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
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
            text-decoration: none;
            display: inline-block;
        }
        .btn-reset:hover {
            background-color: #545b62;
            color: white;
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
        <h4>Manajemen Komentar</h4>
        
        <!-- Search, Filter, and Sort Section -->
        <form method="GET" action="{{ route('admin.management.comments') }}" id="searchForm">
            <div class="search-filter-section">
                <div class="form-group">
                    <label for="search">Cari</label>
                    <input type="text" id="search" name="search" placeholder="Cari berdasarkan ID, Konten, atau User" 
                           value="{{ request('search') }}">
                </div>
                
                <div class="form-group">
                    <label for="status">Filter berdasarkan Status</label>
                    <select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="hidden" {{ request('status') == 'hidden' ? 'selected' : '' }}>Tersembunyi</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="news_id">Filter berdasarkan ID Berita</label>
                    <input type="number" id="news_id" name="news_id" placeholder="ID Berita" 
                           value="{{ request('news_id') }}">
                </div>
                
                <div class="form-group">
                    <label for="user_role">Filter berdasarkan Role User</label>
                    <select id="user_role" name="user_role">
                        <option value="">Semua Role</option>
                        <option value="admin" {{ request('user_role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('user_role') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sort_by">Urutkan Berdasarkan</label>
                    <select id="sort_by" name="sort_by">
                        <option value="date" {{ request('sort_by') == 'date' ? 'selected' : '' }}>Tanggal</option>
                        <option value="commentID" {{ request('sort_by') == 'commentID' ? 'selected' : '' }}>ID Komentar</option>
                        <option value="newsID" {{ request('sort_by') == 'newsID' ? 'selected' : '' }}>ID Berita</option>
                        <option value="userID" {{ request('sort_by') == 'userID' ? 'selected' : '' }}>ID User</option>
                        <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sort_order">Urutan</label>
                    <select id="sort_order" name="sort_order">
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Turun</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Naik</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
                
                <div class="form-group">
                    <a href="{{ route('admin.management.comments') }}" class="btn-reset">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th onclick="sortTable('commentID')" style="cursor: pointer;">
                        ID Komentar
                        <span class="sort-icon">{{ request('sort_by') == 'commentID' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('newsID')" style="cursor: pointer;">
                        ID Berita
                        <span class="sort-icon">{{ request('sort_by') == 'newsID' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('userID')" style="cursor: pointer;">
                        ID User
                        <span class="sort-icon">{{ request('sort_by') == 'userID' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('date')" style="cursor: pointer;">
                        Tanggal
                        <span class="sort-icon">{{ request('sort_by') == 'date' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Konten</th>
                    <th onclick="sortTable('status')" style="cursor: pointer;">
                        Status
                        <span class="sort-icon">{{ request('sort_by') == 'status' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Aksi</th>
                </tr>
            </thead>
            
            <tbody>
                @forelse($comments as $comment)
                <tr id="comment-row-{{ $comment->commentID }}">
                    <td>{{ $comment->commentID }}</td>
                    <td>
                        <a href="{{ url('/admin/news/' . $comment->newsID) }}" style="color: #007bff; text-decoration: none; font-weight: 500;" onmouseover="this.style.textDecoration='underline'; this.style.color='#0056b3';" onmouseout="this.style.textDecoration='none'; this.style.color='#007bff';">
                            {{ $comment->newsID }}
                        </a>
                    </td>
                    <td>{{ $comment->userID }}</td>
                    <td>{{ \Carbon\Carbon::parse($comment->date)->format('d-m-Y') }}</td>
                    <td>{{ $comment->content }}</td>
                    <td>
                        <div class="status-dropdown">
                            <button class="status-btn status-{{ $comment->status }}" onclick="toggleDropdown({{ $comment->commentID }})">
                                @php
                                    $statusText = [
                                        'active' => 'Aktif',
                                        'hidden' => 'Tersembunyi'
                                    ];
                                    echo $statusText[$comment->status] ?? ucfirst($comment->status);
                                @endphp
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" id="dropdown-{{ $comment->commentID }}">
                                <button class="dropdown-item" onclick="changeStatus({{ $comment->commentID }}, 'active', '{{ $comment->content }}')">
                                    <span class="status-dot status-active"></span>
                                    Aktif
                                </button>
                                <button class="dropdown-item" onclick="changeStatus({{ $comment->commentID }}, 'hidden', '{{ $comment->content }}')">
                                    <span class="status-dot status-hidden"></span>
                                    Tersembunyi
                                </button>
                            </div>
                        </div>
                    </td>
                    <td class="table-action">
                        <button class="action-btn btn-trash" onclick="confirmDelete({{ $comment->commentID }}, '{{ $comment->content }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">
                        Tidak ada komentar ditemukan.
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
                <h5>Konfirmasi Hapus Komentar</h5>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin untuk menghapus komentar:</p>
                <p><strong>"<span id="deleteCommentContent"></span>"</strong></p>
                <p>(ID: <strong id="deleteCommentID"></strong>)?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Status Change Confirmation Modal -->
    <div id="statusModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Konfirmasi Ubah Status</h5>
                <span class="close" onclick="closeStatusModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengubah status komentar:</p>
                <p><strong>"<span id="statusCommentContent"></span>"</strong></p>
                <p>menjadi <strong><span id="statusNewStatus"></span></strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmStatusBtn">Ya, Ubah</button>
            </div>
        </div>
    </div>

    <footer>@tiunpadnewshub@mail.unpad.ac.id</footer>

    <script>
        // Sort table function
        function sortTable(column) {
            const form = document.getElementById('searchForm');
            const currentSort = form.querySelector('[name="sort_by"]').value;
            const currentOrder = form.querySelector('[name="sort_order"]').value;
            
            form.querySelector('[name="sort_by"]').value = column;
            form.querySelector('[name="sort_order"]').value = (currentSort === column && currentOrder === 'asc') ? 'desc' : 'asc';
            form.submit();
        }

        let commentToDelete = null;
        let commentToUpdate = null;
        let newStatus = null;
        
        // ===== DELETE FUNCTIONS =====
        function confirmDelete(commentID, commentContent) {
            commentToDelete = commentID;
            document.getElementById('deleteCommentContent').textContent = commentContent;
            document.getElementById('deleteCommentID').textContent = commentID;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            commentToDelete = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!commentToDelete) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/admin/management/comments/${commentToDelete}`, {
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
                    // Remove comment row from table
                    const commentRow = document.getElementById(`comment-row-${commentToDelete}`);
                    if (commentRow) {
                        commentRow.remove();
                    }
                    alert('Komentar berhasil dihapus!');
                } else {
                    alert('Gagal menghapus komentar: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus komentar: ' + error.message);
            })
            .finally(() => {
                closeDeleteModal();
            });
        });

        // ===== STATUS FUNCTIONS =====
        function toggleDropdown(commentID) {
            // Close all other dropdowns
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                if (menu.id !== `dropdown-${commentID}`) {
                    menu.style.display = 'none';
                }
            });
            
            // Toggle current dropdown
            const dropdown = document.getElementById(`dropdown-${commentID}`);
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        function changeStatus(commentID, status, content) {
            commentToUpdate = commentID;
            newStatus = status;
            
            document.getElementById('statusCommentContent').textContent = content;
            const statusTextMap = {
                'active': 'Aktif',
                'hidden': 'Tersembunyi'
            };
            document.getElementById('statusNewStatus').textContent = statusTextMap[status] || status;
            document.getElementById('statusModal').style.display = 'block';
            
            // Close dropdown
            document.getElementById(`dropdown-${commentID}`).style.display = 'none';
        }

        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
            commentToUpdate = null;
            newStatus = null;
        }

        document.getElementById('confirmStatusBtn').addEventListener('click', function() {
            if (!commentToUpdate || !newStatus) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/admin/management/comments/${commentToUpdate}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newStatus
                })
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
                    // Update status button in table
                    const statusBtn = document.querySelector(`#comment-row-${commentToUpdate} .status-btn`);
                    if (statusBtn) {
                        // Remove existing status classes
                        statusBtn.classList.remove('status-active', 'status-hidden');
                        // Add new status class
                        statusBtn.classList.add(`status-${newStatus}`);
                        // Update text
                        const statusTextMap = {
                            'active': 'Aktif',
                            'hidden': 'Tersembunyi'
                        };
                        statusBtn.innerHTML = `${statusTextMap[newStatus] || ucfirst(newStatus)} <i class="bi bi-chevron-down"></i>`;
                    }
                    alert('Status komentar berhasil diubah!');
                } else {
                    alert('Gagal mengubah status komentar: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengubah status komentar: ' + error.message);
            })
            .finally(() => {
                closeStatusModal();
            });
        });

        // Helper function to capitalize first letter
        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // ===== GENERAL MODAL FUNCTIONS =====
        window.onclick = function(event) {
            const deleteModal = document.getElementById('deleteModal');
            const statusModal = document.getElementById('statusModal');
            
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
            if (event.target === statusModal) {
                closeStatusModal();
            }
            
            // Close dropdowns when clicking outside
            if (!event.target.matches('.status-btn') && !event.target.matches('.dropdown-item')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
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