<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $news->title }} - TI Unpad News Hub</title>
    <link rel="stylesheet" href="{{ asset('css/user/readMore.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        .social-icons {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        
        .icon-wrapper {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }
        
        .icon-wrapper:hover {
            background-color: #f5f5f5;
        }
        
        .icon-wrapper i {
            font-size: 20px;
            transition: all 0.3s ease;
        }
        
        .bi-heart {
            color: #000;
        }
        
        .bi-heart-fill {
            color: #dc3545;
        }
        
        .count {
            font-size: 14px;
            font-weight: bold;
            color: #666;
        }
        
        .popup-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .popup-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }
        
        .popup-box textarea {
            width: 100%;
            height: 100px;
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
        }
        
        .popup-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .popup-actions button {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .popup-actions .submit {
            background: #045B6C;
            color: white;
        }
        
        .comment-list {
            margin-top: 30px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
            width: 100%; 
            max-width: 300px; 
        }
        
        .comment-list h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.5rem;
            border-bottom: 2px solid #045B6C;
            padding-bottom: 10px;
        }
        
        .comment-item {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid #045B6C;
        }
        
        .comment-user {
            font-weight: bold;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 1.0rem;
            opacity: 0.8;
        }
        
        .comment-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 10px;
            font-size: 1rem;
            padding: 10px 0;
        }
        
        .comment-date {
            font-size: 0.85rem;
            color: #7f8c8d;
            text-align: right;
        }

        .no-comments {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 30px;
            background: white;
            border-radius: 8px;
            border: 2px dashed #ddd;
        }

        .news-content {
            line-height: 1.8;
            font-size: 16px;
            text-align: justify;
        }

        .news-content p {
            margin-bottom: 20px;
        }

        .article-box img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 20px auto;
            border-radius: 10px;
        }

        .alert-message {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            z-index: 2000;
            display: none;
            animation: slideIn 0.3s ease-in-out;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .alert-success {
            background: #28a745;
            color: white;
        }

        .alert-error {
            background: #dc3545;
            color: white;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>TI Unpad News Hub</h1>
        <nav>
            <ul>
                <li><a href="{{ url('user/news') }}" class="active">NEWS</a></li>
                <li><a href="{{ url('user/search') }}">SEARCH</a></li>
                <li><a href="{{ url('user/account') }}">ACCOUNT</a></li>
                <li><a href="{{ url('user/contactUs') }}">CONTACT US</a></li>
            </ul>
        </nav>
    </header>

    <!-- Alert Message -->
    <div id="alertMessage" class="alert-message"></div>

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

            <!-- COMMENT POPUP -->
            <div id="commentPopup" class="popup-overlay">
                <div class="popup-box">
                    <h3>Tambahkan Komentarmu</h3>
                    <textarea id="commentText" placeholder="Tulis komentar kamu..." maxlength="1000"></textarea>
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
                $activeComments = $news->comments->where('status', 'active')->sortByDesc('date');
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
        const csrfToken = '{{ csrf_token() }}';

        function showAlert(message, type = 'success') {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.textContent = message;
            alertDiv.className = `alert-message alert-${type}`;
            alertDiv.style.display = 'block';
            
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 3000);
        }

        async function handleLike(newsID) {
            const likeIcon = document.getElementById(`likeIcon-${newsID}`);
            const likeCountElement = document.getElementById(`likeCount-${newsID}`);
            
            const isCurrentlyLiked = likeIcon.classList.contains('bi-heart-fill');
            const endpoint = isCurrentlyLiked ? 'unlike' : 'like';
            const url = `/user/news/${newsID}/${endpoint}`;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    likeCountElement.textContent = data.likes;
                    
                    if (endpoint === 'like') {
                        likeIcon.classList.remove('bi-heart');
                        likeIcon.classList.add('bi-heart-fill');
                        showAlert('Berita berhasil disukai!', 'success');
                    } else {
                        likeIcon.classList.remove('bi-heart-fill');
                        likeIcon.classList.add('bi-heart');
                        showAlert('Like berhasil dibatalkan', 'success');
                    }
                } else {
                    showAlert('Error: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        async function handleShare(newsID) {
            const shareCountElement = document.getElementById(`shareCount-${newsID}`);
            
            try {
                const response = await fetch(`/user/news/${newsID}/share`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    shareCountElement.textContent = data.shares;
                    
                    if (navigator.share) {
                        try {
                            await navigator.share({
                                title: '{{ $news->title }}',
                                text: 'Baca berita lengkap: {{ $news->title }}',
                                url: window.location.href
                            });
                            showAlert('Berita berhasil dibagikan!', 'success');
                        } catch (shareError) {
                            if (shareError.name !== 'AbortError') {
                                fallbackShare();
                            }
                        }
                    } else {
                        fallbackShare();
                    }
                } else {
                    showAlert('Error: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        function fallbackShare() {
            navigator.clipboard.writeText(window.location.href)
                .then(() => {
                    showAlert('Link berita telah disalin ke clipboard!', 'success');
                })
                .catch(() => {
                    showAlert('Gagal menyalin link', 'error');
                });
        }

        function handleComment() {
            openPopup();
        }

        function openPopup() {
            document.getElementById('commentPopup').style.display = 'flex';
            document.getElementById('commentText').focus();
        }

        function closePopup() {
            document.getElementById('commentPopup').style.display = 'none';
            document.getElementById('commentText').value = '';
        }

        async function submitComment(newsID) {
            const commentText = document.getElementById('commentText').value.trim();
            
            if (!commentText) {
                showAlert('Komentar tidak boleh kosong', 'error');
                return;
            }

            if (commentText.length > 1000) {
                showAlert('Komentar terlalu panjang (maksimal 1000 karakter)', 'error');
                return;
            }

            try {
                const response = await fetch(`/user/news/${newsID}/comment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        content: commentText 
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Komentar berhasil dikirim!', 'success');
                    closePopup();
                    
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('Error: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        document.addEventListener('click', function(event) {
            const commentPopup = document.getElementById('commentPopup');
            if (event.target === commentPopup) {
                closePopup();
            }
        });

        document.getElementById('commentText')?.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter') {
                submitComment({{ $news->newsID }});
            }
        });
    </script>
</body>
</html>