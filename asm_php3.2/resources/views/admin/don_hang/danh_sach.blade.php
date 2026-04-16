@extends('admin.layouts.app')
@section('title', 'Đơn hàng')
@section('breadcrumb', 'Đơn hàng')
@section('page_title', 'Quản lý đơn hàng')

@section('content')
@php
    $statusOptions = \App\Models\Order::statusOptions();
    $paymentOptions = \App\Models\Order::paymentStatusOptions();
    $inputClass = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition outline-none';
@endphp
<div class="max-w-7xl mx-auto space-y-6 admin-fade-up">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-search-panel admin-search-row">
        <input class="{{ $inputClass }}" type="search" name="q" value="{{ request('q') }}" placeholder="Mã đơn, người nhận, số điện thoại">
        <select class="{{ $inputClass }}" name="trang_thai_don_hang">
            <option value="">Tất cả trạng thái đơn</option>
            @foreach($statusOptions as $value => $label)
            <option value="{{ $value }}" @selected(request('trang_thai_don_hang') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="admin-search-actions">
            <select class="{{ $inputClass }}" name="trang_thai_thanh_toan">
                <option value="">Tất cả thanh toán</option>
                @foreach($paymentOptions as $value => $label)
                <option value="{{ $value }}" @selected(request('trang_thai_thanh_toan') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="admin-btn-primary">Lọc</button>
            @if(request()->hasAny(['q','trang_thai_don_hang','trang_thai_thanh_toan']))
            <a href="{{ route('admin.orders.index') }}" class="admin-btn-ghost">Xóa lọc</a>
            @endif
        </div>
    </form>

    {{-- Tổng kết --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @php
            $totalOrders = $orders->total();
            $pendingCount = \App\Models\Order::where('trang_thai_don_hang', \App\Models\Order::STATUS_PENDING)->count();
            $pendingPayment = \App\Models\Order::where('trang_thai_thanh_toan', \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)->count();
            $deliveredToday = \App\Models\Order::where('trang_thai_don_hang', \App\Models\Order::STATUS_DELIVERED)->whereDate('delivered_at', today())->count();
        @endphp
        <div class="rounded-2xl bg-yellow-50 border border-yellow-200 p-4">
            <div class="text-xs text-yellow-700 font-semibold uppercase">Chờ xử lý</div>
            <div class="text-2xl font-bold text-yellow-800 mt-1">{{ $pendingCount }}</div>
        </div>
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
            <div class="text-xs text-amber-700 font-semibold uppercase">Chờ xác nhận CK</div>
            <div class="text-2xl font-bold text-amber-800 mt-1">{{ $pendingPayment }}</div>
        </div>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4">
            <div class="text-xs text-emerald-700 font-semibold uppercase">Giao xong hôm nay</div>
            <div class="text-2xl font-bold text-emerald-800 mt-1">{{ $deliveredToday }}</div>
        </div>
        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            <div class="text-xs text-slate-600 font-semibold uppercase">Tổng kết quả lọc</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $totalOrders }}</div>
        </div>
    </div>

    {{-- Danh sách --}}
    <div class="space-y-3">
        @foreach($orders as $order)
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-lg shadow-slate-200/40 hover:shadow-xl transition-shadow">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4 justify-between">
                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-lg font-bold text-slate-900 hover:text-sky-700 transition-colors">
                            {{ $order->ma_don_hang }}
                        </a>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                            {{ $order->statusLabel() }}
                        </span>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                            {{ $order->paymentStatusLabel() }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600">
                        Khách: <strong>{{ $order->user?->name }}</strong> ·
                        Người nhận: <strong>{{ $order->ten_nguoi_nhan }}</strong> ·
                        {{ $order->so_dien_thoai_nguoi_nhan }}
                    </p>
                    <p class="text-xs text-slate-400">
                        {{ $order->dia_chi_nguoi_nhan }} ·
                        {{ $order->paymentMethodLabel() }} ·
                        Shipper: {{ $order->shipper?->name ?? 'Chưa gán' }} ·
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="text-right">
                        <div class="text-xs text-slate-500">Tổng</div>
                        <div class="text-xl font-bold text-slate-900">{{ number_format($order->tong_thanh_toan) }}đ</div>
                        <div class="text-xs text-slate-500">{{ $order->items->count() }} sản phẩm</div>
                    </div>
                    <a href="{{ route('admin.orders.show', $order) }}" class="admin-btn-compact no-underline shrink-0">
                        Xem chi tiết
                    </a>
                </div>
            </div>

            {{-- Quick actions for pending payment (CK) --}}
            @if($order->phuong_thuc_thanh_toan === \App\Models\Order::PAYMENT_METHOD_BANK_TRANSFER && $order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)
            <div class="mt-4 rounded-2xl bg-amber-50 border border-amber-200 px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-sm text-amber-800">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    Đợi xác nhận chuyển khoản
                </div>
                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-amber-700 hover:underline">Xác nhận ngay →</a>
            </div>
            @endif
        </div>
        @endforeach

        @if($orders->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-slate-500">
            Chưa có đơn hàng phù hợp.
        </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
    <div class="flex justify-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
