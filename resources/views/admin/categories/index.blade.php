<x-admin-layout title="Quản lý Chuyên mục">

    <div class="header">
      <div>
        <div class="title">Quản lý Chuyên mục</div>
        <div class="muted small">Tạo và chỉnh sửa các chuyên mục cho bài viết</div>
      </div>
      <div class="header-right">
        <a href="{{ route('admin.categories.create') }}" class="btn">➕ Tạo chuyên mục</a>
      </div>
    </div>

    <div class="card">
        @if(session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(22,163,74,0.08); color: var(--success); border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(239,68,68,0.06); color: var(--danger); border-radius: 8px;">
                {{ session('error') }}
            </div>
        @endif

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <div class="muted small">Hiển thị <strong>{{ $categories->total() }}</strong> chuyên mục</div>
      </div>

      <table id="postsTable">
        <thead>
          <tr>
            <th style="width:35%">TÊN CHUYÊN MỤC</th>
            <th style="width:30%">SLUG</th>
            <th style="width:20%">CHUYÊN MỤC CHA</th>
            <th style="width:15%">HÀNH ĐỘNG</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $category)
            <tr>
              <td>
                <div class="row-title">{{ $category->name }}</div>
                <div class="meta">ID: {{ $category->category_id }}</div>
              </td>
              <td>{{ $category->slug }}</td>
              <td>{{ $category->parent->name ?? 'N/A' }}</td>
              <td class="actions">
                <a href="{{ route('admin.categories.edit', $category) }}" class="edit">Sửa</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete">Xóa</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align: center; padding: 20px;" class="muted">Không có chuyên mục nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top: 20px;">
        {{ $categories->links() }}
      </div>
    </div>

</x-admin-layout>