@extends('admin.layouts.app')
@section('title', 'Đánh giá')
@section('breadcrumb', 'Đánh giá')
@section('page_title', 'Quản lý đánh giá')

@section('content')
<div class="max-w-7xl mx-auto space-y-4 admin-fade-up">
    @forelse($reviews as $review)
    <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-lg shadow-slate-200/30">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-bold text-slate-900">{{ $review->product->ten ?? 'Sản phẩm đã xóa' }}</h3>
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $review->so_sao }}/5 sao</span>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $review->is_visible ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                        {{ $review->is_visible ? 'Đang hiển thị' : 'Đang ẩn' }}
                    </span>
                </div>
                <p class="mt-2 text-sm text-slate-500">Bởi {{ $review->user->name }} · Đơn {{ $review->order->ma_don_hang }} · {{ optional($review->reviewed_at)->format('d/m/Y H:i') }}</p>
                <p class="mt-3 text-slate-700">{{ $review->binh_luan ?: 'Không có bình luận.' }}</p>
            </div>
            <div class="flex gap-2">
                <form method="POST" action="/quan_ly_danh_gia/{{ $review->id }}/hien_thi">
                    @csrf
                    <input type="hidden" name="is_visible" value="{{ $review->is_visible ? 0 : 1 }}">
                    <button type="submit" class="admin-btn-ghost">{{ $review->is_visible ? 'Ẩn đánh giá' : 'Hiện đánh giá' }}</button>
                </form>
                <form method="POST" action="/quan_ly_danh_gia/{{ $review->id }}/xoa" onsubmit="return confirm('Xóa đánh giá này?')">
                    @csrf
                    <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Xóa</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-slate-500">Chưa có đánh giá.</div>
    @endforelse
    @if($reviews->hasPages())
    <div class="mt-4 border-t border-slate-200 pt-4">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection
