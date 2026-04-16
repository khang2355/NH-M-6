@extends('admin.layouts.app')
@section('title', 'Yêu cầu hoàn trả')
@section('breadcrumb', 'Hoàn trả')
@section('page_title', 'Yêu cầu hủy / Hoàn trả')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 admin-fade-up">
    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="admin-table-card p-5 flex items-center gap-4">
            <div class="h-12 w-12 rounded-2xl flex items-center justify-center text-amber-600" style="background:#fef3c7">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-slate-900">{{ $pendingCount }}</div>
                <div class="text-sm text-slate-500">Chờ xử lý</div>
            </div>
        </div>
        <div class="admin-table-card p-5 flex items-center gap-4">
            <div class="h-12 w-12 rounded-2xl flex items-center justify-center text-emerald-600" style="background:#d1fae5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-bold text-slate-900">{{ $processedCount }}</div>
                <div class="text-sm text-slate-500">Đã xử lý</div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex gap-3">
        <select name="trang_thai" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-sky-500 outline-none" onchange="this.form.submit()">
            <option value="">Tất cả trạng thái</option>
            <option value="pending"   {{ request('trang_thai') === 'pending'    ? 'selected' : '' }}>Chờ xử lý</option>
            <option value="processed" {{ request('trang_thai') === 'processed'  ? 'selected' : '' }}>Đã xử lý</option>
        </select>
    </form>

    {{-- Table --}}
    <div class="admin-table-card">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Đơn hàng</th>
                        <th class="px-4 py-3">Khách hàng</th>
                        <th class="px-4 py-3">Lý do</th>
                        <th class="px-4 py-3">Nguồn</th>
                        <th class="px-4 py-3">Trạng thái TT</th>
                        <th class="px-4 py-3">Ngày gửi</th>
                        <th class="px-4 py-3">Xử lý</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($refunds as $r)
                    <tr class="hover:bg-slate-50/60 transition" x-data="{ open: false }">
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $r->id }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.orders.show', $r->order) }}"
                               class="font-bold text-indigo-700 hover:underline">
                                {{ $r->order->ma_don_hang }}
                            </a>
                            <div class="text-xs text-slate-400">{{ number_format($r->order->tong_thanh_toan) }}đ</div>
                            @if($r->order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PAID)
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded">Đã TT</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-800">{{ $r->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $r->user->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-800">{{ $r->lyDoLabel() }}</div>
                            @if($r->ly_do)
                            <div class="text-xs text-slate-500 max-w-[180px]">{{ $r->ly_do }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($r->shipper_id)
                            <span class="px-2 py-1 rounded-lg bg-violet-50 text-violet-700 font-bold">Shipper</span>
                            <div class="text-slate-500 mt-0.5">{{ $r->shipper?->name }}</div>
                            @else
                            <span class="px-2 py-1 rounded-lg bg-sky-50 text-sky-700 font-bold">Khách</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($r->trang_thai === 'pending')
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">Chờ xử lý</span>
                            @else
                            <div class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Đã xử lý</div>
                            @if($r->da_hoan_tien)
                            <div class="text-xs text-emerald-700 mt-0.5">✓ Đã hoàn tiền</div>
                            @endif
                            <div class="text-xs text-slate-400 mt-0.5">{{ $r->processed_at?->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @if($r->trang_thai === 'pending')
                            <details class="group relative">
                                <summary class="admin-btn-compact cursor-pointer list-none">Xử lý</summary>
                                <div class="absolute z-50 right-0 top-full mt-2 w-[min(100vw-2rem,26rem)] bg-white border border-slate-200 rounded-3xl shadow-2xl shadow-indigo-400/30 overflow-hidden animate-[adminFadeUp_0.25s_ease-out]">
                                    <div class="bg-gradient-to-r from-slate-50 to-indigo-50 px-6 py-4 border-b border-slate-200">
                                        <h3 class="font-bold text-slate-900">Xử lý yêu cầu #{{ $r->id }}</h3>
                                        <p class="text-xs text-slate-500 mt-1 font-medium">Đơn: {{ $r->order->ma_don_hang }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.refunds.process', $r) }}" class="space-y-4 p-5">
                                        @csrf
                                        <div>
                                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2 block">Ghi chú xử lý</label>
                                            <textarea name="ghi_chu_admin" rows="4" required
                                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-none placeholder:text-slate-400"
                                                placeholder="VD: Đã liên hệ khách, xác nhận hoàn tiền, chuyển khoản vào TK..."></textarea>
                                        </div>
                                        @if($r->order->trang_thai_thanh_toan === \App\Models\Order::PAYMENT_STATUS_PAID)
                                        <label class="flex items-start gap-3 cursor-pointer bg-emerald-50 px-4 py-3 rounded-2xl border-2 border-emerald-100 hover:bg-emerald-100 hover:border-emerald-200 transition">
                                            <input type="checkbox" name="da_hoan_tien" value="1" class="w-5 h-5 accent-emerald-600 mt-1" style="cursor: pointer;">
                                            <span class="font-semibold text-emerald-700 text-sm leading-snug">Xác nhận đã hoàn tiền cho khách hàng</span>
                                        </label>
                                        @endif
                                        <div class="flex gap-2 pt-3 border-t border-slate-200">
                                            <button type="submit" class="flex-1 admin-btn-primary">
                                                <span class="inline-flex items-center gap-2">
                                                    ✓ Xác nhận xử lý
                                                </span>
                                            </button>
                                            <button type="button" onclick="this.closest('details').removeAttribute('open')" class="admin-btn-ghost">Hủy</button>
                                        </div>
                                    </form>
                                </div>
                            </details>
                            @else
                            <div class="text-xs">
                                <div class="font-medium text-emerald-700 bg-emerald-50 px-2 py-1 rounded-lg inline-block">Đã xử lý</div>
                                <div class="text-slate-500 text-xs mt-1">{{ $r->processedBy?->name ?? '—' }}</div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400">Không có yêu cầu nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($refunds->hasPages())
        <div class="px-4 py-3 border-t border-slate-100">{{ $refunds->links() }}</div>
        @endif
    </div>
</div>
@endsection
