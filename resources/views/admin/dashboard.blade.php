<x-admin-layout title="Dashboard">

    <div class="header">
        <div>
            <div class="title">Dashboard</div>
            <div class="muted small">Thống kê tổng quan hệ thống (dữ liệu từ AdminDashboardController)</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--gap);">

        <div class="card">
            <div style="font-size: 28px; font-weight: 800;">{{ $stats['articles'] ?? 0 }}</div>
            <div class="muted">Bài viết</div>
        </div>
        <div class="card">
            <div style="font-size: 28px; font-weight: 800;">{{ $stats['comments'] ?? 0 }}</div>
            <div class="muted">Tổng bình luận</div>
        </div>
        <div class="card">
            <div style="font-size: 28px; font-weight: 800; color: var(--danger);">{{ $stats['pending_comments'] ?? 0 }}</div>
            <div class="muted">Bình luận chờ duyệt</div>
        </div>
        <div class="card">
            <div style="font-size: 28px; font-weight: 800;">{{ $stats['users'] ?? 0 }}</div>
            <div class="muted">Người dùng</div>
        </div>

    </div>

    <div class="card" style="margin-top: var(--gap);">
        {{ __("Chào mừng bạn đến trang Quản trị!") }}
    </div>

</x-admin-layout>