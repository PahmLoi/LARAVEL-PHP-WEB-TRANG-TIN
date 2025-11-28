<x-admin-layout title="Chỉnh sửa Người dùng">

    <div class="header">
      <div>
        <div class="title">Chỉnh sửa Người dùng</div>
        <div class="muted small">Đang sửa: {{ $user->full_name }}</div>
      </div>
    </div>

    <div class="card">
        @if ($errors->any())
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(239,68,68,0.06); color: var(--danger); border-radius: 8px;">
                <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label for="full_name" class="muted small" style="display:block; margin-bottom: 5px;">Họ và Tên *</label>
                <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->full_name) }}" required />
            </div>

            <div style="margin-bottom: 12px;">
                <label for="email" class="muted small" style="display:block; margin-bottom: 5px;">Email *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required />
            </div>

            <div style="margin-bottom: 12px;">
                <label for="role_id" class="muted small" style="display:block; margin-bottom: 5px;">Vai trò *</label>
                <select id="role_id" name="role_id">
                    @foreach($roles as $role)
                        <option value="{{ $role->role_id }}" @if(old('role_id', $user->role_id) == $role->role_id) selected @endif>
                            {{ $role->role_name }} (ID: {{ $role->role_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label for="password" class="muted small" style="display:block; margin-bottom: 5px;">Mật khẩu mới (Để trống nếu không muốn đổi)</label>
                <input id="password" name="password" type="password" placeholder="••••••••" />
            </div>


            <div style="display:flex; gap:8px; justify-content:flex-end; margin-top: 20px;">
                <a href="{{ route('admin.users.index') }}" class="btn ghost">Hủy</a>
                <button type="submit" class="btn">Cập nhật</button>
            </div>
        </form>
    </div>

    <style>
        input[type="text"], input[type="email"], input[type="password"], select {width:100%;padding:10px;border-radius:8px;border:1px solid #ecf2ff; background: var(--bg); color: var(--text); font-family: inherit;}
    </style>
</x-admin-layout>