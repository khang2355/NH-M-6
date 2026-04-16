@extends('layouts.store')
@section('title', $order->ma_don_hang)

@section('content')
@php
    $statusOptions = \App\Models\Order::statusOptions();
    $nextAction = [
        \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER => ['value' => 'in_transit',      'label' => '🚚 Bắt đầu vận chuyển'],
        \App\Models\Order::STATUS_IN_TRANSIT          => ['value' => 'out_for_delivery', 'label' => '📍 Đang giao tới địa chỉ'],
        \App\Models\Order::STATUS_OUT_FOR_DELIVERY    => ['value' => 'delivered',         'label' => '✅ Xác nhận đã giao'],
    ];
    $action = $nextAction[$order->trang_thai_don_hang] ?? null;
    $steps = [
        \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER,
        \App\Models\Order::STATUS_IN_TRANSIT,
        \App\Models\Order::STATUS_OUT_FOR_DELIVERY,
        \App\Models\Order::STATUS_DELIVERED,
    ];
    $currentStep = array_search($order->trang_thai_don_hang, $steps);
@endphp

<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12">
    <a href="{{ route('shipper.orders.index') }}"
       class="inline-flex items-center gap-1 text-sm font-semibold text-teal-700 hover:underline mb-6">
        ← Bảng giao hàng
    </a>

    {{-- Header + Status --}}
    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $order->ma_don_hang }}</h1>
            <div class="mt-2 flex flex-wrap gap-2">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                    {{ $order->statusLabel() }}
                </span>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                    {{ $order->paymentStatusLabel() }}
                </span>
                <span class="text-xs text-slate-500 self-center">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        {{-- Action button (1 click) --}}
        <div class="flex flex-col gap-2 shrink-0">
            @if($action)
            <form method="POST" action="{{ route('shipper.orders.status', $order) }}">
                @csrf
                <input type="hidden" name="trang_thai_don_hang" value="{{ $action['value'] }}">
                <button type="submit"
                    class="store-ocean-btn text-base px-6 py-3 w-full"
                    onclick="return confirm('Xác nhận: {{ $action['label'] }}?')">
                    {{ $action['label'] }}
                </button>
            </form>
            @elseif($order->trang_thai_don_hang === \App\Models\Order::STATUS_AWAITING_CARRIER)
            <form method="POST" action="{{ route('shipper.orders.accept', $order) }}">
                @csrf
                <button type="submit" class="store-ocean-btn text-base px-6 py-3 w-full">📦 Nhận đơn hàng này</button>
            </form>
            @endif

            {{-- Nút báo khách từ chối nhận (khi đang giao tới) --}}
            @if(in_array($order->trang_thai_don_hang, [
                \App\Models\Order::STATUS_OUT_FOR_DELIVERY,
                \App\Models\Order::STATUS_IN_TRANSIT,
            ]))
            <div x-data="{ open: false }">
                <button @click="open=true"
                    class="w-full rounded-2xl border-2 border-rose-300 bg-rose-50 px-6 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100 transition">
                    🚫 Khách từ chối nhận
                </button>
                <div x-show="open" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm"
                     @click.self="open=false">
                    <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl" @click.stop>
                        <h3 class="text-base font-bold text-rose-700 mb-1">Báo khách từ chối nhận</h3>
                        <p class="text-sm text-slate-500 mb-4">Đơn hàng sẽ bị hủy và gửi yêu cầu hoàn trả đến Admin.</p>
                        <form method="POST" action="{{ route('shipper.orders.refund', $order) }}" class="space-y-3">
                            @csrf
                            <input type="hidden" name="ly_do_loai" value="customer_refused">
                            <textarea name="ly_do" rows="3"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-rose-400 outline-none"
                                placeholder="Ghi chú thêm (VD: gọi 3 lần không bắt máy...)"></textarea>
                            <div class="flex gap-2">
                                <button type="submit" class="flex-1 rounded-2xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">Xác nhận</button>
                                <button type="button" @click="open=false" class="admin-btn-ghost">Đóng</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Progress bar giao hàng --}}
    <div class="store-filter-card p-6 mb-8">
        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-5">Tiến trình giao hàng</h2>
        <div class="flex items-start">
            @foreach($steps as $i => $step)
            @php
                $done    = $currentStep !== false && $i < $currentStep;
                $current = $currentStep !== false && $i === $currentStep;
                $label   = [
                    \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER => 'Đã nhận đơn',
                    \App\Models\Order::STATUS_IN_TRANSIT          => 'Đang vận chuyển',
                    \App\Models\Order::STATUS_OUT_FOR_DELIVERY    => 'Đang giao tới',
                    \App\Models\Order::STATUS_DELIVERED           => 'Đã giao',
                ][$step] ?? $step;
            @endphp
            <div class="flex flex-1 flex-col items-center">
                {{-- Line + circle --}}
                <div class="relative flex w-full items-center justify-center mb-3" style="min-height: 40px">
                    @if($i > 0)
                    <div class="absolute right-1/2 top-1/2 -translate-y-1/2 h-1 w-full"
                         style="background: {{ ($done || $current) ? '#2dd4bf' : '#e2e8f0' }}"></div>
                    @endif
                    @if($done)
                    <div class="relative z-10 flex h-9 w-9 items-center justify-center rounded-full text-white" style="background:#10b981;box-shadow:0 4px 14px -4px rgba(16,185,129,.5)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </div>
                    @elseif($current)
                    <div class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-white" style="background:linear-gradient(135deg,#0f766e,#0891b2);box-shadow:0 6px 20px -4px rgba(8,145,178,.55);outline:4px solid rgba(20,184,166,.2)">
                        <svg class="w-5 h-5 animate-pulse" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/></svg>
                    </div>
                    @else
                    <div class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-300 bg-white text-slate-500">
                        <span class="text-xs font-bold">{{ $i+1 }}</span>
                    </div>
                    @endif
                </div>
                <span class="text-[11px] font-semibold text-center leading-tight"
                      style="color: {{ $current ? '#0f766e' : ($done ? '#047857' : '#64748b') }}">
                    {{ $label }}
                </span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr,1fr] gap-6">
        {{-- Thông tin người nhận --}}
        <div class="store-filter-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">📍 Thông tin giao hàng</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex gap-3">
                    <dt class="shrink-0 w-28 text-slate-500">Người nhận</dt>
                    <dd class="font-bold text-slate-900 text-base">{{ $order->ten_nguoi_nhan }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="shrink-0 w-28 text-slate-500">Điện thoại</dt>
                    <dd>
                        <a href="tel:{{ $order->so_dien_thoai_nguoi_nhan }}"
                           class="font-bold text-teal-700 text-base hover:underline">
                            {{ $order->so_dien_thoai_nguoi_nhan }}
                        </a>
                    </dd>
                </div>
                <div class="flex gap-3">
                    <dt class="shrink-0 w-28 text-slate-500">Địa chỉ</dt>
                    <dd class="font-semibold text-slate-900">{{ $order->dia_chi_nguoi_nhan }}</dd>
                </div>
                @if($order->ghi_chu)
                <div class="flex gap-3">
                    <dt class="shrink-0 w-28 text-slate-500">Ghi chú</dt>
                    <dd class="text-slate-700 italic">{{ $order->ghi_chu }}</dd>
                </div>
                @endif
                <div class="flex gap-3 pt-2 border-t border-slate-100">
                    <dt class="shrink-0 w-28 text-slate-500">Thanh toán</dt>
                    <dd>
                        <span class="font-bold text-slate-900">{{ $order->paymentMethodLabel() }}</span>
                        @if($order->phuong_thuc_thanh_toan === \App\Models\Order::PAYMENT_METHOD_COD)
                        <span class="ml-2 text-xs font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-lg">
                            Thu {{ number_format($order->tong_thanh_toan) }}đ khi giao
                        </span>
                        @else
                        <span class="ml-2 text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-lg">
                            Đã/đang xử lý qua CK
                        </span>
                        @endif
                    </dd>
                </div>
                <div class="flex gap-3">
                    <dt class="shrink-0 w-28 text-slate-500">Tổng tiền</dt>
                    <dd class="text-xl font-bold text-slate-900">{{ number_format($order->tong_thanh_toan) }}đ</dd>
                </div>
            </dl>
        </div>

        {{-- Sản phẩm --}}
        <div class="store-filter-card p-6">
            <h2 class="text-base font-bold text-slate-900 mb-4">📦 Sản phẩm ({{ $order->items->count() }} món)</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-start justify-between gap-3 rounded-2xl bg-slate-50 px-4 py-3">
                    <div class="min-w-0">
                        <div class="font-semibold text-slate-900">{{ $item->ten_san_pham }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            @foreach(($item->bien_the_snapshot ?? []) as $k => $v)
                                {{ $k }}: {{ $v }}@if(!$loop->last) · @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="text-right shrink-0 text-sm">
                        <div class="text-slate-500">x{{ $item->so_luong }}</div>
                        <div class="font-bold text-slate-900">{{ number_format($item->thanh_tien) }}đ</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Lịch sử cập nhật --}}
        <div class="store-filter-card p-6 lg:col-span-2">
            <h2 class="text-base font-bold text-slate-900 mb-4">📋 Lịch sử cập nhật</h2>
            <ol class="relative border-l-2 border-slate-100 space-y-4 ml-3">
                @foreach($order->statusHistories->sortBy('created_at') as $history)
                <li class="ml-6 relative">
                    <span class="absolute -left-[25px] top-0.5 h-4 w-4 rounded-full
                        {{ $loop->last ? 'bg-teal-500' : 'bg-slate-300' }}"></span>
                    <div class="font-semibold text-slate-900 text-sm">
                        {{ $statusOptions[$history->den_trang_thai] ?? $history->den_trang_thai }}
                    </div>
                    <div class="text-xs text-slate-400">
                        {{ $history->created_at->format('d/m/Y H:i') }}
                        @if($history->changer) · {{ $history->changer->name }} @endif
                    </div>
                    @if($history->ghi_chu)
                    <div class="text-xs text-slate-600 mt-0.5">{{ $history->ghi_chu }}</div>
                    @endif
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endsection
