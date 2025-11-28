<x-admin-layout title="Cấu hình Hệ thống">

    <div class="header">
      <div>
        <div class="title">Cấu hình Hệ thống</div>
        <div class="muted small">Quản lý các cài đặt chung cho website</div>
      </div>
    </div>

    <div class="card">
        @if(session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(22,163,74,0.08); color: var(--success); border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(239,68,68,0.06); color: var(--danger); border-radius: 8px;">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.store') }}">
            @csrf

            <div style="margin-bottom: 12px;">
                <label for="site_name" class="muted small" style="display:block; margin-bottom: 5px;">Tên Website (site_name)</label>
                <input id="site_name" name="site_name" type="text" value="{{ old('site_name', $settings['site_name'] ?? '') }}" />
            </div>

            <div style="margin-bottom: 12px;">
                <label for="site_logo" class="muted small" style="display:block; margin-bottom: 5px;">Logo Website (site_logo)</label>
                <input id="site_logo" name="site_logo" type="text" value="{{ old('site_logo', $settings['site_logo'] ?? '') }}" placeholder="https://example.com/logo.png" />
            </div>

            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top: 20px;">
                <button type="submit" class="btn">Lưu Cấu hình</button>
            </div>
        </form>
    </div>

    <style>
        input[type="text"] {width:100%;padding:10px;border-radius:8px;border:1px solid #ecf2ff; background: var(--bg); color: var(--text); font-family: inherit;}
    </style>
</x-admin-layout>