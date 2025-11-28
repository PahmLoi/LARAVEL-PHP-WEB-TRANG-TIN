<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>NewsPortal — {{ $title }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-modern.css') }}">
</head>
<body>

<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><img src="https://images.unsplash.com/photo-1545239351-1141bd82e8a6?auto=format&fit=crop&w=80&q=60" alt="logo"> NewsPortal</div>

    <nav class="nav" role="navigation">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="icon">🏠</span> Dashboard</a>
    <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}"><span class="icon">📰</span> Bài viết</a>
    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span class="icon">📚</span> Chuyên mục</a>
    <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}"><span class="icon">💬</span> Bình luận</a>

    {{-- Khu vực chỉ Super Admin (role_id == 1) mới thấy --}}
    @if(Auth::user()->role_id == 1)
        <div class="divider"></div>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span class="icon">👥</span> Người dùng</a>
        <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><span class="icon">⚙️</span> Cấu hình</a>
    @endif
</nav>

{{-- Thêm CSS này ngay bên dưới thẻ </nav> để các thẻ <a> mới trông giống <button> cũ --}}
<style>
    .nav a {display:flex;gap:12px;align-items:center;padding:10px;border-radius:10px;border:0;background:transparent;color:var(--muted);font-weight:600;cursor:pointer; text-decoration: none;}
    .nav a.active {background:linear-gradient(90deg, rgba(15,98,254,0.08), rgba(15,98,254,0.02));color:var(--accent)}
    .nav a .icon {width:18px;text-align:center}
</style>

    <div style="margin-top:auto;font-size:13px;color:var(--muted);padding-top:12px">Phiên bản 1.0 • © 2025</div>
  </aside>

  <main class="main">
    {{ $slot }}
</main>
</div>

<!-- Modal (new/edit) -->
<div id="modal" style="display:none" aria-hidden="true">
  <div class="modal-backdrop">
    <div class="modal">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
        <div style="font-weight:800">Tạo / Chỉnh sửa Bài viết</div>
        <button id="closeModal" style="background:transparent;border:0;font-weight:700;cursor:pointer">✕</button>
      </div>

      <div class="form-row">
        <input id="title" placeholder="Tiêu đề bài viết" />
        <select id="category"><option value="tech">Công nghệ</option><option value="news">Thời sự</option><option value="sport">Thể thao</option></select>
      </div>

      <div style="margin-bottom:12px"><input id="author" placeholder="Tác giả" /></div>
      <div style="margin-bottom:12px"><textarea id="excerpt" placeholder="Mô tả ngắn"></textarea></div>

      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button class="btn ghost" id="saveDraft">Lưu nháp</button>
        <button class="btn" id="publish">Đăng bài</button>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/admin-modern.js') }}"></script>

</body>
</html>
