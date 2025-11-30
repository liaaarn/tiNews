<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - TI Unpad News Hub</title>
    <link rel="stylesheet" href="{{ asset('css/admin/readMore.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <header>
        <h1>TI Unpad News Hub</h1>
        <nav>
            <ul>
                <li><a href="{{ url('admin/news') }}" class="active">NEWS</a></li>
                <li><a href="{{ url('admin/search') }}">SEARCH</a></li>
                <li class="manage-wrapper">
                    <a class="manage-button" id="manageButton">MANAGEMENT</a>
                    <div class="manage-popup" id="managePopup">
                        <a href="{{ url('admin/management/user') }}">User</a>
                        <a href="{{ url('admin/management/news') }}">News</a>
                        <a href="{{ url('admin/management/comments') }}">Comments</a>
                    </div>
                </li>
                <li><a href="{{ url('admin/account') }}" class="account">ACCOUNT</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <article class="article-box">
            <h2>{{ $news->title }}</h2>
            
            @if($news->image)
                <img src="{{ asset('images/' . $news->image) }}" alt="{{ $news->title }}">
            @else
                <img src="{{ asset('images/default-news.jpg') }}" alt="Default News Image">
            @endif
            
            <div class="news-content">
                {!! nl2br(e($news->konten)) !!}
            </div>

            <div class="author-box">
                <p><b>Dibuat oleh:</b> {{ $news->user->userName ?? 'Unknown' }}</p>
                <p><b>Tanggal:</b> {{ \Carbon\Carbon::parse($news->postDate)->format('d F Y H:i') }}</p>
            </div>

            <div class="social-icons">
                <!-- LIKE BUTTON -->
                <div class="icon-wrapper" onclick="handleLike({{ $news->newsID }})">
                    <i id="likeIcon-{{ $news->newsID }}" class="bi bi-heart"></i>
                    <div id="likeCount-{{ $news->newsID }}" class="count">{{ $news->likes }}</div>
                </div>
                
                <!-- SHARE BUTTON -->
                <div class="icon-wrapper" onclick="handleShare({{ $news->newsID }})">
                    <i class="bi bi-share"></i>
                    <div id="shareCount-{{ $news->newsID }}" class="count">{{ $news->share }}</div>
                </div>
                
                <!-- COMMENT BUTTON -->
                <div class="icon-wrapper" onclick="handleComment()">
                    <i class="bi bi-chat"></i>
                    <div id="commentCount" class="count">
                        {{ $news->active_comments_count ?? $news->comments->where('status', 'active')->count() }}
                    </div>
                </div>
            </div>

            <!-- LOGIN REQUIRED POPUP -->
            <div id="loginRequiredPopup" class="login-required-popup">
                <div class="login-required-box">
                    <h3>Login Diperlukan</h3>
                    <p>Silakan login terlebih dahulu untuk dapat memberikan komentar, suka, atau share pada berita ini.</p>
                    <div class="login-required-actions">
                        <button class="cancel" onclick="closeLoginRequiredPopup()">Nanti Saja</button>
                        <button class="login" onclick="redirectToLogin()">Login Sekarang</button>
                    </div>
                </div>
            </div>

            <!-- COMMENT POPUP -->
            <div id="commentPopup" class="popup-overlay">
                <div class="popup-box">
                    <h3>Tambahkan Komentarmu</h3>
                    <textarea id="commentText" placeholder="Tulis komentar kamu..."></textarea>
                    <div class="popup-actions">
                        <button onclick="closePopup()">Batal</button>
                        <button class="submit" onclick="submitComment({{ $news->newsID }})">Kirim</button>
                    </div>
                </div>
            </div>
        </article>

        <!-- COMMENT LIST -->
        <div class="comment-list">
            <h3>Komentar ({{ $news->active_comments_count ?? $news->comments->where('status', 'active')->count() }})</h3>
            @php
                $activeComments = $news->comments->where('status', 'active');
            @endphp
            @if($activeComments->count() > 0)
                @foreach($activeComments as $comment)
                <div class="comment-item">
                    <p class="comment-user">{{ $comment->user->userName ?? 'Unknown User' }}</p>
                    <p class="comment-content">{{ $comment->content }}</p>
                    <p class="comment-date">{{ \Carbon\Carbon::parse($comment->date)->format('d F Y H:i') }}</p>
                </div>
                @endforeach
            @else
                <div class="no-comments">
                    <p>Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            @endif
        </div>
    </main>

    <footer>@tiunpadnewshub@gmail.unpad.ac.id</footer>

    <script>
        // Track like state for each news item - INISIALISASI DENGAN NILAI AWAL
        const likeStates = {
            {{ $news->newsID }}: false // Default false karena belum di-like
        };

        // Check if user is logged in - UNTUK ADMIN SELALU TRUE
        function isUserLoggedIn() {
            return true;
        }

        // Login required popup functions
        function showLoginRequiredPopup() {
            document.getElementById('loginRequiredPopup').style.display = 'flex';
        }

        function closeLoginRequiredPopup() {
            document.getElementById('loginRequiredPopup').style.display = 'none';
        }

        function redirectToLogin() {
            window.location.href = "{{ url('/admin/login') }}";
        }

        // Modified handler functions - UNTUK ADMIN TIDAK BUTUH LOGIN REQUIRED
        function handleLike(newsID) {
            likePost(newsID);
        }

        function handleShare(newsID) {
            sharePost(newsID);
        }

        function handleComment() {
            openPopup();
        }

        async function likePost(newsID) {
            const likeIcon = document.getElementById(`likeIcon-${newsID}`);
            const likeCountElement = document.getElementById(`likeCount-${newsID}`);
            const currentLikes = parseInt(likeCountElement.textContent);
            
            // Tentukan aksi berdasarkan state saat ini
            const isCurrentlyLiked = likeIcon.classList.contains('bi-heart-fill');
            const endpoint = isCurrentlyLiked ? 'unlike' : 'like';
            const url = `/admin/news/${newsID}/${endpoint}`;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    // Update UI berdasarkan response dari server
                    if (endpoint === 'like') {
                        likeIcon.classList.remove('bi-heart');
                        likeIcon.classList.add('bi-heart-fill');
                        likeCountElement.textContent = currentLikes + 1;
                    } else {
                        likeIcon.classList.remove('bi-heart-fill');
                        likeIcon.classList.add('bi-heart');
                        likeCountElement.textContent = currentLikes - 1;
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        // Share functionality
        async function sharePost(newsID) {
            const shareCountElement = document.getElementById(`shareCount-${newsID}`);
            const currentShares = parseInt(shareCountElement.textContent);
            
            try {
                const response = await fetch(`/admin/news/${newsID}/share`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    shareCountElement.textContent = currentShares + 1;
                    
                    // Share URL
                    if (navigator.share) {
                        navigator.share({
                            title: '{{ $news->title }}',
                            text: 'Baca berita lengkap: {{ $news->title }}',
                            url: window.location.href
                        });
                    } else {
                        // Fallback
                        navigator.clipboard.writeText(window.location.href);
                        alert('Link berita telah disalin ke clipboard!');
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        // Comment popup functions
        function openPopup() {
            document.getElementById('commentPopup').style.display = 'flex';
        }

        function closePopup() {
            document.getElementById('commentPopup').style.display = 'none';
            document.getElementById('commentText').value = '';
        }

        async function submitComment(newsID) {
            const commentText = document.getElementById('commentText').value.trim();
            
            if (!commentText) {
                alert('Komentar tidak boleh kosong');
                return;
            }

            try {
                const response = await fetch(`/admin/news/${newsID}/comment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ content: commentText })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('Komentar berhasil dikirim!');
                    location.reload(); // Reload page to show new comment
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            }
        }

        // ===== MANAGEMENT POPUP SCRIPT =====
        document.getElementById('manageButton').addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation(); // PENTING: Hentikan propagasi event
            const popup = document.getElementById('managePopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        });

        // ===== CLOSE ALL POPUPS WHEN CLICKING OUTSIDE =====
        document.addEventListener('click', function(event) {
            // Handle manage popup
            const manageWrapper = document.querySelector('.manage-wrapper');
            const managePopup = document.getElementById('managePopup');
            
            if (manageWrapper && !manageWrapper.contains(event.target)) {
                managePopup.style.display = 'none';
            }
            
            // Close comment popup when clicking outside
            const commentPopup = document.getElementById('commentPopup');
            if (event.target === commentPopup) {
                closePopup();
            }
            
            // Close login required popup when clicking outside
            const loginRequiredPopup = document.getElementById('loginRequiredPopup');
            if (event.target === loginRequiredPopup) {
                closeLoginRequiredPopup();
            }
        });
    </script>
</body>
</html>