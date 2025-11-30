<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>News Management</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageNews.css') }}" />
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Management News</h4>
            <button class="btn" onclick="openCreateNewsModal()" style="background-color: #045B6C; color: white;"><i class="bi bi-plus-circle"></i> Buat Berita Baru</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>News ID</th>
                    <th>User ID</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Post Date</th>
                    <th>Likes</th>
                    <th>Share</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach($news as $item)
                <tr id="news-row-{{ $item->newsID }}">
                    <td>{{ $item->newsID }}</td>
                    <td>{{ $item->userID }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ Str::limit($item->konten, 50) }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->postDate)->format('d-m-Y') }}</td>
                    <td>{{ $item->likes }}</td>
                    <td>{{ $item->share }}</td>
                    <td class="table-action">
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
                @endforeach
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
                <h5>Konfirmasi Hapus News</h5>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin untuk menghapus news <strong id="deleteNewsTitle"></strong> (ID: <strong id="deleteNewsID"></strong>)?</p>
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
                <h5>Edit News</h5>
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
                    
                    alert('News berhasil diupdate!');
                    closeEditModal();
                } else {
                    alert('Gagal update news: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat update news: ' + error.message);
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
                    alert('News berhasil dihapus!');
                } else {
                    alert('Gagal menghapus news: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus news: ' + error.message);
            })
            .finally(() => {
                closeDeleteModal();
            });
        });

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
</body>
</html>