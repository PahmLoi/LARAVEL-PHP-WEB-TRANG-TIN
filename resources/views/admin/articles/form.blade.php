<x-admin-layout title="{{ isset($article) ? 'Cập nhật Bài viết' : 'Viết bài mới' }}">

    <div class="header">
      <div>
        <div class="title">{{ isset($article) ? 'Cập nhật Bài viết' : 'Viết bài mới' }}</div>
        <div class="muted small">Điền các thông tin bên dưới để (cập nhật) tạo bài viết mới.</div>
      </div>
    </div>

    <div class="card">
        {{-- Hiển thị lỗi (từ file cũ) --}}
        @if ($errors->any())
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(239,68,68,0.06); color: var(--danger); border-radius: 8px;">
                <strong>Đã xảy ra lỗi!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Dùng các class 'form-row' từ modal của file HTML gốc --}}
        <form method="POST" 
              action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
            @csrf
            @if(isset($article))
                @method('PUT')
            @endif

            <div class="form-row" style="margin-bottom: 12px;">
                <input id="title" name="title" placeholder="Tiêu đề bài viết *" 
                       value="{{ old('title', $article->title ?? '') }}" required />
                <select id="status" name="status">
                    <option value="draft" @if(old('status', $article->status ?? '') == 'draft') selected @endif>Bản nháp</option>
                    <option value="pending_review" @if(old('status', $article->status ?? '') == 'pending_review') selected @endif>Chờ duyệt</option>
                    <option value="published" @if(old('status', $article->status ?? '') == 'published') selected @endif>Xuất bản</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <input id="featured_image_url" name="featured_image_url" placeholder="Link ảnh đại diện (URL)" 
                       value="{{ old('featured_image_url', $article->featured_image_url ?? '') }}" />
            </div>

            <div style="margin-bottom: 12px;">
                <textarea id="excerpt" name="excerpt" placeholder="Mô tả ngắn (Sapo)">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
            </div>

            <div style="margin-bottom: 12px;">
                <textarea id="content" name="content" rows="10" placeholder="Nội dung bài viết *">{{ old('content', $article->content ?? '') }}</textarea>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="muted small" style="margin-bottom: 8px; display: block;">Chuyên mục</label>
                <div style="max-height: 150px; overflow-y: auto; background: var(--bg); padding: 10px; border-radius: 8px; border: 1px solid #ecf2ff;">
                    @foreach($categories as $category)
                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <input type="checkbox" name="categories[]" value="{{ $category->category_id }}"
                               @if(in_array($category->category_id, old('categories', $articleCategoryIds ?? []))) checked @endif>
                        <span>{{ $category->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top: 20px;">
                <a href="{{ route('admin.articles.index') }}" class="btn ghost">Hủy</a>
                <button type="submit" class="btn">{{ isset($article) ? 'Cập nhật' : 'Đăng bài' }}</button>
            </div>
        </form>
    </div>

    {{-- Thêm CSS này để các form input mới có style đẹp --}}
    <style>
        .form-row{display:flex;gap:12px;margin-bottom:12px}
        .form-row input, .form-row select, textarea, input[placeholder]{width:100%;padding:10px;border-radius:8px;border:1px solid #ecf2ff; background: var(--bg); color: var(--text); font-family: inherit;}
        textarea{min-height:120px}
        label span { color: var(--text); }
    </style>
</x-admin-layout>