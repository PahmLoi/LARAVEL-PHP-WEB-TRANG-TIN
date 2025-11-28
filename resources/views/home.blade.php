@php use Illuminate\Support\Str; @endphp

<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>NewsPortal — Trang Tin Tức</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  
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

    /* Header */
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
    
    /* Auth Links Styling */
    .auth-links { display: flex; gap: 10px; align-items: center; margin-left: 10px; }
    .auth-links a { text-decoration:none; font-weight:600; color:var(--muted); font-size: 14px; }
    .auth-links a.register-btn { background:var(--accent); color:white; padding: 8px 12px; border-radius: 8px; }
    .auth-links a.register-btn:hover { background: #0d55d9; }
    .auth-links a.profile-link { color: var(--text); }
    .auth-links a.logout-link { color: var(--muted); font-size: 13px; }
    .auth-links form { margin: 0; }


    /* Hero */
    .hero{display:grid;grid-template-columns:2fr 1fr;gap:22px;padding:28px 0}
    .hero-card{background:var(--card);border-radius:var(--radius);overflow:hidden;box-shadow:0 6px 18px rgba(15,22,30,0.05);display:flex;flex-direction:column}
    .hero-card img{width:100%;height:350px;object-fit:cover;display:block; background-color: var(--surface);}
    .hero-body{padding:20px}
    .kicker{color:var(--accent-2);font-weight:700;font-size:13px}
    .hero-title{font-size:26px;margin:8px 0 12px;font-weight:800; color: var(--text); text-decoration: none;}
    .hero-card a:hover .hero-title { color: var(--accent); }
    .hero-excerpt{color:var(--muted);margin-bottom:12px}
    .meta{color:var(--muted);font-size:13px}

    .side-highlight{background:linear-gradient(180deg,var(--card), var(--bg));padding:18px;border-radius:var(--radius);min-height:200px}
    html[dark-mode="true"] .side-highlight { background: linear-gradient(180deg, var(--card), var(--surface)); }
    .side-highlight h4{margin:0 0 10px}
    .side-list{display:flex;flex-direction:column;gap:12px}
    .side-list a{display:flex;gap:12px;align-items:center;text-decoration:none;color:var(--text)}
    .side-list img{width:68px;height:48px;object-fit:cover;border-radius:8px; background-color: var(--surface);}
    .side-list a:hover strong { color: var(--accent); }

    /* Main layout */
    .layout{display:grid;grid-template-columns: 2fr 1fr;gap:24px;margin-top:18px}
    .cards{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
    .card{background:var(--card);border-radius:12px;overflow:hidden;box-shadow:0 6px 18px rgba(13,23,45,0.04);display:flex;flex-direction:column}
    .card a { text-decoration: none; color: inherit; display: flex; flex-direction: column; height: 100%;}
    .card img{width:100%;height:160px;object-fit:cover; background-color: var(--surface);}
    .card .card-body{padding:14px; flex-grow: 1;}
    .card .title{font-weight:700;margin:0 0 8px}
    .card a:hover .title { color: var(--accent); }
    .card .excerpt{color:var(--muted);font-size:14px}

    /* Sidebar */
    .sidebar{display:flex;flex-direction:column;gap:16px; position: sticky; top: 120px;}
    .widget{background:var(--surface);padding:18px;border-radius:12px}
    .widget h4{margin:0 0 12px}
    .categories{display:flex;flex-direction:column;gap:6px}
    .categories button{background:transparent;border:0;padding:8px;text-align:left;border-radius:10px;cursor:pointer;color:var(--muted);font-weight:600; font-size: 15px; font-family: inherit;}
    .categories button.active{background:linear-gradient(90deg, rgba(15,98,254,0.08), rgba(255,122,89,0.02));color:var(--text)}
    html[dark-mode="true"] .categories button.active { background: linear-gradient(90deg, rgba(15,98,254,0.15), rgba(255,122,89,0.05)); }
    .categories button:hover { background: var(--card); }

    .popular-list{display:flex;flex-direction:column;gap:10px}
    .popular-item{display:flex;gap:10px;align-items:center; text-decoration: none; color: var(--text)}
    .popular-item img{width:56px;height:40px;object-fit:cover;border-radius:8px; background-color: var(--surface);}
    .popular-item:hover strong { color: var(--accent); }

    /* Footer */
    footer{padding:28px 0;margin-top:40px;border-top:1px solid #e9edf3}
    html[dark-mode="true"] footer { border-top-color: #2a313c; }
    .footer-inner{display:flex;justify-content:space-between;gap:20px;align-items:center}

    /* Responsive */
    @media (max-width:1000px){
      .hero{grid-template-columns:1fr;}
      .hero-card img{height:260px}
      .layout{grid-template-columns:1fr}
      .sidebar { position: static; } /* Unstick sidebar on mobile */
      .search input{display:none}
      .hamburger{display:block;margin-left:auto; background: none; border: none; color: var(--text); font-size: 24px;}
      nav{display:none} /* Sẽ cần JS để bật/tắt */
    }

    @media (max-width:600px){
      .topbar{padding:12px}
      .container{padding:12px}
      .hero-card img{height:200px}
      .cards{grid-template-columns:1fr}
      .auth-links a.register-btn { display: none; } /* Ẩn nút đăng ký chữ trên mobile */
    }

    /* subtle hovers */
    .card:hover{transform:translateY(-6px);transition:all .2s ease}
    .card{transition:all .2s ease}
    .side-list a:hover{opacity:0.95}
  </style>
</head>
<body>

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
                    @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2)
                    <a href="{{ route('admin.dashboard') }}" class="profile-link" style="font-weight: 800; color: var(--accent-2);">
                        Admin Panel
                    </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="profile-link">
                        {{ Auth::user()->full_name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); this.closest('form').submit();"
                           class="logout-link">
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

<main class="container">

  @if(isset($articles) && $articles->count() > 0)
    
    @php
        $heroArticle = $articles->first();
        $sideArticles = $articles->skip(1)->take(2);
        $latestArticles = $articles->skip(3)->take(4); 
        $popularArticles = $articles->sortByDesc('view_count')->take(3);
    @endphp

    <section class="hero">
        <article class="hero-card">
            <a href="{{ route('articles.show', $heroArticle->slug) }}" style="text-decoration: none;">
                
                {{-- === SỬA LỖI ẢNH (BẮT ĐẦU) === --}}
                @if(!empty($heroArticle->featured_image_url))
                    <img src="{{ $heroArticle->featured_image_url }}" alt="{{ $heroArticle->title }}">
                @else
                    <img src="https://via.placeholder.com/800x450?text=Hero+Post" alt="{{ $heroArticle->title }}">
                @endif
                {{-- === SỬA LỖI ẢNH (KẾT THÚC) === --}}

                <div class="hero-body">
                    <div class="kicker">{{ $heroArticle->categories->first()->name ?? 'Tin Tức' }}</div>
                    <h2 class="hero-title">{{ $heroArticle->title }}</h2>
                    <p class="hero-excerpt">{{ $heroArticle->excerpt }}</p>
                    <div class="meta">
                        {{ $heroArticle->author->full_name ?? 'N/A' }} • {{ $heroArticle->published_at->format('d/m/Y') }}
                    </div>
                </div>
            </a>
        </article>

        <aside class="side-highlight" aria-label="Tin nổi bật">
            <h4>Tin nổi bật</h4>
            <div class="side-list">
                @foreach($sideArticles as $article)
                <a href="{{ route('articles.show', $article->slug) }}">
                    
                    {{-- === SỬA LỖI ẢNH (BẮT ĐẦU) === --}}
                    @if(!empty($article->featured_image_url))
                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}">
                    @else
                        <img src="https://via.placeholder.com/68x48?text=Thumb" alt="{{ $article->title }}">
                    @endif
                    {{-- === SỬA LỖI ẢNH (KẾT THÚC) === --}}

                    <div>
                        <strong>{{ $article->title }}</strong>
                        <div style="color:var(--muted);font-size:13px">{{ Str::limit($article->excerpt, 40) }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </aside>
    </section>

    <div class="layout">
        <section>
            <div style="display:flex;justify-content:space-between;align-items:end;margin-bottom:12px">
                <h3 style="margin:0">Mới nhất</h3>
                <div style="color:var(--muted);font-size:14px">Cập nhật hôm nay</div>
            </div>

            <div class="cards" id="articles">
                @foreach($latestArticles as $article)
                <article class="card" data-cat="{{ $article->categories->first()->slug ?? 'general' }}">
                    <a href="{{ route('articles.show', $article->slug) }}">
                        
                        {{-- === SỬA LỖI ẢNH (BẮT ĐẦU) === --}}
                        @if(!empty($article->featured_image_url))
                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}">
                        @else
                            <img src="https://via.placeholder.com/400x300?text=Article" alt="{{ $article->title }}">
                        @endif
                        {{-- === SỬA LỖI ẢNH (KẾT THÚC) === --}}
                        
                        <div class="card-body">
                            <div class="kicker">{{ $article->categories->first()->name ?? 'Tin Tức' }}</div>
                            <h4 class="title">{{ $article->title }}</h4>
                            <p class="excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                            <div class="meta">{{ $article->author->full_name ?? 'N/A' }} • {{ $article->published_at->format('d/m/Y') }}</div>
                        </div>
                    </a>
                </article>
                @endforeach
            </div>
        </section>

        <aside class="sidebar">
            <div class="widget">
                <h4>Chuyên mục</h4>
                <div class="categories" id="categories">
                    <button class="active" data-cat="all">Tất cả</button>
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
                    @foreach($popularArticles as $article)
                    <a class="popular-item" href="{{ route('articles.show', $article->slug) }}">
                        
                        {{-- === SỬA LỖI ẢNH (BẮT ĐẦU) === --}}
                        @if(!empty($article->featured_image_url))
                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}">
                        @else
                            <img src="https://via.placeholder.com/56x40?text=Pop" alt="{{ $article->title }}">
                        @endif
                        {{-- === SỬA LỖI ẢNH (KẾT THÚC) === --}}
                        
                        <div>
                            <strong>{{ $article->title }}</strong>
                            <div style="color:var(--muted);font-size:13px">{{ $article->published_at->format('d/m/Y') }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="widget">
                <h4>Theo dõi</h4>
                <div style="display:flex;gap:8px">
                    <a href="#" aria-label="facebook">FB</a>
                    <a href="#" aria-label="twitter">TW</a>
                    <a href="#" aria-label="youtube">YT</a>
                </div>
            </div>
        </aside>
    </div>

    <div style="margin-top: 28px;">
        {{ $articles->links() }}
    </div>

  @else
    <div style="text-align: center; padding: 50px 0;">
        <h2>Chưa có bài viết nào</h2>
        <p>Hiện tại chưa có bài viết nào được đăng. Vui lòng quay lại sau.</p>
    </div>
  @endif

  <footer>
    <div class="footer-inner">
      <div>© 2025 NewsPortal — Đã tích hợp Laravel</div>
      <div style="color:var(--muted)">Giao diện: Hiện đại • Nền sáng • Responsive</div>
    </div>
  </footer>
</main>

<script>
  const categoryButtons = document.querySelectorAll('#categories button');
  const articleCards = document.querySelectorAll('#articles .card');

  categoryButtons.forEach(btn => btn.addEventListener('click', ()=>{
    document.querySelector('#categories button.active').classList.remove('active');
    btn.classList.add('active');
    const cat = btn.dataset.cat;
    filterArticles(cat);
  }));

  function filterArticles(category){
    articleCards.forEach(card => {
      const matchesCat = (category === 'all') || (card.dataset.cat === category);
      card.style.display = (matchesCat) ? 'flex' : 'none'; 
    });
  }

  if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('dark-mode', 'true');
  }
</script>

</body>
</html>