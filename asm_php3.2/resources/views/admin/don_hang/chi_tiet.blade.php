@extends('admin.layouts.app')
@section('title', 'Chi tiết đơn hàng ' . $order->ma_don_hang)
@section('breadcrumb', 'Đơn hàng')
@section('page_title', 'Chi tiết đơn hàng')

@section('content')
@php
    $inp = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition outline-none';
    $statusOptions = \App\Models\Order::statusOptions();
    $paymentOptions = \App\Models\Order::paymentStatusOptions();

    // Các bước tiến trình theo thứ tự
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

<div class="max-w-6xl mx-auto space-y-6 admin-fade-up">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="admin-btn-ghost text-sm inline-flex items-center gap-1">
                ← Danh sách đơn hàng
            </a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $order->ma_don_hang }}</h1>
            <div class="mt-1 flex flex-wrap gap-2">
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                    {{ $order->statusLabel() }}
                </span>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                    {{ $order->paymentStatusLabel() }}
                </span>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                    {{ $order->paymentMethodLabel() }}
                </span>
            </div>
        </div>
        <div class="text-sm text-slate-500">Đặt lúc: {{ $order->created_at->format('d/m/Y H:i') }}</div>
    </div>

    {{-- Progress Bar Timeline --}}
    @if(!$isCancelled)
    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-200/40">
        <h2 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-5">Tiến trình đơn hàng</h2>
        <div class="flex items-center overflow-x-auto pb-2">
            @foreach($steps as $i => $step)
            @php
                $isDone    = $currentStep !== false && $i <  (int)$currentStep;
                $isCurrent = $currentStep !== false && $i === (int)$currentStep;
                $label = $statusOptions[$step] ?? $step;
            @endphp
            <div class="flex flex-col items-center min-w-[5.5rem] flex-1">
                <div class="relative flex items-center w-full justify-center">
                    @if($i > 0)
                    <div class="absolute right-1/2 top-1/2 -translate-y-1/2 h-1 w-full"
                         style="{{ ($isDone || $isCurrent) ? 'background:#14b8a6' : 'background:#e2e8f0' }}"></div>
                    @endif

                    @if($isDone)
                    <div class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full text-white"
                         style="background:#10b981;box-shadow:0 4px 14px -4px rgba(16,185,129,.5)">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </div>
                    @elseif($isCurrent)
                    <div class="relative z-10 flex h-9 w-9 items-center justify-center rounded-full text-white"
                         style="background:linear-gradient(135deg,#0f766e,#0891b2);box-shadow:0 6px 20px -4px rgba(8,145,178,.5);outline:4px solid rgba(20,184,166,.2)">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/></svg>
                    </div>
                    @else
                    <div class="relative z-10 flex h-7 w-7 items-center justify-center rounded-full border-2 border-slate-200 bg-white text-slate-400">
                        <span class="text-[10px] font-bold">{{ $i+1 }}</span>
                    </div>
                    @endif
                </div>
                <span class="mt-2 text-[10px] font-semibold text-center leading-tight px-1"
                      style="{{ $isCurrent ? 'color:#0f766e' : ($isDone ? 'color:#059669' : 'color:#94a3b8') }}">
                    {{ $label }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="rounded-3xl border border-rose-200 bg-rose-50 p-6">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            <div>
                <div class="font-bold text-rose-800">Đơn hàng đã bị hủy</div>
                @if($order->ghi_chu_huy)
                <div class="text-sm text-rose-700 mt-0.5">Lý do: {{ $order->ghi_chu_huy }}</div>
                @endif
                @if($order->cancelled_at)
                <div class="text-xs text-rose-600 mt-0.5">{{ $order->cancelled_at->format('d/m/Y H:i') }}</div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-[1.6fr,1fr] gap-6">
        <div class="space-y-6">
            {{-- Thông tin khách hàng --}}
            <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-200/40">
                <h2 class="text-base font-bold text-slate-900 mb-4">Thông tin người nhận</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div><dt class="text-slate-500">Khách hàng</dt><dd class="font-semibold text-slate-900">{{ $order->user->name }}</dd></div>
                    <div><dt class="text-slate-500">Email khách</dt><dd class="text-slate-700">{{ $order->user->email }}</dd></div>
                    <div><dt class="text-slate-500">Người nhận</dt><dd class="font-semibold text-slate-900">{{ $order->ten_nguoi_nhan }}</dd></div>
                    <div><dt class="text-slate-500">Số điện thoại</dt><dd class="text-slate-700">{{ $order->so_dien_thoai_nguoi_nhan }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-slate-500">Địa chỉ</dt><dd class="text-slate-700">{{ $order->dia_chi_nguoi_nhan }}</dd></div>
                    @if($order->ghi_chu)
                    <div class="sm:col-span-2"><dt class="text-slate-500">Ghi chú</dt><dd class="text-slate-700 italic">{{ $order->ghi_chu }}</dd></div>
                    @endif
                    <div><dt class="text-slate-500">Shipper</dt><dd class="font-semibold {{ $order->shipper ? 'text-violet-800' : 'text-slate-400' }}">{{ $order->shipper?->name ?? 'Chưa gán' }}</dd></div>
                </dl>
            </div>

            {{-- Sản phẩm --}}
            <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-200/40">
                <h2 class="text-base font-bold text-slate-900 mb-4">Sản phẩm trong đơn</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex items-start justify-between gap-4 rounded-2xl bg-slate-50 px-4 py-3">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $item->ten_san_pham }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                @foreach(($item->bien_the_snapshot ?? []) as $key => $value)
                                    <span>{{ $key }}: {{ $value }}</span>@if(!$loop->last) · @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="text-right text-sm shrink-0">
                            <div class="text-slate-500">{{ $item->so_luong }} x {{ number_format($item->don_gia) }}đ</div>
                            <div class="font-bold text-slate-900">{{ number_format($item->thanh_tien) }}đ</div>
                        </div>
                    </div>
                    @endforeach
                    <div class="flex items-center justify-between px-4 pt-3 border-t border-slate-100">
                        <span class="text-sm text-slate-500">Tổng hàng</span>
                        <span class="font-semibold text-slate-700">{{ number_format($order->tong_tien_hang) }}đ</span>
                    </div>
                    <div class="flex items-center justify-between px-4">
                        <span class="text-sm text-slate-500">Phí vận chuyển</span>
                        <span class="font-semibold text-slate-700">{{ number_format($order->phi_van_chuyen) }}đ</span>
                    </div>
                    <div class="flex items-center justify-between px-4 py-2 rounded-2xl bg-slate-100">
                        <span class="font-bold text-slate-900">Tổng thanh toán</span>
                        <span class="text-xl font-bold text-sky-700">{{ number_format($order->tong_thanh_toan) }}đ</span>
                    </div>
                </div>
            </div>

            {{-- Lịch sử trạng thái --}}
            <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-lg shadow-slate-200/40">
                <h2 class="text-base font-bold text-slate-900 mb-4">Lịch sử tiến trình</h2>
                <ol class="relative border-l border-slate-200 space-y-5 ml-3">
                    @foreach($order->statusHistories->sortBy('created_at') as $history)
                    <li class="ml-6">
                        <div class="absolute -left-[9px] mt-1 h-4 w-4 rounded-full bg-sky-500 ring-4 ring-white"></div>
                        <div class="font-semibold text-slate-900">
                            {{ $statusOptions[$history->den_trang_thai] ?? $history->den_trang_thai }}
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $history->created_at->format('d/m/Y H:i') }}
                            @if($history->changer) · {{ $history->changer->name }} @endif
                        </div>
                        @if($history->ghi_chu)
                        <div class="text-sm text-slate-600 mt-1 italic">{{ $history->ghi_chu }}</div>
                        @endif
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- Actions column --}}
        <div class="space-y-5">
            {{-- Cập nhật trạng thái (Admin chỉ xử lý Pending → Preparing → Awaiting Carrier) --}}
            @php
                $adminNextStatus = match($order->trang_thai_don_hang) {
                    \App\Models\Order::STATUS_PENDING          => [\App\Models\Order::STATUS_PREPARING,        'Bắt đầu chuẩn bị hàng'],
                    \App\Models\Order::STATUS_PREPARING        => [\App\Models\Order::STATUS_AWAITING_CARRIER,  'Chuyển sang chờ shipper'],
                    default => null,
                };
            @endphp

            @if($adminNextStatus)
            <div class="rounded-3xl border border-sky-100 bg-sky-50/60 p-5 shadow-lg shadow-sky-200/20">
                <h3 class="text-sm font-bold text-sky-800 mb-1">Cập nhật trạng thái đơn</h3>
                <div class="text-xs text-sky-700 mb-3">
                    Hiện tại: <strong>{{ $order->statusLabel() }}</strong>
                    → Tiếp theo: <strong>{{ $statusOptions[$adminNextStatus[0]] }}</strong>
                </div>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="trang_thai_don_hang" value="{{ $adminNextStatus[0] }}">
                    <input type="text" name="ghi_chu" class="{{ $inp }}" placeholder="Ghi chú (tuỳ chọn)">
                    <button type="submit" class="admin-btn-primary w-full">
                        {{ $adminNextStatus[1] }}
                    </button>
                </form>
            </div>
            @elseif(in_array($order->trang_thai_don_hang, [
                \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER,
                \App\Models\Order::STATUS_IN_TRANSIT,
                \App\Models\Order::STATUS_OUT_FOR_DELIVERY,
            ]))
            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-500">
                <div class="font-semibold text-slate-700 mb-1">Đang giao hàng</div>
                Đơn hàng đang do shipper <strong class="text-violet-700">{{ $order->shipper?->name }}</strong> phụ trách. Shipper sẽ cập nhật tiến trình.
            </div>
            @endif

            {{-- Gán shipper --}}
            @if($order->trang_thai_don_hang === \App\Models\Order::STATUS_AWAITING_CARRIER)
            <div class="rounded-3xl border border-violet-100 bg-violet-50/50 p-5 shadow-lg shadow-violet-200/20">
                <h3 class="text-sm font-bold text-violet-800 mb-3">Gán nhân viên giao hàng</h3>
                <form method="POST" action="{{ route('admin.orders.assign-shipper', $order) }}" class="space-y-3">
                    @csrf
                    <select name="shipper_id" class="{{ $inp }}" required>
                        <option value="">Chọn shipper...</option>
                        @foreach($shippers as $shipper)
                        <option value="{{ $shipper->id }}" @selected($order->shipper_id == $shipper->id)>{{ $shipper->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="admin-btn-primary w-full">Gán shipper</button>
                </form>
            </div>
            @endif

            {{-- Xác nhận thanh toán CK --}}
            @if($order->phuong_thuc_thanh_toan === \App\Models\Order::PAYMENT_METHOD_BANK_TRANSFER && $order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PENDING_CONFIRMATION)
            <div class="rounded-3xl border border-amber-100 bg-amber-50 p-5 shadow-lg shadow-amber-200/20">
                <h3 class="text-sm font-bold text-amber-800 mb-3">Xác nhận thanh toán chuyển khoản</h3>
                <form method="POST" action="{{ route('admin.payments.confirm', $order) }}" class="space-y-3">
                    @csrf
                    <input type="text" name="ma_giao_dich" class="{{ $inp }}" placeholder="Mã giao dịch ngân hàng">
                    <input type="text" name="ghi_chu" class="{{ $inp }}" placeholder="Ghi chú xác nhận">
                    <button type="submit" class="admin-btn-primary w-full">✓ Xác nhận đã thanh toán</button>
                </form>
            </div>
            @endif

            {{-- Hủy đơn --}}
            @if($order->canBeCancelled())
            <div class="rounded-3xl border border-rose-100 bg-rose-50/50 p-5 shadow-lg shadow-rose-200/20">
                <h3 class="text-sm font-bold text-rose-700 mb-3">Hủy đơn hàng</h3>
                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="space-y-3"
                      onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn {{ $order->ma_don_hang }}?')">
                    @csrf
                    <input type="text" name="ghi_chu_huy" class="{{ $inp }}" placeholder="Lý do hủy (bắt buộc)" required>
                    <button type="submit" class="w-full rounded-2xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">
                        Hủy đơn
                    </button>
                </form>
            </div>
            @endif

            {{-- Lịch sử thanh toán --}}
            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-lg shadow-slate-200/40">
                <h3 class="text-sm font-bold text-slate-700 mb-3">Lịch sử thanh toán</h3>
                @forelse($order->paymentTransactions as $tx)
                <div class="rounded-2xl bg-slate-50 px-4 py-3 mb-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-lg {{ \App\Models\Order::paymentStatusBadgeClass($tx->trang_thai) }}">
                            {{ $paymentOptions[$tx->trang_thai] ?? $tx->trang_thai }}
                        </span>
                        <span class="font-bold text-slate-900 text-sm">{{ number_format($tx->so_tien) }}đ</span>
                    </div>
                    <div class="text-xs text-slate-500 mt-1">{{ $tx->created_at->format('d/m/Y H:i') }}</div>
                    @if($tx->ma_giao_dich)
                    <div class="text-xs text-slate-600 mt-0.5">Mã GD: {{ $tx->ma_giao_dich }}</div>
                    @endif
                    @if($tx->ghi_chu)
                    <div class="text-xs text-slate-500 mt-0.5 italic">{{ $tx->ghi_chu }}</div>
                    @endif
                    @if($tx->confirmer)
                    <div class="text-xs text-emerald-700 mt-0.5">XN bởi: {{ $tx->confirmer->name }}</div>
                    @endif
                </div>
                @empty
                <div class="text-sm text-slate-400">Chưa có giao dịch.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
