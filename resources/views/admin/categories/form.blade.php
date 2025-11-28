<x-admin-layout title="{{ isset($category) ? 'Cập nhật Chuyên mục' : 'Tạo Chuyên mục' }}">

    <div class="header">
      <div>
        <div class="title">{{ isset($category) ? 'Cập nhật Chuyên mục' : 'Tạo Chuyên mục' }}</div>
      </div>
    </div>

    <div class="card">
        @if ($errors->any())
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(239,68,68,0.06); color: var(--danger); border-radius: 8px;">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form method="POST" 
              action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if(isset($category))
                @method('PUT')
            @endif

            <div style="margin-bottom: 12px;">
                <label for="name" class="muted small" style="display:block; margin-bottom: 5px;">Tên Chuyên mục *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required autofocus />
            </div>

            <div style="margin-bottom: 12px;">
                <label for="slug" class="muted small" style="display:block; margin-bottom: 5px;">Slug (Để trống sẽ tự tạo)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug ?? '') }}" />
            </div>

            <div style="margin-bottom: 12px;">
                <label for="parent_id" class="muted small" style="display:block; margin-bottom: 5px;">Chuyên mục cha</label>
                <select id="parent_id" name="parent_id">
                    <option value="">-- Không có --</option>
                    @foreach($parentCategories as $parent)
                    <option value="{{ $parent->category_id }}" 
                            @if(old('parent_id', $category->parent_id ?? '') == $parent->category_id) selected @endif>
                        {{ $parent->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label for="description" class="muted small" style="display:block; margin-bottom: 5px;">Mô tả</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top: 20px;">
                <a href="{{ route('admin.categories.index') }}" class="btn ghost">Hủy</a>
                <button type="submit" class="btn">{{ isset($category) ? 'Cập nhật' : 'Tạo mới' }}</button>
            </div>
        </form>
    </div>

    <style>
        input[type="text"], select, textarea {width:100%;padding:10px;border-radius:8px;border:1px solid #ecf2ff; background: var(--bg); color: var(--text); font-family: inherit;}
        textarea{min-height:80px}
    </style>
</x-admin-layout>