@extends('layouts.store')
@section('title', 'Bảng giao hàng')

@section('content')
@php
    $statusOptions = \App\Models\Order::statusOptions();

    $nextAction = [
        \App\Models\Order::STATUS_ASSIGNED_TO_SHIPPER => ['value' => 'in_transit',       'label' => '🚚 Bắt đầu vận chuyển'],
        \App\Models\Order::STATUS_IN_TRANSIT          => ['value' => 'out_for_delivery',  'label' => '📍 Đang giao tới địa chỉ'],
        \App\Models\Order::STATUS_OUT_FOR_DELIVERY    => ['value' => 'delivered',          'label' => '✅ Xác nhận đã giao'],
    ];
@endphp

<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12 space-y-10">

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Bảng giao hàng</h1>
        <p class="mt-1 text-sm text-slate-500">Nhận đơn và cập nhật tiến trình giao hàng của bạn.</p>
    </div>

    {{-- Đơn chờ nhận --}}
    <section>
        <h2 class="text-lg font-bold text-slate-700 mb-3 flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-600 text-xs font-bold">{{ $availableOrders->total() }}</span>
            Đơn đang chờ shipper nhận
        </h2>
        <div class="store-filter-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3">Mã Đơn</th>
                            <th class="px-4 py-3">Khách hàng / Liên hệ</th>
                            <th class="px-4 py-3">Địa chỉ giao</th>
                            <th class="px-4 py-3">Thời gian</th>
                            <th class="px-4 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($availableOrders as $order)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-4">
                                <a href="{{ route('shipper.orders.show', $order) }}" class="font-bold text-teal-700 hover:underline">
                                    {{ $order->ma_don_hang }}
                                </a>
                                <div class="text-xs text-slate-500 mt-1">{{ number_format($order->tong_thanh_toan) }}đ</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-slate-900">{{ $order->ten_nguoi_nhan }}</div>
                                <div class="text-xs text-slate-600 mt-0.5">{{ $order->so_dien_thoai_nguoi_nhan }}</div>
                            </td>
                            <td class="px-4 py-4 max-w-[200px] truncate text-slate-600">
                                {{ $order->dia_chi_nguoi_nhan }}
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-500">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('shipper.orders.accept', $order) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="store-ocean-btn px-3 py-1.5 text-xs whitespace-nowrap">Nhận đơn</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Không có đơn nào chờ nhận.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($availableOrders->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">{{ $availableOrders->links() }}</div>
            @endif
        </div>
    </section>

    {{-- Đơn đang giao --}}
    <section>
        <h2 class="text-lg font-bold text-slate-700 mb-3 flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-sky-600 text-xs font-bold">{{ $myOrders->total() }}</span>
            Đơn tôi đang giao
        </h2>
        <div class="store-filter-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3">Mã Đơn / Trạng thái</th>
                            <th class="px-4 py-3">Khách hàng</th>
                            <th class="px-4 py-3">Địa chỉ</th>
                            <th class="px-4 py-3">Ngày nhận</th>
                            <th class="px-4 py-3 text-right">Cập nhật</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($myOrders as $order)
                        @php $action = $nextAction[$order->trang_thai_don_hang] ?? null; @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-4">
                                <a href="{{ route('shipper.orders.show', $order) }}" class="font-bold text-teal-700 hover:underline block">
                                    {{ $order->ma_don_hang }}
                                </a>
                                <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-slate-900">{{ $order->ten_nguoi_nhan }}</div>
                                <div class="text-xs text-slate-600 mt-0.5">{{ $order->so_dien_thoai_nguoi_nhan }}</div>
                            </td>
                            <td class="px-4 py-4 max-w-[200px] truncate text-slate-600">
                                {{ $order->dia_chi_nguoi_nhan }}
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-500">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if($action)
                                <form method="POST" action="{{ route('shipper.orders.status', $order) }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="trang_thai_don_hang" value="{{ $action['value'] }}">
                                    <button type="submit" class="store-ocean-btn px-3 py-1.5 text-xs whitespace-nowrap" onclick="return confirm('{{ $action['label'] }}?')">
                                        {{ str_replace(['🚚 ','📍 ','✅ '], '', $action['label']) }}
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('shipper.orders.show', $order) }}" class="ml-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Chi tiết</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Bạn chưa đang giao đơn nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($myOrders->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">{{ $myOrders->links() }}</div>
            @endif
        </div>
    </section>

    {{-- Lịch sử giao --}}
    <section>
        <h2 class="text-lg font-bold text-slate-700 mb-3 flex items-center gap-2">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-slate-200 text-slate-700 text-xs font-bold">{{ $doneOrders->total() }}</span>
            Đơn đã hoàn thành / hủy
        </h2>
        <div class="store-filter-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3">Mã / Trạng thái</th>
                            <th class="px-4 py-3">Khách hàng</th>
                            <th class="px-4 py-3">Điện thoại</th>
                            <th class="px-4 py-3">Trạng thái TT</th>
                            <th class="px-4 py-3 text-right">Ngày cập nhật</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($doneOrders as $order)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('shipper.orders.show', $order) }}" class="font-bold text-slate-700 hover:underline block">
                                    {{ $order->ma_don_hang }}
                                </a>
                                <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ \App\Models\Order::statusBadgeClass($order->trang_thai_don_hang) }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $order->ten_nguoi_nhan }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $order->so_dien_thoai_nguoi_nhan }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-bold {{ \App\Models\Order::paymentStatusBadgeClass($order->trang_thai_thanh_toan) }}">
                                    {{ $order->paymentStatusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-xs text-slate-500">
                                {{ $order->updated_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-400">Không có dữ liệu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($doneOrders->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">{{ $doneOrders->links() }}</div>
            @endif
        </div>
    </section>
</div>
@endsection
