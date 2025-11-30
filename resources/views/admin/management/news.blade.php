<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <title>Manajemen Berita</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageNews.css') }}" />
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Manajemen Berita</h4>
            <button class="btn" onclick="openCreateNewsModal()" style="background-color: #045B6C; color: white;"><i class="bi bi-plus-circle"></i> Buat Berita Baru</button>
        </div>
        
        <!-- Search, Filter, and Sort Section -->
        <form method="GET" action="{{ route('admin.management.news') }}" id="searchForm">
            <div class="search-filter-section">
                <div class="form-group">
                    <label for="search">Cari</label>
                    <input type="text" id="search" name="search" placeholder="Cari berdasarkan ID, Judul, atau Konten" 
                           value="{{ request('search') }}">
                </div>
                
                <div class="form-group">
                    <label for="status">Filter berdasarkan Status</label>
                    <select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="author_type">Filter berdasarkan Pembuat</label>
                    <select id="author_type" name="author_type">
                        <option value="">Semua Pembuat</option>
                        <option value="admin" {{ request('author_type') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ request('author_type') == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="sort_by">Urutkan Berdasarkan</label>
                    <select id="sort_by" name="sort_by">
                        <option value="postDate" {{ request('sort_by') == 'postDate' ? 'selected' : '' }}>Tanggal Posting</option>
                        <option value="newsID" {{ request('sort_by') == 'newsID' ? 'selected' : '' }}>ID Berita</option>
                        <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Judul</option>
                        <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status</option>
                        <option value="likes" {{ request('sort_by') == 'likes' ? 'selected' : '' }}>Jumlah Suka</option>
                        <option value="share" {{ request('sort_by') == 'share' ? 'selected' : '' }}>Jumlah Bagikan</option>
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
                    <a href="{{ route('admin.management.news') }}" class="btn-reset">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th onclick="sortTable('newsID')" style="cursor: pointer;">
                        ID Berita
                        <span class="sort-icon">{{ request('sort_by') == 'newsID' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Pembuat</th>
                    <th onclick="sortTable('title')" style="cursor: pointer;">
                        Judul
                        <span class="sort-icon">{{ request('sort_by') == 'title' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Konten</th>
                    <th onclick="sortTable('status')" style="cursor: pointer;">
                        Status
                        <span class="sort-icon">{{ request('sort_by') == 'status' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('postDate')" style="cursor: pointer;">
                        Tanggal Posting
                        <span class="sort-icon">{{ request('sort_by') == 'postDate' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('likes')" style="cursor: pointer;">
                        Suka
                        <span class="sort-icon">{{ request('sort_by') == 'likes' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th onclick="sortTable('share')" style="cursor: pointer;">
                        Bagikan
                        <span class="sort-icon">{{ request('sort_by') == 'share' ? (request('sort_order') == 'asc' ? '↑' : '↓') : '' }}</span>
                    </th>
                    <th>Aksi</th>
                </tr>
            </thead>
            
            <tbody>
                @forelse($news as $item)
                <tr id="news-row-{{ $item->newsID }}">
                    <td>{{ $item->newsID }}</td>
                    <td>
                        @php
                            // Deteksi apakah berita dibuat oleh admin atau user berdasarkan role
                            $user = $item->user;
                            if ($user) {
                                if ($user->role === 'admin') {
                                    echo '<span style="color: #dc3545; font-weight: bold;">Admin: ' . $user->userName . ' (#' . $user->userID . ')</span>';
                                } else {
                                    echo '<span style="color: #333;">User: ' . $user->userName . ' (#' . $user->userID . ')</span>';
                                }
                            } else {
                                echo 'User #' . $item->userID;
                            }
                        @endphp
                    </td>
                    <td>{{ $item->title }}</td>
                    <td>{{ Str::limit($item->konten, 50) }}</td>
                    <td>
                        @php
                            $status = $item->status ?? 'waiting';
                            $statusColors = [
                                'waiting' => 'warning',
                                'approved' => 'success',
                                'published' => 'success',
                                'rejected' => 'danger'
                            ];
                            $statusText = [
                                'waiting' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'published' => 'Disetujui',
                                'rejected' => 'Ditolak'
                            ];
                            $color = $statusColors[$status] ?? 'secondary';
                            $text = $statusText[$status] ?? ucfirst($status);
                        @endphp
                        <span class="badge bg-{{ $color }}" style="padding: 5px 10px; border-radius: 4px; font-size: 12px;">
                            {{ $text }}
                        </span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($item->postDate)->format('d-m-Y') }}</td>
                    <td>{{ $item->likes }}</td>
                    <td>{{ $item->share }}</td>
                    <td class="table-action">
                        @if($status === 'waiting')
                            <button class="action-btn btn-success" onclick="approveNews({{ $item->newsID }})" title="Setujui" style="background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                <i class="bi bi-check-circle"></i>
                            </button>
                            <button class="action-btn btn-danger" onclick="rejectNews({{ $item->newsID }})" title="Tolak" style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        @endif
                        <button class="action-btn btn-trash" onclick="confirmDelete({{ $item->newsID }}, '{{ $item->title }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                        <button class="action-btn btn-edit" onclick="editNews({{ $item->newsID }}, '{{ $item->title }}', `{{ $item->konten }}`)">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="{{ url('/admin/news/' . $item->newsID) }}">
                            <button class="action-btn btn-view">
                                <i class="bi bi-book"></i>
                            </button>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px;">
                        Tidak ada berita ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <!-- Create News Modal -->
    <div id="createNewsModal" class="modal" style="display: none;">
        <div class="modal-content" style="width: 700px;">
            <div class="modal-header" style="background-color: #045B6C; color: white;">
                <h5>Buat Berita Baru</h5>
                <span class="close" onclick="closeCreateNewsModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="createNewsForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="createTitle" class="form-label">Judul *</label>
                        <input type="text" class="form-control" id="createTitle" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="createContent" class="form-label">Isi Berita *</label>
                        <textarea class="form-control" id="createContent" name="konten" rows="10" required></textarea>
                    </div>
                    <div class="mb-3"> 
                        <label for="createImage" class="form-label">Upload Foto</label>
                        <input type="file" class="form-control" id="createImage" name="image" accept="image/*">
                        <small class="text-muted">Format: JPEG, PNG, JPG, GIF (Maks. 2MB)</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateNewsModal()">Batal</button>
                <button type="button" class="btn" id="confirmCreateBtn" style="background-color: #045B6C; color: white; border: none;">Simpan Berita</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Konfirmasi Hapus Berita</h5>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin untuk menghapus berita <strong id="deleteNewsTitle"></strong> (ID: <strong id="deleteNewsID"></strong>)?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- Edit News Modal -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h5>Edit Berita</h5>
                <span class="close" onclick="closeEditModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editNewsForm">
                    <div class="mb-3">
                        <label for="editTitle" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="editTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="editContent" class="form-label">Isi Berita</label>
                        <textarea class="form-control" id="editContent" rows="8" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="button" class="btn btn-primary" id="confirmEditBtn">Simpan Perubahan</button>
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

        // ===== EDIT FUNCTIONS =====
        function editNews(newsID, title, content) {
            newsToEdit = newsID;
            document.getElementById('editTitle').value = title;
            document.getElementById('editContent').value = content;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            newsToEdit = null;
        }

        document.getElementById('confirmEditBtn').addEventListener('click', function() {
            if (!newsToEdit) return;

            const title = document.getElementById('editTitle').value;
            const content = document.getElementById('editContent').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            if (!title || !content) {
                alert('Judul dan isi berita harus diisi!');
                return;
            }

            // PERBAIKAN: Gunakan route yang benar untuk admin
            fetch(`/admin/management/news/${newsToEdit}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: title,
                    konten: content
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
                    // PERBAIKAN: Update row in table - sesuaikan urutan kolom
                    const titleCell = document.querySelector(`#news-row-${newsToEdit} td:nth-child(3)`);
                    const contentCell = document.querySelector(`#news-row-${newsToEdit} td:nth-child(4)`);
                    
                    if (titleCell) titleCell.textContent = title;
                    if (contentCell) contentCell.textContent = content.substring(0, 50) + '...';
                    
                    alert('Berita berhasil diperbarui!');
                    closeEditModal();
                } else {
                    alert('Gagal memperbarui berita: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memperbarui berita: ' + error.message);
            });
        });

        // ===== DELETE FUNCTIONS =====
        function confirmDelete(newsID, newsTitle) {
            newsToDelete = newsID;
            document.getElementById('deleteNewsTitle').textContent = newsTitle;
            document.getElementById('deleteNewsID').textContent = newsID;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            newsToDelete = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!newsToDelete) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // PERBAIKAN: Pastikan route DELETE benar
            fetch(`/admin/management/news/${newsToDelete}`, {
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
                    const newsRow = document.getElementById(`news-row-${newsToDelete}`);
                    if (newsRow) {
                        newsRow.remove();
                    }
                    alert('Berita berhasil dihapus!');
                } else {
                    alert('Gagal menghapus berita: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus berita: ' + error.message);
            })
            .finally(() => {
                closeDeleteModal();
            });
        });

        // ===== APPROVE/REJECT FUNCTIONS =====
        function approveNews(newsID) {
            if (!confirm('Apakah Anda yakin ingin menyetujui berita ini?')) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/admin/management/news/${newsID}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Berita berhasil disetujui!');
                    location.reload();
                } else {
                    alert('Gagal menyetujui berita: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyetujui berita: ' + error.message);
            });
        }

        function rejectNews(newsID) {
            if (!confirm('Apakah Anda yakin ingin menolak berita ini?')) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(`/admin/management/news/${newsID}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Berita berhasil ditolak!');
                    location.reload();
                } else {
                    alert('Gagal menolak berita: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menolak berita: ' + error.message);
            });
        }

            // ===== CREATE NEWS FUNCTIONS =====
        function openCreateNewsModal() {
            document.getElementById('createNewsModal').style.display = 'block';
            document.getElementById('createNewsForm').reset();
        }

        function closeCreateNewsModal() {
            document.getElementById('createNewsModal').style.display = 'none';
        }

        document.getElementById('confirmCreateBtn').addEventListener('click', function() {
            const formElement = document.getElementById('createNewsForm');
            const formData = new FormData(formElement);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const title = document.getElementById('createTitle').value;
            const content = document.getElementById('createContent').value;

            if (!title || !content) {
                alert('Judul dan isi berita harus diisi!');
                return;
            }

            // Tambahkan Content-Type header secara otomatis oleh browser untuk FormData
            fetch('/news', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Berita berhasil dibuat!');
                    closeCreateNewsModal();
                    location.reload(); // Reload untuk menampilkan berita baru
                } else {
                    alert('Gagal membuat berita: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat membuat berita: ' + (error.message || 'Unknown error'));
            });
        });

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