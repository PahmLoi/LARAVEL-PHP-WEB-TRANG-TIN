@php use Illuminate\Support\Str; @endphp
<x-admin-layout title="Quản lý Bình luận">

    <div class="header">
      <div>
        <div class="title">Quản lý Bình luận</div>
        <div class="muted small">Duyệt, xóa và quản lý các bình luận</div>
      </div>
    </div>

    <div class="card">
        @if(session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(22,163,74,0.08); color: var(--success); border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <div class="muted small">Hiển thị <strong>{{ $comments->total() }}</strong> bình luận</div>
      </div>

      <table id="postsTable">
        <thead>
          <tr>
            <th style="width:20%">TÁC GIẢ</th>
            <th style="width:30%">NỘI DUNG</th>
            <th style="width:20%">BÀI VIẾT</th>
            <th style="width:12%">TRẠNG THÁI</th>
            <th style="width:18%">HÀNH ĐỘNG</th>
          </tr>
        </thead>
        <tbody>
          @forelse($comments as $comment)
            <tr>
              <td>
                <div class="row-title">{{ $comment->user->full_name ?? $comment->author_name }}</div>
                <div class="meta">{{ $comment->user_id ? 'User' : 'Guest' }}</div>
              </td>
              <td>{{ Str::limit($comment->content, 50) }}</td>
              <td>
                <a href="{{ route('articles.show', $comment->article->slug) }}" target="_blank" style="color: var(--accent); text-decoration: none;">
                    {{ Str::limit($comment->article->title, 30) }}
                </a>
              </td>
              <td>
                <span class="status {{ $comment->status == 'approved' ? 'published' : ($comment->status == 'pending' ? 'draft' : '') }}"
                      style="{{ $comment->status == 'pending' ? 'background: #fffbeb; color: #b45309;' : '' }}">
                  {{ $comment->status }}
                </span>
              </td>
              <td class="actions">
                {{-- Logic duyệt/hủy duyệt từ file cũ --}}
                @if($comment->status == 'pending' || $comment->status == 'spam')
                <form action="{{ route('admin.comments.update', $comment) }}" method="POST" class="inline-block">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="approved">
                    <button type="submit" class="edit" style="color: var(--success);">Duyệt</button>
                </form>
                @else
                <form action="{{ route('admin.comments.update', $comment) }}" method="POST" class="inline-block">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="pending">
                    <button type="submit" class="edit" style="color: #b45309;">Hủy duyệt</button>
                </form>
                @endif

                <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete">Xóa</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; padding: 20px;" class="muted">Không có bình luận nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top: 20px;">
        {{ $comments->links() }}
      </div>
    </div>

</x-admin-layout>