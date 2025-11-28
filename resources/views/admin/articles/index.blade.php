@php use Illuminate\Support\Str; @endphp
<x-admin-layout title="Quản lý Bài viết">

    <div class="header">
      <div>
        <div class="title">Quản lý Bài viết</div>
        <div class="muted small">Xem, tạo, chỉnh sửa và quản lý tất cả bài viết</div>
      </div>
      <div class="header-right">
        {{-- Nút này lấy từ file cũ của bạn --}}
        <a href="{{ route('admin.articles.create') }}" class="btn">➕ Viết bài mới</a>
      </div>
    </div>

    <div class="controls">
      <div class="search card" style="flex:1">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 21L15 15" stroke="#9AA4B2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="11" cy="11" r="6" stroke="#9AA4B2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <input id="q" placeholder="Tìm kiếm..." />
      </div>
    </div>

    <div class="card">
        {{-- Hiển thị thông báo (từ file cũ) --}}
        @if(session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(22,163,74,0.08); color: var(--success); border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <div class="muted small">Hiển thị <strong>{{ $articles->total() }}</strong> bài viết</div>
      </div>

      <table id="postsTable">
        <thead>
          <tr>
            <th style="width:42%">TIÊU ĐỀ</th>
            <th style="width:18%">TÁC GIẢ</th>
            <th style="width:14%">CHUYÊN MỤC</th>
            <th style="width:12%">TRẠNG THÁI</th>
            <th style="width:14%">HÀNH ĐỘNG</th>
          </tr>
        </thead>
        <tbody>
          {{-- Dùng Blade loop từ file cũ --}}
          @forelse($articles as $article)
            <tr>
              <td>
                <div class="row-title">{{ Str::limit($article->title, 60) }}</div>
                <div class="meta">ID: {{ $article->article_id }} | {{ $article->published_at ? $article->published_at->format('d/m/Y') : '' }}</div>
              </td>
              <td>{{ $article->author->full_name }}</td>
              <td>{{ $article->categories->first()->name ?? 'N/A' }}</td>
              <td>
                <span class="status {{ $article->status == 'published' ? 'published' : ($article->status == 'draft' ? 'draft' : '') }}">
                  {{ $article->status }}
                </span>
              </td>
              <td class="actions">
                <a href="{{ route('admin.articles.edit', $article) }}" class="edit">Sửa</a>
                {{-- Giữ nguyên form Xóa từ file cũ --}}
                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài này?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete">Xóa</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; padding: 20px;" class="muted">Không có bài viết nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top: 20px;">
        {{ $articles->links() }}
      </div>
    </div>

</x-admin-layout>