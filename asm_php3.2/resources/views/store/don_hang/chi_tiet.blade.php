@extends('layouts.store')
@section('title', $order->ma_don_hang)

@section('content')
@php
    $statusOptions = \App\Models\Order::statusOptions();
    $steps = [
        \App\Models\Order::STATUS_PENDING,
        \App\Models\Order::STATUS_PREPARING,
        \App\Models\Order::STATUS_AWAITING_CARRIER,
        \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER,
        \App\Models\Order::STATUS_IN_TRANSIT,
        \App\Models\Order::STATUS_OUT_FOR_DELIVERY,
        \App\Models\Order::STATUS_DELIVERED,
    ];
    $currentStep = array_search($order->trang_thai_don_hang, $steps);
    $isCancelled = $order->trang_thai_don_hang === \App\Models\Order::STATUS_CANCELLED;
@endphp

<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5 mb-8">
        <div>
            <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-sky-700 hover:underline flex items-center gap-1">
                ← Đơn hàng của tôi
            </a>
            <h1 class="mt-3 text-3xl font-bold text-slate-900">{{ $order->ma_don_hang }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                    {{ $order->statusLabel() }}
                </span>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                    {{ $order->paymentStatusLabel() }}
                </span>
                <span class="text-xs text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        @if($order->canBeCancelled())
        <div class="store-filter-card p-4 w-full lg:w-[22rem]"
             x-data="{ confirm: false }">
            <div class="text-sm font-bold text-rose-700 mb-2">Hủy đơn hàng</div>
            <div x-show="!confirm">
                <p class="text-xs text-slate-500 mb-3">Bạn chỉ có thể hủy khi đơn chưa được xử lý.</p>
                <button @click="confirm = true" type="button"
                    class="w-full rounded-2xl border-2 border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100 transition">
                    Yêu cầu hủy đơn
                </button>
            </div>
            <div x-show="confirm" x-cloak>
                <form method="POST" action="{{ route('orders.cancel', $order) }}" class="space-y-3">
                    @csrf
                    <input class="store-field" type="text" name="ghi_chu_huy"
                           placeholder="Lý do hủy (bắt buộc)" required autofocus>
                    <div class="flex gap-2">
                        <button type="button" @click="confirm = false"
                            class="flex-1 rounded-2xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Đóng
                        </button>
                        <button type="submit"
                            class="flex-1 rounded-2xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">
                            Xác nhận hủy
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @elseif($order->canRequestRefund() && !$order->canBeCancelled() && !$order->refundRequests()->where('trang_thai','pending')->exists())
        <div class="store-filter-card p-4 w-full lg:w-[22rem]" x-data="{ open: false }">
            <div class="text-sm font-bold text-amber-700 mb-2">Yêu cầu hoàn trả</div>
            <p class="text-xs text-slate-500 mb-3">Nếu bạn không nhận được hàng hoặc muốn trả hàng, gửi yêu cầu để Admin xử lý.</p>
            <button @click="open = true" type="button"
                class="w-full rounded-2xl border-2 border-amber-300 bg-amber-50 px-4 py-2.5 text-sm font-bold text-amber-700 hover:bg-amber-100 transition">
                Yêu cầu hoàn trả / Báo không nhận hàng
            </button>
            <template x-teleport="body">
            <div x-show="open" x-cloak
                 class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm px-4"
                 @click.self="open=false">
                <div class="w-full max-w-sm rounded-3xl bg-white p-6 shadow-2xl" @click.stop>
                    <h3 class="text-base font-bold text-amber-700 mb-4">Yêu cầu hoàn trả</h3>
                    <form method="POST" action="{{ route('orders.refund', $order) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-bold text-slate-600 mb-1 block">Lý do</label>
                            <select name="ly_do_loai" class="w-full rounded-2xl border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-400 outline-none" required>
                                <option value="">-- Chọn lý do --</option>
                                <option value="not_received">Không nhận được hàng</option>
                                <option value="wrong_item">Sai hàng</option>
                                <option value="damaged">Hàng hỏng</option>
                                <option value="other">Lý do khác</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-600 mb-1 block">Mô tả chi tiết</label>
                            <textarea name="ly_do" rows="3"
                                class="w-full rounded-2xl border border-slate-300 px-4 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none"
                                placeholder="Mô tả vấn đề bạn gặp phải..."></textarea>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 rounded-2xl bg-amber-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-amber-700 transition">Gửi yêu cầu</button>
                            <button type="button" @click="open=false" class="rounded-2xl border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-100 transition">Đóng</button>
                        </div>
                    </form>
                </div>
            </div>
            </template>
        </div>
        @elseif($order->refundRequests()->where('trang_thai','pending')->exists())
        <div class="store-filter-card p-4 w-full lg:w-[22rem] bg-amber-50/80 border-amber-200">
            <div class="flex items-center gap-2 text-sm font-bold text-amber-700 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                Đang xử lý yêu cầu hoàn trả
            </div>
            <p class="text-xs text-slate-500">Admin sẽ liên hệ và xử lý trong thời gian sớm nhất.</p>
        </div>
        @endif
    </div>

    {{-- Progress Timeline --}}
    @if(!$isCancelled)
    <div class="store-filter-card p-6 mb-8">
        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-6">Tiến trình đơn hàng</h2>
        <div class="flex items-start overflow-x-auto pb-2">
            @foreach($steps as $i => $step)
            @php
                $isDone    = $currentStep !== false && $i < (int)$currentStep;
                $isCurrent = $currentStep !== false && $i === (int)$currentStep;
                $label = $statusOptions[$step] ?? $step;
            @endphp
            <div class="flex flex-1 flex-col items-center min-w-[5rem]">
                {{-- Connector + circle --}}
                <div class="relative flex w-full items-center justify-center mb-3">
                    @if($i > 0)
                    <div class="absolute right-1/2 top-1/2 -translate-y-1/2 h-1 w-full"
                         style="{{ ($isDone || $isCurrent) ? 'background:#14b8a6' : 'background:#e2e8f0' }}"></div>
                    @endif

                    @if($isDone)
                    <div class="relative z-10 flex h-9 w-9 items-center justify-center rounded-full text-white" style="background:#10b981;box-shadow:0 4px 14px -4px rgba(16,185,129,.5)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </div>
                    @elseif($isCurrent)
                    <div class="relative z-10 flex h-10 w-10 items-center justify-center rounded-full text-white" style="background:linear-gradient(135deg,#0f766e,#0891b2);box-shadow:0 6px 20px -4px rgba(8,145,178,.55);outline:4px solid rgba(20,184,166,.2)">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/></svg>
                    </div>
                    @else
                    <div class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-300 bg-white text-slate-500">
                        <span class="text-xs font-bold">{{ $i+1 }}</span>
                    </div>
                    @endif
                </div>
                {{-- Label --}}
                <span class="text-[10px] font-semibold text-center leading-tight px-1"
                      style="{{ $isCurrent ? 'color:#0f766e' : ($isDone ? 'color:#059669' : 'color:#64748b') }}">
                    {{ $label }}
                </span>
                @if($isCurrent)
                <span class="mt-1 text-[9px] font-bold" style="color:#14b8a6">▲ Hiện tại</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="store-filter-card p-5 mb-8 border-rose-200 bg-rose-50">
        <div class="flex items-start gap-3">
            <div class="shrink-0 w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <div>
                <div class="font-bold text-rose-800">Đơn hàng đã bị hủy</div>
                @if($order->ghi_chu_huy)
                <div class="text-sm text-rose-700 mt-0.5">Lý do: {{ $order->ghi_chu_huy }}</div>
                @endif
                @if($order->cancelled_at)
                <div class="text-xs text-rose-500 mt-1">{{ $order->cancelled_at->format('d/m/Y H:i') }}</div>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Nút xác nhận đã nhận hàng --}}
    @if($order->trang_thai_don_hang === \App\Models\Order::STATUS_DELIVERED)
        @if(!$order->customer_confirmed_at)
        <div class="store-filter-card p-5 mb-6 border-emerald-200 bg-emerald-50/80">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <div class="font-bold text-emerald-800">Shipper đã giao hàng</div>
                        <div class="text-sm text-emerald-700 mt-0.5">Bạn đã nhận được hàng chưa? Vui lòng xác nhận để hoàn tất đơn hàng.</div>
                        @if($order->delivered_at)
                        <div class="text-xs text-emerald-600 mt-0.5">Giao lúc: {{ $order->delivered_at->format('d/m/Y H:i') }}</div>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('orders.confirm-received', $order) }}" class="shrink-0"
                      onsubmit="return confirm('Bạn xác nhận đã nhận được hàng?')">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto store-ocean-btn whitespace-nowrap">
                        ✓ Đã nhận hàng
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="store-filter-card p-4 mb-6 border-emerald-200 bg-emerald-50 flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-emerald-800">
                <strong>Bạn đã xác nhận nhận hàng</strong>
                @if($order->customer_confirmed_at)
                · <span class="text-emerald-700">{{ $order->customer_confirmed_at->format('d/m/Y H:i') }}</span>
                @endif
            </div>
        </div>
        @endif
    @endif
    @if($order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)
    <div class="store-filter-card p-5 mb-6 border-amber-200 bg-amber-50/80">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <div class="font-bold text-amber-800">Đợi admin xác nhận chuyển khoản</div>
                <div class="text-sm text-amber-700 mt-0.5">
                    Vui lòng chuyển khoản theo thông tin cửa hàng cung cấp. Đơn sẽ được xử lý sau khi admin xác nhận thanh toán.
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-[1.4fr,1fr] gap-8">
        <div class="space-y-6">
            {{-- Lịch sử tiến trình --}}
            <div class="store-filter-card p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-5">Lịch sử cập nhật</h2>
                @if($order->statusHistories->isEmpty())
                    <p class="text-sm text-slate-400">Chưa có lịch sử.</p>
                @else
                <ol class="relative border-l-2 border-slate-100 space-y-5 ml-3">
                    @foreach($order->statusHistories->sortBy('created_at') as $history)
                    <li class="ml-6 relative">
                        <span class="absolute -left-[25px] top-0.5 flex h-4 w-4 items-center justify-center rounded-full
                            {{ $loop->last ? 'bg-teal-500 ring-4 ring-teal-50' : 'bg-slate-300' }}">
                        </span>
                        <div class="font-semibold text-slate-900 text-sm">
                            {{ $statusOptions[$history->den_trang_thai] ?? $history->den_trang_thai }}
                        </div>
                        <div class="text-xs text-slate-400 mt-0.5">
                            {{ $history->created_at->format('d/m/Y H:i') }}
                            @if($history->changer) · {{ $history->changer->name }} @endif
                        </div>
                        @if($history->ghi_chu)
                        <div class="text-sm text-slate-600 mt-1">{{ $history->ghi_chu }}</div>
                        @endif
                    </li>
                    @endforeach
                </ol>
                @endif
            </div>

            {{-- Sản phẩm --}}
            <div class="store-filter-card p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Sản phẩm</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="rounded-3xl border border-slate-100 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-slate-900">{{ $item->ten_san_pham }}</div>
                                <div class="mt-0.5 text-xs text-slate-500">
                                    @foreach(($item->bien_the_snapshot ?? []) as $key => $value)
                                        <span>{{ $key }}: {{ $value }}</span>@if(!$loop->last) · @endif
                                    @endforeach
                                </div>
                                <div class="mt-1 text-sm text-slate-500">{{ $item->so_luong }} x {{ number_format($item->don_gia) }}đ</div>
                            </div>
                            <div class="text-right font-bold text-slate-900 shrink-0">{{ number_format($item->thanh_tien) }}đ</div>
                        </div>

                        @if($order->canBeReviewed() && !$item->review)
                        <form method="POST" action="{{ route('reviews.store', $item) }}"
                              class="mt-4 grid grid-cols-1 md:grid-cols-[10rem,1fr,auto] gap-3 pt-4 border-t border-slate-100">
                            @csrf
                            <select name="so_sao" class="store-field" required>
                                <option value="">Chọn số sao</option>
                                @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ str_repeat('★', $i) }} {{ $i }} sao</option>
                                @endfor
                            </select>
                            <input class="store-field" type="text" name="binh_luan" placeholder="Nhận xét của bạn...">
                            <button type="submit" class="store-ocean-btn">Gửi</button>
                        </form>
                        @elseif($item->review)
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-2">
                            <span class="text-amber-400">{{ str_repeat('★', $item->review->so_sao) }}</span>
                            <span class="text-sm text-slate-600">{{ $item->review->binh_luan }}</span>
                            <span class="text-xs text-emerald-700 font-bold">✓ Đã đánh giá</span>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Info column --}}
        <div class="space-y-6">
            {{-- Thông tin đơn --}}
            <div class="store-filter-card p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Thông tin đơn hàng</h2>
                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Người nhận</dt>
                        <dd class="font-semibold text-slate-900 text-right">{{ $order->ten_nguoi_nhan }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Số điện thoại</dt>
                        <dd class="text-slate-700">{{ $order->so_dien_thoai_nguoi_nhan }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Địa chỉ giao</dt>
                        <dd class="text-slate-700 text-right max-w-[12rem]">{{ $order->dia_chi_nguoi_nhan }}</dd>
                    </div>
                    @if($order->ghi_chu)
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Ghi chú</dt>
                        <dd class="text-slate-700 italic text-right">{{ $order->ghi_chu }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between gap-2 pt-2 border-t border-slate-100">
                        <dt class="text-slate-500">Phương thức TT</dt>
                        <dd class="font-semibold text-slate-900">{{ $order->paymentMethodLabel() }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Trạng thái TT</dt>
                        <dd>
                            <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                                {{ $order->paymentStatusLabel() }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-slate-500">Nhân viên giao</dt>
                        <dd class="font-semibold {{ $order->shipper ? 'text-violet-700' : 'text-slate-400' }}">
                            {{ $order->shipper?->name ?? 'Chưa có' }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Tổng tiền --}}
            <div class="store-summary-bar rounded-3xl bg-gradient-to-br from-slate-900 to-teal-900 text-white p-6 shadow-xl shadow-slate-900/20">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-teal-100">
                        <span>Tổng hàng</span>
                        <span>{{ number_format($order->tong_tien_hang) }}đ</span>
                    </div>
                    <div class="flex justify-between text-teal-100">
                        <span>Phí vận chuyển</span>
                        <span>{{ $order->phi_van_chuyen > 0 ? number_format($order->phi_van_chuyen).'đ' : 'Miễn phí' }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-white/20">
                        <span class="font-bold text-white">Tổng thanh toán</span>
                        <span class="text-2xl font-bold">{{ number_format($order->tong_thanh_toan) }}đ</span>
                    </div>
                </div>
            </div>

            {{-- Lịch sử thanh toán --}}
            <div class="store-filter-card p-6">
                <h2 class="text-base font-bold text-slate-900 mb-3">Lịch sử thanh toán</h2>
                @forelse($order->paymentTransactions as $payment)
                <div class="rounded-2xl bg-slate-50 px-4 py-3 mb-2">
                    <div class="flex justify-between items-center gap-2">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-lg {{ \App\Models\Order::paymentStatusBadgeClass($payment->trang_thai) }}">
                            {{ \App\Models\Order::paymentStatusOptions()[$payment->trang_thai] ?? $payment->trang_thai }}
                        </span>
                        <span class="font-bold text-slate-900 text-sm">{{ number_format($payment->so_tien) }}đ</span>
                    </div>
                    <div class="text-xs text-slate-400 mt-1">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
                    @if($payment->ma_giao_dich)
                    <div class="text-xs text-slate-500 mt-0.5">Mã GD: <strong>{{ $payment->ma_giao_dich }}</strong></div>
                    @endif
                    @if($payment->ghi_chu)
                    <div class="text-xs text-slate-500 mt-0.5 italic">{{ $payment->ghi_chu }}</div>
                    @endif
                </div>
                @empty
                <p class="text-sm text-slate-400">Chưa có giao dịch.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
