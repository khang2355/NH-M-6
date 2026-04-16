@extends('layouts.store')
@section('title', 'Đơn hàng của tôi')

@section('content')
@php
    $statusOptions = \App\Models\Order::statusOptions();
@endphp
<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Đơn hàng của tôi</h1>
            <p class="mt-1 text-sm text-slate-500">Theo dõi tiến trình & trạng thái thanh toán đơn hàng.</p>
        </div>
        <a href="/" class="store-ocean-btn no-underline">Tiếp tục mua sắm</a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('orders.index') }}" class="store-filter-card p-4 mb-6 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-bold text-slate-500 mb-1">Trạng thái đơn</label>
            <select name="trang_thai_don_hang" class="store-field">
                <option value="">Tất cả trạng thái</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" @selected(request('trang_thai_don_hang') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="store-ocean-btn">Lọc</button>
        @if(request('trang_thai_don_hang'))
        <a href="{{ route('orders.index') }}" class="store-ocean-btn bg-slate-200 !bg-none text-slate-700 shadow-none hover:bg-slate-300">Xóa lọc</a>
        @endif
    </form>

    <div class="space-y-4">
        @forelse($orders as $order)
        <a href="{{ route('orders.show', $order) }}" class="block store-filter-card p-5 hover:-translate-y-1 transition-all duration-300 group">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-bold text-slate-900 group-hover:text-sky-700 transition-colors">{{ $order->ma_don_hang }}</h2>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                            {{ $order->statusLabel() }}
                        </span>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                            {{ $order->paymentStatusLabel() }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500">
                        {{ $order->created_at->format('d/m/Y H:i') }} ·
                        {{ $order->items->count() }} sản phẩm ·
                        {{ $order->paymentMethodLabel() }}
                    </p>
                    @if($order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)
                    <p class="text-xs font-semibold text-amber-700 bg-amber-50 rounded-xl px-3 py-1 inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        Đang chờ admin xác nhận chuyển khoản
                    </p>
                    @endif
                </div>
                <div class="text-right shrink-0">
                    <div class="text-xs text-slate-500">Tổng thanh toán</div>
                    <div class="text-2xl font-bold text-slate-900">{{ number_format($order->tong_thanh_toan) }}đ</div>
                    <div class="text-xs text-sky-600 font-semibold mt-1 group-hover:underline">Xem chi tiết →</div>
                </div>
            </div>
        </a>
        @empty
        <div class="store-filter-card p-12 text-center">
            <svg class="mx-auto w-14 h-14 text-slate-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
            <p class="text-slate-500 font-medium">Bạn chưa có đơn hàng nào.</p>
            <a href="/" class="mt-4 inline-block store-ocean-btn">Mua sắm ngay</a>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
