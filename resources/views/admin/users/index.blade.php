<x-admin-layout title="Quản lý Người dùng">

    <div class="header">
      <div>
        <div class="title">Quản lý Người dùng</div>
        <div class="muted small">Phân quyền và quản lý tài khoản người dùng</div>
      </div>
    </div>

    <div class="card">
        @if(session('success'))
            <div style="padding: 10px; margin-bottom: 15px; background: rgba(22,163,74,0.08); color: var(--success); border-radius: 8px;">
                {{ session('success') }}
            </div>
        @endif

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
        <div class="muted small">Hiển thị <strong>{{ $users->total() }}</strong> người dùng</div>
      </div>

      <table id="postsTable">
        <thead>
          <tr>
            <th style="width:30%">HỌ TÊN</th>
            <th style="width:30%">EMAIL</th>
            <th style="width:25%">VAI TRÒ</th>
            <th style="width:15%">HÀNH ĐỘNG</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            <tr>
              <td>
                <div class="row-title">{{ $user->full_name }}</div>
                <div class="meta">ID: {{ $user->user_id }}</div>
              </td>
              <td>{{ $user->email }}</td>
              <td>
                {{-- Dùng logic tô màu từ file cũ --}}
                @php
                    $color = 'var(--muted)';
                    $bg = 'var(--surface)';
                    if($user->role_id == 1) { $color = 'var(--danger)'; $bg = 'rgba(239,68,68,0.06)'; } // Super Admin
                    if($user->role_id == 2) { $color = 'var(--accent)'; $bg = 'rgba(15,98,254,0.08)'; } // Editor
                    if($user->role_id == 4) { $color = 'var(--success)'; $bg = 'rgba(22,163,74,0.08)'; } // Độc giả
                @endphp
                <span class="status" style="color: {{ $color }}; background: {{ $bg }};">
                    {{ $user->role->role_name }}
                </span>
              </td>
              <td class="actions">
                <a href="{{ route('admin.users.edit', $user) }}" class="edit">Sửa</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align: center; padding: 20px;" class="muted">Không có người dùng nào.</td>
            </tr>
          @endforelse
        </tbody>
      </table>

      <div style="margin-top: 20px;">
        {{ $users->links() }}
      </div>
    </div>

</x-admin-layout>