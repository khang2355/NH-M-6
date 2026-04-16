@php
    $path = request()->path();
@endphp
<aside class="w-72 shrink-0 admin-sidebar-gradient text-slate-200 flex flex-col min-h-screen shadow-2xl shadow-indigo-950/50 border-r border-white/5">
    <div class="p-6 pb-4">
        <a href="/quan_ly" class="group flex items-center gap-3 rounded-2xl p-2 -m-2 transition hover:bg-white/5">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-400 to-violet-600 text-white shadow-lg shadow-indigo-500/30 group-hover:scale-105 group-hover:rotate-3 transition duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </span>
            <div>
                <div class="text-lg font-bold tracking-tight text-white">E-Shop</div>
                <div class="text-xs text-indigo-200/80">Bảng quản trị</div>
            </div>
        </a>
    </div>

    <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
        <a href="/quan_ly" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ $path === 'quan_ly' ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Dashboard</a>
        <div class="pt-4 pb-1 px-4 text-[10px] font-bold uppercase tracking-widest text-indigo-300/60">Quản lý dữ liệu</div>
        <a href="/quan_ly_tai_khoan" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_tai_khoan') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Tài khoản</a>
        <a href="/quan_ly_danh_muc" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_danh_muc') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Danh mục</a>
        <a href="/quan_ly_loai_bien_the" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_loai_bien_the') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Loại biến thể</a>
        <a href="/quan_ly_san_pham" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_san_pham') || str_starts_with($path, 'quan_ly_bien_the') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Sản phẩm</a>
        <a href="/quan_ly_banner" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_banner') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Banner</a>
        <div class="pt-4 pb-1 px-4 text-[10px] font-bold uppercase tracking-widest text-indigo-300/60">Nghiệp vụ bán hàng</div>
        <a href="/quan_ly_don_hang" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_don_hang') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Đơn hàng</a>
        <a href="/quan_ly_thanh_toan" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_thanh_toan') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Dòng tiền</a>
        <a href="/quan_ly_danh_gia" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_danh_gia') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Đánh giá</a>
        <a href="/quan_ly_lien_he" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_lien_he') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">Liên hệ</a>
        <a href="/quan_ly_hoan_tra" class="admin-nav-link flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold {{ str_starts_with($path, 'quan_ly_hoan_tra') ? 'active text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
            🔄 Hoàn trả
            @php $pendingRefunds = \App\Models\RefundRequest::where('trang_thai', 'pending')->count(); @endphp
            @if($pendingRefunds > 0)
            <span class="ml-auto inline-flex items-center justify-center h-5 min-w-5 rounded-full bg-rose-500 text-white text-[10px] font-bold px-1.5">{{ $pendingRefunds }}</span>
            @endif
        </a>
    </nav>

    <div class="p-4 mt-auto border-t border-white/10">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-2xl bg-white/5 hover:bg-rose-500/20 hover:text-rose-200 text-slate-300 py-3 text-sm font-semibold transition-all duration-300 hover:scale-[1.02]">
                Đăng xuất
            </button>
        </form>
    </div>
</aside>
