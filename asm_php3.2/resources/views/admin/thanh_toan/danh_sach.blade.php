@extends('admin.layouts.app')
@section('title', 'Dòng tiền')
@section('breadcrumb', 'Thanh toán')
@section('page_title', 'Quản lý dòng tiền')

@section('content')
@php
    $inputClass = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition outline-none';
@endphp
<div class="max-w-7xl mx-auto space-y-6 admin-fade-up">
    <div class="rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white p-6 shadow-xl shadow-emerald-300/30">
        <div class="text-sm uppercase tracking-[0.2em] text-emerald-100">Doanh thu thực nhận</div>
        <div class="mt-2 text-4xl font-bold">{{ number_format($doanhThu) }}đ</div>
    </div>

    <form method="GET" action="/quan_ly_thanh_toan" class="admin-search-panel admin-search-row">
        <input class="{{ $inputClass }}" type="search" name="q" value="{{ request('q') }}" placeholder="Mã đơn hoặc mã giao dịch">
        <select class="{{ $inputClass }}" name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            @foreach(\App\Models\Order::paymentStatusOptions() as $value => $label)
            <option value="{{ $value }}" @selected(request('trang_thai') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="admin-search-actions">
            <button type="submit" class="admin-btn-primary">Lọc</button>
        </div>
    </form>

    <div class="space-y-4">
        @foreach($payments as $payment)
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-lg shadow-slate-200/30">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="text-lg font-bold text-slate-900">{{ $payment->order->ma_don_hang }}</div>
                    <div class="text-sm text-slate-500">Khách: {{ $payment->order->user->name }} · Phương thức: {{ $payment->order->paymentMethodLabel() }}</div>
                    <div class="text-sm text-slate-500">Mã giao dịch: {{ $payment->ma_giao_dich ?: 'Chưa cung cấp' }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-slate-500">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
                    <div class="text-2xl font-bold text-slate-900">{{ number_format($payment->so_tien) }}đ</div>
                    <div class="text-sm font-semibold text-emerald-700">{{ \App\Models\Order::paymentStatusOptions()[$payment->trang_thai] ?? $payment->trang_thai }}</div>
                </div>
            </div>
            @if($payment->ghi_chu)
            <p class="mt-3 text-sm text-slate-600">{{ $payment->ghi_chu }}</p>
            @endif

            @if($payment->order->phuong_thuc_thanh_toan === \App\Models\Order::PAYMENT_METHOD_BANK_TRANSFER && $payment->trang_thai === \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)
            <form method="POST" action="/quan_ly_thanh_toan/{{ $payment->order->id }}/xac_nhan" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                <input type="text" name="ma_giao_dich" value="{{ $payment->ma_giao_dich }}" class="{{ $inputClass }}" placeholder="Mã giao dịch">
                <input type="text" name="ghi_chu" class="{{ $inputClass }}" placeholder="Ghi chú xác nhận">
                <button type="submit" class="admin-btn-primary">Xác nhận đã thanh toán</button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    <div class="border-t border-slate-100 px-4 py-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
