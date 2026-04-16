@extends('admin.layouts.app')
@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Tổng quan')
@section('page_title', 'Điều hành bán hàng')

@section('content')
@php
    $cards = [
        ['key' => 'san_pham', 'label' => 'Sản phẩm', 'href' => '/quan_ly_san_pham'],
        ['key' => 'danh_muc', 'label' => 'Danh mục', 'href' => '/quan_ly_danh_muc'],
        ['key' => 'don_hang', 'label' => 'Đơn hàng', 'href' => '/quan_ly_don_hang'],
        ['key' => 'tai_khoan', 'label' => 'Tài khoản', 'href' => '/quan_ly_tai_khoan'],
        ['key' => 'danh_gia', 'label' => 'Đánh giá', 'href' => '/quan_ly_danh_gia'],
        ['key' => 'lien_he', 'label' => 'Liên hệ', 'href' => '/quan_ly_lien_he'],
    ];
@endphp
<div class="max-w-7xl mx-auto space-y-8 admin-fade-up">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-5">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Xin chào, {{ auth()->user()->name }}</h2>
            <p class="mt-2 text-sm text-slate-500">Theo dõi toàn bộ dữ liệu website, đơn hàng, thanh toán và vận chuyển tại một nơi.</p>
        </div>
        <div class="rounded-3xl px-6 py-5 shadow-xl" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4);">
            <div class="text-xs uppercase tracking-[0.2em]" style="color: #c7d2fe;">Doanh thu ghi nhận</div>
            <div class="mt-2 text-3xl font-bold">{{ number_format($stats['doanh_thu'] ?? 0) }}đ</div>
            <div class="mt-1 text-sm" style="color: #c7d2fe;">Chỉ tính đơn đã giao thành công.</div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($cards as $card)
        <a href="{{ $card['href'] }}" class="rounded-3xl bg-white border border-slate-100 p-6 shadow-lg shadow-slate-200/50 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
            <div class="text-sm font-semibold text-slate-500">{{ $card['label'] }}</div>
            <div class="mt-3 text-4xl font-bold text-slate-900">{{ number_format($stats[$card['key']] ?? 0) }}</div>
            <div class="mt-4 text-sm font-medium text-indigo-600">Mở quản lý</div>
        </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 rounded-3xl bg-white border border-slate-100 p-6 shadow-lg shadow-slate-200/40">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Sản phẩm mới cập nhật</h3>
                <a href="/quan_ly_san_pham" class="admin-btn-ghost">Tất cả sản phẩm</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="pb-3">Tên</th>
                            <th class="pb-3">Danh mục</th>
                            <th class="pb-3 text-right">Giá bán</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($san_pham_moi as $sp)
                        <tr>
                            <td class="py-3 font-semibold text-slate-900">{{ $sp->ten }}</td>
                            <td class="py-3 text-slate-600">{{ $sp->category->ten ?? 'N/A' }}</td>
                            <td class="py-3 text-right font-semibold text-slate-900">{{ number_format($sp->gia_ban) }}đ</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">Chưa có sản phẩm.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-lg shadow-slate-200/40">
                <h3 class="text-lg font-bold text-slate-900">Lối tắt vận hành</h3>
                <div class="mt-4 space-y-3">
                    <a href="/quan_ly_don_hang" class="block rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Quản lý đơn hàng</a>
                    <a href="/quan_ly_thanh_toan" class="block rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Xác nhận chuyển khoản</a>
                    <a href="/quan_ly_tai_khoan/them" class="block rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Tạo tài khoản shipper/admin</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
