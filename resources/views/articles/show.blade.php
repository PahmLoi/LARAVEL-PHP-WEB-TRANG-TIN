@php use Illuminate\Support\Str; @endphp

<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  
  {{-- Lấy Tiêu đề và Mô tả từ CSDL (tốt cho SEO) --}}
  <title>{{ $article->seo->meta_title ?? $article->title }}</title>
  <meta name="description" content="{{ $article->seo->meta_description ?? $article->excerpt }}">

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  
  {{-- SAO CHÉP TOÀN BỘ STYLE TỪ HOME.BLADE.PHP --}}
  <style>
    :root{
      --bg:#ffffff;
      --surface:#f6f7fb;
      --card:#ffffff;
      --muted:#667085;
      --accent:#0f62fe; /* blue */
      --accent-2:#ff7a59; /* orange */
      --text:#0b1220;
      --radius:12px;
      --container:1200px;
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
      color-scheme: light;
    }
    html[dark-mode="true"] {
        --bg: #0b1220;
        --surface: #111927;
        --card: #1c2431;
        --muted: #8a93a6;
        --text: #f0f3f8;
        color-scheme: dark;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      background:var(--bg);
      color:var(--text);
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.5;
      font-size:15px;
    }
    .container{max-width:var(--container);margin:0 auto;padding:28px}

    /* === Header & Nav (Giữ nguyên từ home.blade.php) === */
    header{
      border-bottom:1px solid #e6e9ef;
      background:linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));
      position:sticky;top:0;z-index:50;backdrop-filter: blur(6px);
    }
    html[dark-mode="true"] header {
        background: linear-gradient(180deg, rgba(11,18,32,0.9), rgba(11,18,32,0.7));
        border-bottom: 1px solid #2a313c;
    }
    .topbar{display:flex;align-items:center;gap:20px;padding:16px 28px}
    .logo{font-weight:700;color:var(--accent);font-size:20px; text-decoration: none;}
    nav{display:flex;gap:14px;align-items:center;margin-left:8px}
    nav a{color:var(--muted);text-decoration:none;font-weight:600}
    nav a:hover{color:var(--accent)}
    .search{margin-left:auto;display:flex;align-items:center;gap:8px}
    .search input{padding:10px 12px;border-radius:999px;border:1px solid #e3e6ee;width:240px; background: var(--bg); color: var(--text)}
    html[dark-mode="true"] .search input { border-color: #3a414c; }
    .hamburger{display:none}
    .auth-links { display: flex; gap: 10px; align-items: center; margin-left: 10px; }
    .auth-links a { text-decoration:none; font-weight:600; color:var(--muted); font-size: 14px; }
    .auth-links a.register-btn { background:var(--accent); color:white; padding: 8px 12px; border-radius: 8px; }
    .auth-links a.register-btn:hover { background: #0d55d9; }
    .auth-links a.profile-link { color: var(--text); }
    .auth-links a.logout-link { color: var(--muted); font-size: 13px; }
    .auth-links form { margin: 0; }
    
    /* === Bố cục 2 cột (Giữ nguyên) === */
    .layout{display:grid;grid-template-columns: 2fr 1fr;gap:24px;margin-top:18px}
    
    /* === (MỚI) Định dạng nội dung bài viết === */
    .article-content {
        line-height: 1.7;
        font-size: 16px;
    }
    .article-content h1, .article-content h2, .article-content h3 {
        font-weight: 700;
        margin-top: 2em;
        margin-bottom: 1em;
        line-height: 1.3;
    }
    .article-content h2 { font-size: 1.75rem; }
    .article-content h3 { font-size: 1.4rem; }
    .article-content p { margin-bottom: 1.25em; }
    .article-content img {
        width: 100%;
        height: auto;
        border-radius: var(--radius);
        margin: 1.5em 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    .article-content blockquote {
        margin: 1.5em 0;
        padding: 1em 1.5em;
        border-left: 4px solid var(--accent);
        background: var(--surface);
        font-style: italic;
        font-size: 1.1rem;
        border-radius: 0 8px 8px 0;
    }
    .article-content ul { list-style: disc; padding-left: 1.5em; margin-bottom: 1.25em; }
    .article-meta {
        background: var(--surface);
        padding: 18px;
        border-radius: var(--radius);
        margin-top: 24px;
        margin-bottom: 24px;
        border: 1px solid #e9edf3;
    }
    html[dark-mode="true"] .article-meta { border-color: #2a313c; }
    .article-meta .author-avatar { width: 50px; height: 50px; border-radius: 50%; margin-right: 12px;}
    .article-meta .author-name { font-weight: 700; color: var(--text); }
    .article-meta .author-bio { font-size: 14px; color: var(--muted); }
    .article-tags a {
        display: inline-block;
        background: var(--surface);
        color: var(--muted);
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 13px;
        text-decoration: none;
        margin-right: 6px;
        margin-bottom: 6px;
    }
    .article-tags a:hover { background: var(--accent); color: white; }

    /* === (MỚI) Định dạng khu vực bình luận === */
    .comments-section {
        background: var(--card);
        padding: 24px;
        border-radius: var(--radius);
        box-shadow: 0 6px 18px rgba(13,23,45,0.04);
        margin-top: 24px;
    }
    .comment {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e9edf3;
    }
    html[dark-mode="true"] .comment { border-bottom-color: #2a313c; }
    .comment:last-child { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
    .comment-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--surface); flex-shrink: 0; }
    .comment-body { flex-grow: 1; }
    .comment-author { font-weight: 700; color: var(--text); }
    .comment-author .date { font-weight: 400; color: var(--muted); font-size: 13px; margin-left: 8px; }
    .comment-content { margin-top: 4px; }
    .comment-reply {
        margin-left: 52px; /* Thụt lề cho reply */
        border-left: 2px solid #e9edf3;
        padding-left: 16px;
        margin-top: 16px;
    }
    html[dark-mode="true"] .comment-reply { border-left-color: #2a313c; }
    
    /* Form Bình Luận */
    .comment-form textarea, .comment-form input[type="text"], .comment-form input[type="email"] {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #e3e6ee;
        background: var(--surface);
        color: var(--text);
        font-family: inherit;
        font-size: 15px;
        margin-bottom: 12px;
    }
    .comment-form .guest-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .comment-form button {
        background: var(--accent);
        color: white;
        border: 0;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }
    .comment-form button:hover { background: #0d55d9; }

    /* Sidebar (Giữ nguyên) */
    .sidebar{display:flex;flex-direction:column;gap:16px; position: sticky; top: 120px;}
    .widget{background:var(--surface);padding:18px;border-radius:12px}
    .widget h4{margin:0 0 12px}
    .popular-list{display:flex;flex-direction:column;gap:10px}
    .popular-item{display:flex;gap:10px;align-items:center; text-decoration: none; color: var(--text)}
    .popular-item img{width:56px;height:40px;object-fit:cover;border-radius:8px; background-color: var(--surface);}
    .popular-item:hover strong { color: var(--accent); }
    
    /* Responsive (Giữ nguyên) */
    @media (max-width:1000px){
      .layout{grid-template-columns:1fr}
      .sidebar { position: static; margin-top: 24px; }
      .search input{display:none}
      .hamburger{display:block;margin-left:auto; background: none; border: none; color: var(--text); font-size: 24px;}
      nav{display:none}
    }
    @media (max-width:600px){
      .topbar{padding:12px}
      .container{padding:12px}
      .comment-form .guest-inputs { grid-template-columns: 1fr; }
    }
    footer{padding:28px 0;margin-top:40px;border-top:1px solid #e9edf3}
    html[dark-mode="true"] footer { border-top-color: #2a313c; }
    .footer-inner{display:flex;justify-content:space-between;gap:20px;align-items:center}
  </style>
</head>
<body>

{{-- === HEADER (Giống hệt home.blade.php) === --}}
<header>
  <div class="topbar container">
    <a href="{{ route('home') }}" class="logo">NewsPortal</a>
    <nav>
        @if(isset($categories) && $categories->count() > 0)
            @foreach($categories->take(4) as $category)
                <a href="#">{{ $category->name }}</a>
            @endforeach
        @endif
    </nav>
    <div class="search">
        <form action="{{ route('search') }}" method="GET" style="margin: 0;">
            <input id="search" name="query" placeholder="Tìm kiếm bài viết..." />
        </form>
        <div class="auth-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('profile.edit') }}" class="profile-link">{{ Auth::user()->full_name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="logout-link">
                            Đăng xuất
                        </a>
                    </form>
                @else
                    <a href="{{ route('login') }}">Đăng nhập</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="register-btn">Đăng ký</a>
                    @endif
                @endauth
            @endif
        </div>
        <button class="hamburger" aria-label="menu">☰</button>
    </div>
  </div>
</header>

{{-- === NỘI DUNG CHÍNH (Đã thay đổi) === --}}
<main class="container">
  <div class="layout">
    
    <section>
        <article class="article-wrapper">
            
            <div class="mb-4">
                <div class="kicker">{{ $article->categories->first()->name ?? 'Tin Tức' }}</div>
                <h1 class="hero-title" style="font-size: 2.5rem; margin-top: 8px;">{{ $article->title }}</h1>
                <p class="hero-excerpt" style="font-size: 1.25rem;">{{ $article->excerpt }}</p>
                <div class="meta">
                    <strong>{{ $article->author->full_name ?? 'N/A' }}</strong> • {{ $article->published_at->format('d/m/Y H:i') }}
                </div>
            </div>

            @if(!empty($article->featured_image_url))
                <img src="{{ asset($article->featured_image_url) }}" alt="{{ $article->title }}" style="width: 100%; height: auto; border-radius: var(--radius); margin-bottom: 24px;">
            @endif

            <div class="article-content">
                {{-- 
                  LƯU Ý QUAN TRỌNG: 
                  Dùng {!! !!} để render HTML từ CSDL (ví dụ: trình soạn thảo văn bản).
                  Hãy chắc chắn bạn đã lọc/làm sạch (sanitize) dữ liệu HTML khi lưu vào CSDL
                  để tránh bị tấn công XSS.
                --}}
                {{-- {!! nl2br(e($article->content)) !!} --}}
                {{-- Tạm thời dùng nl2br(e()) để an toàn và giữ ngắt dòng --}}
                
                {{-- Ví dụ nếu content là HTML an toàn: --}}
                {!! $article->content !!}  
            </div>

            @if($article->tags->isNotEmpty())
            <div class="article-tags" style="margin-top: 24px;">
                <strong>Tags:</strong>
                @foreach($article->tags as $tag)
                    <a href="#">{{ $tag->name }}</a>
                @endforeach
            </div>
            @endif

            <div class="article-meta">
                <div style="display: flex; align-items: center;">
                    <img class="author-avatar" src="https://ui-avatars.com/api/?name={{ urlencode($article->author->full_name ?? 'A') }}&background=e3e6ee&color=0b1220" alt="avatar">
                    <div>
                        <div class="author-name">{{ $article->author->full_name ?? 'Tác giả' }}</div>
                        <div class="author-bio">{{ $article->author->bio ?? 'Không có tiểu sử.' }}</div>
                    </div>
                </div>
            </div>

        </article>

        <div class="comments-section">
            <h3 style="margin: 0 0 20px 0; font-size: 1.5rem; font-weight: 700;">
                Bình luận ({{ $article->comments->count() }})
            </h3>
            
            <form class="comment-form" action="{{ route('comments.store', $article->article_id) }}" method="POST">
                @csrf
                <p>Bình luận của bạn sẽ được kiểm duyệt trước khi hiển thị.</p>
                
                @guest
                <div class="guest-inputs">
                    <input type="text" name="author_name" placeholder="Tên của bạn *" value="{{ old('author_name') }}" required>
                    <input type="email" name="author_email" placeholder="Email của bạn *" value="{{ old('author_email') }}" required>
                </div>
                @endguest
                
                <textarea name="content" rows="4" placeholder="Viết bình luận của bạn... *" required>{{ old('content') }}</textarea>
                <button type="submit">Gửi bình luận</button>
                
                @if(session('success_message'))
                    <div style="color: green; margin-top: 10px;">{{ session('success_message') }}</div>
                @endif
                @if ($errors->any())
                    <div style="color: red; margin-top: 10px;">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
            </form>

            <hr style="border: 0; border-top: 1px solid #e9edf3; margin: 24px 0;">
            
            <div class="comment-list">
                @forelse($article->comments as $comment)
                    <div class="comment-container">
                        <div class="comment">
                            <img class="comment-avatar" src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->full_name ?? $comment->author_name) }}&background=e3e6ee&color=0b1220" alt="avatar">
                            <div class="comment-body">
                                <div class="comment-author">
                                    {{ $comment->user->full_name ?? $comment->author_name }}
                                    <span class="date">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="comment-content">
                                    {{ $comment->content }}
                                </div>
                            </div>
                        </div>
                        
                        @if($comment->replies->isNotEmpty())
                            @foreach($comment->replies as $reply)
                            <div class="comment-reply">
                                <div class="comment">
                                    <img class="comment-avatar" src="https://ui-avatars.com/api/?name={{ urlencode($reply->user->full_name ?? $reply->author_name) }}&background=e3e6ee&color=0b1220" alt="avatar">
                                    <div class="comment-body">
                                        <div class="comment-author">
                                            {{ $reply->user->full_name ?? $reply->author_name }}
                                            <span class="date">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="comment-content">
                                            {{ $reply->content }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                @empty
                    <p style="color: var(--muted); text-align: center;">Chưa có bình luận nào. Hãy là người đầu tiên!</p>
                @endforelse
            </div>
        </div>

    </section>

    <aside class="sidebar">
        <div class="widget">
            <h4>Chuyên mục</h4>
            <div class="categories" id="categories">
                @if(isset($categories) && $categories->count() > 0)
                    @foreach($categories as $category)
                        <button data-cat="{{ $category->slug }}">{{ $category->name }}</button>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="widget">
            <h4>Đọc nhiều</h4>
            <div class="popular-list">
                {{-- 
                  Sử dụng $popularArticles mà chúng ta đã tải trong Controller.
                  Nếu không tải, bạn có thể dùng $article->author->articles->take(3)
                  để lấy các bài khác của cùng tác giả.
                --}}
                @if(isset($popularArticles))
                    @foreach($popularArticles as $popArticle)
                    <a class="popular-item" href="{{ route('articles.show', $popArticle->slug) }}">
                        @if(!empty($popArticle->featured_image_url))
                            <img src="{{ asset($popArticle->featured_image_url) }}" alt="{{ $popArticle->title }}">
                        @else
                            <img src="https://via.placeholder.com/56x40?text=Pop" alt="{{ $popArticle->title }}">
                        @endif
                        <div>
                            <strong>{{ $popArticle->title }}</strong>
                            <div style="color:var(--muted);font-size:13px">{{ $popArticle->published_at->format('d/m/Y') }}</div>
                        </div>
                    </a>
                    @endforeach
                @endif
            </div>
        </div>
    </aside>
    
  </div>
</main>

{{-- === FOOTER (Giống hệt home.blade.php) === --}}
<footer>
  <div class="footer-inner">
    <div>© 2025 NewsPortal — Đã tích hợp Laravel</div>
    <div style="color:var(--muted)">Giao diện: Hiện đại • Nền sáng • Responsive</div>
  </div>
</footer>

<script>
  // Script cho dark mode (giữ nguyên)
  if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('dark-mode', 'true');
  }
</script>

</body>
</html>