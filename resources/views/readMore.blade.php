<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $news->title }} - TI Unpad News Hub</title>
    <link rel="stylesheet" href="{{ asset('css/admin/readMore.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    @include('partials.navigation')

    <main>
        <article class="article-box">
            <h2>{{ $news->title }}</h2>
            
            @if($news->image)
                <img src="{{ asset('images/' . $news->image) }}" alt="{{ $news->title }}">
            @else
                <img src="{{ asset('images/default-news.jpg') }}" alt="Gambar Berita Default">
            @endif
            
            <div class="news-content">
                {!! nl2br(e($news->konten)) !!}
            </div>

            <div class="author-box">
                <p><b>Dibuat oleh:</b> {{ $news->user->userName ?? 'Tidak Diketahui' }}</p>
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
            <div id="loginRequiredPopup" class="login-required-popup" style="display: none;">
                <div class="login-required-box">
                    <h3>Login Diperlukan</h3>
                    <p>Silakan login terlebih dahulu untuk dapat memberikan komentar pada berita ini.</p>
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
                    <p class="comment-user">{{ $comment->user->userName ?? 'Pengguna Tidak Diketahui' }}</p>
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
        // Check if user is logged in from Laravel
        const isUserLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

        // Login required popup functions
        function showLoginRequiredPopup() {
            document.getElementById('loginRequiredPopup').style.display = 'flex';
        }

        function closeLoginRequiredPopup() {
            document.getElementById('loginRequiredPopup').style.display = 'none';
        }

        function redirectToLogin() {
            const currentUrl = window.location.href;
            window.location.href = "{{ route('login', ['redirect' => '']) }}" + encodeURIComponent(currentUrl);
        }

        // Modified handler functions - CEK LOGIN SEBELUM KOMENTAR
        function handleLike(newsID) {
            if (!isUserLoggedIn) {
                showLoginRequiredPopup();
                return;
            }
            likePost(newsID);
        }

        function handleShare(newsID) {
            if (!isUserLoggedIn) {
                showLoginRequiredPopup();
                return;
            }
            sharePost(newsID);
        }

        function handleComment() {
            if (!isUserLoggedIn) {
                showLoginRequiredPopup();
                return;
            }
            openPopup();
        }

        // Like functionality
        function likePost(newsID) {
            const likeIcon = document.getElementById(`likeIcon-${newsID}`);
            const likeCountElement = document.getElementById(`likeCount-${newsID}`);
            let currentLikes = parseInt(likeCountElement.textContent);
            
            if (likeIcon.classList.contains('bi-heart')) {
                // Like action
                likeIcon.classList.remove('bi-heart');
                likeIcon.classList.add('bi-heart-fill');
                likeCountElement.textContent = currentLikes + 1;
                
                // Send AJAX request to server
                fetch(`/api/news/${newsID}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    // Rollback if error
                    likeIcon.classList.remove('bi-heart-fill');
                    likeIcon.classList.add('bi-heart');
                    likeCountElement.textContent = currentLikes;
                });
            } else {
                // Unlike action
                likeIcon.classList.remove('bi-heart-fill');
                likeIcon.classList.add('bi-heart');
                likeCountElement.textContent = currentLikes - 1;
                
                // Send AJAX request to server
                fetch(`/api/news/${newsID}/unlike`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    // Rollback if error
                    likeIcon.classList.remove('bi-heart');
                    likeIcon.classList.add('bi-heart-fill');
                    likeCountElement.textContent = currentLikes;
                });
            }
        }

        // Share functionality
        function sharePost(newsID) {
            const shareCountElement = document.getElementById(`shareCount-${newsID}`);
            let currentShares = parseInt(shareCountElement.textContent);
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
            
            // Send AJAX request to server
            fetch(`/api/news/${newsID}/share`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).catch(error => {
                console.error('Error:', error);
            });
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
            // Double check login status
            if (!isUserLoggedIn) {
                closePopup();
                showLoginRequiredPopup();
                return;
            }
            
            const commentText = document.getElementById('commentText').value.trim();
            
            if (!commentText) {
                alert('Komentar tidak boleh kosong');
                return;
            }

            try {
                const response = await fetch(`/user/news/${newsID}/comment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        content: commentText 
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert('Komentar berhasil dikirim!');
                    closePopup();
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    if (data.message && data.message.includes('login') || data.message && data.message.includes('authenticated')) {
            closePopup();
                        showLoginRequiredPopup();
                    } else {
                        alert('Error: ' + (data.message || 'Gagal mengirim komentar'));
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim komentar');
            }
        }

        // Login popup script
        document.getElementById('loginButton').addEventListener('click', function() {
            const popup = document.getElementById('loginPopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        });

        // Close popups when clicking outside
        document.addEventListener('click', function(event) {
            const loginWrapper = document.querySelector('.login-wrapper');
            const loginPopup = document.getElementById('loginPopup');
            
            if (!loginWrapper.contains(event.target)) {
                loginPopup.style.display = 'none';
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