<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Comments Management</title>
    <link rel="stylesheet" href="{{ asset('css/admin/management/manageComments.css') }}" />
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
                <li><a href="{{ url('admin/account') }}">ACCOUNT</a>
            </li>
            </ul>
        </nav>
    </header>

    <section class="table-section">
        <h4>Management Comments</h4>
        <table>
            <thead>
                <tr>
                    <th>Comment ID</th>
                    <th>News ID</th>
                    <th>User ID</th>
                    <th>Date</th>
                    <th>Content</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody>
                @foreach($comments as $comment)
                <tr id="comment-row-{{ $comment->commentID }}">
                    <td>{{ $comment->commentID }}</td>
                    <td>{{ $comment->newsID }}</td>
                    <td>{{ $comment->userID }}</td>
                    <td>{{ \Carbon\Carbon::parse($comment->date)->format('d-m-Y') }}</td>
                    <td>{{ $comment->content }}</td>
                    <td>
                        <div class="status-dropdown">
                            <button class="status-btn status-{{ $comment->status }}" onclick="toggleDropdown({{ $comment->commentID }})">
                                {{ ucfirst($comment->status) }}
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" id="dropdown-{{ $comment->commentID }}">
                                <button class="dropdown-item" onclick="changeStatus({{ $comment->commentID }}, 'active', '{{ $comment->content }}')">
                                    <span class="status-dot status-active"></span>
                                    Active
                                </button>
                                <button class="dropdown-item" onclick="changeStatus({{ $comment->commentID }}, 'hidden', '{{ $comment->content }}')">
                                    <span class="status-dot status-hidden"></span>
                                    Hidden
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
                @endforeach
            </tbody>
        </table>
    </section>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Konfirmasi Hapus Comment</h5>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin untuk menghapus comment:</p>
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
                <p>Apakah Anda yakin ingin mengubah status comment:</p>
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
                    alert('Comment berhasil dihapus!');
                } else {
                    alert('Gagal menghapus comment: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus comment: ' + error.message);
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
            document.getElementById('statusNewStatus').textContent = status;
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
                        statusBtn.innerHTML = `${ucfirst(newStatus)} <i class="bi bi-chevron-down"></i>`;
                    }
                    alert('Status comment berhasil diubah!');
                } else {
                    alert('Gagal mengubah status comment: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengubah status comment: ' + error.message);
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

    
</body>
</html>