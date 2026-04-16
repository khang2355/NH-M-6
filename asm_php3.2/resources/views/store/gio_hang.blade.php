@extends('layouts.store')
@section('title', 'Giỏ hàng — E-Shop')

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12 max-w-4xl">
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Giỏ hàng</h1>
        <p class="mt-2 text-slate-600 text-sm"><a href="/" class="text-sky-700 font-semibold underline hover:text-sky-900 transition-colors">← Tiếp tục mua</a></p>
    </header>

    @if($items->isEmpty())
    <div class="store-filter-card p-12 text-center">
        <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-sky-100 text-sky-600 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        </div>
        <p class="text-lg font-semibold text-slate-800">Giỏ hàng trống</p>
        <p class="text-slate-500 text-sm mt-1 mb-6">Thêm sản phẩm từ cửa hàng.</p>
        <a href="/" class="store-ocean-btn no-underline">Cửa hàng</a>
    </div>
    @else
    {{-- Alpine state cho giỏ hàng --}}
    @php
        $itemData = $items->map(fn($item) => [
            'id'    => $item->id,
            'total' => (int)($item->variant->gia_thanh_toan($item->variant->product) * $item->so_luong),
        ])->keyBy('id');
    @endphp
    <div x-data="{
            selected: {{ $items->pluck('id')->toJson() }},
            prices: {{ $itemData->toJson() }},
            get total() {
                let t = 0;
                this.selected.forEach(id => { if (this.prices[id]) t += this.prices[id].total; });
                return t;
            },
            fmt(n) { return new Intl.NumberFormat('vi-VN').format(n) + 'đ'; }
        }">

        {{-- Chọn tất cả --}}
        <div class="flex items-center justify-between mb-4 px-1">
            <label class="flex items-center gap-2.5 cursor-pointer text-sm font-semibold text-slate-700 select-none">
                <input type="checkbox" class="w-4 h-4 accent-teal-600 cursor-pointer"
                       :checked="selected.length === {{ $items->count() }}"
                       @change="selected = $event.target.checked ? {{ $items->pluck('id')->toJson() }} : []">
                Chọn tất cả
            </label>
            <a href="/" class="text-sm font-semibold text-teal-700 hover:underline">← Tiếp tục mua</a>
        </div>

        {{-- Danh sách sản phẩm --}}
        <div class="space-y-3 mb-6">
            @foreach($items as $item)
            @php
                $p        = $item->variant->product;
                $dongGia  = $item->variant->gia_thanh_toan($p);
                $imgPath  = $item->variant->images->first()?->hinh_anh
                            ?? $p->variants->first()?->images->first()?->hinh_anh;
                $imgUrl   = $imgPath ? url_anh_public($imgPath) : '';
                $maxSl    = max(1, (int) $item->variant->so_luong);
            @endphp
            <div class="store-filter-card transition-all duration-200"
                 :class="selected.includes({{ $item->id }}) ? 'ring-2 ring-teal-400' : 'ring-1 ring-slate-200'">
                <div class="flex items-center gap-3 p-4">
                    {{-- Checkbox --}}
                    <input type="checkbox" class="w-5 h-5 accent-teal-600 cursor-pointer shrink-0"
                           x-model.number="selected" value="{{ $item->id }}">

                    {{-- Ảnh --}}
                    <a href="/san_pham/{{ $item->variant->product_id }}"
                       class="shrink-0 w-20 h-20 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center hover:border-teal-300 transition-colors">
                        @if($imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $p->ten }}" class="w-full h-full object-contain">
                        @else
                        <span class="text-[10px] text-slate-400 text-center px-1">Chưa có ảnh</span>
                        @endif
                    </a>

                    {{-- Thông tin --}}
                    <div class="flex-1 min-w-0">
                        <a href="/san_pham/{{ $item->variant->product_id }}"
                           class="font-bold text-slate-900 hover:text-teal-700 transition-colors line-clamp-1 text-sm sm:text-base">{{ $p->ten }}</a>
                        <div class="mt-1 flex flex-wrap gap-1">
                            @foreach($item->variant->gia_tri_bien_the as $k => $v)
                            <span class="text-[11px] px-2 py-0.5 rounded-lg bg-slate-100 text-slate-600 border border-slate-200 font-medium">{{ $k }}: {{ $v }}</span>
                            @endforeach
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Đơn giá: <span class="font-semibold text-slate-800">{{ number_format($dongGia) }}đ</span></p>
                    </div>

                    {{-- Số lượng + giá + xóa --}}
                    <div class="shrink-0 flex flex-col items-end gap-2">
                        <p class="text-base font-bold text-teal-700 tabular-nums">{{ number_format($dongGia * $item->so_luong) }}đ</p>

                        {{-- Stepper dùng GET link thay vì nested form --}}
                        <div class="flex items-center gap-1">
                            <a href="{{ route('gio_hang.giam', $item->id) }}"
                               class="store-qty-btn inline-flex items-center justify-center {{ $item->so_luong <= 1 ? 'opacity-30 pointer-events-none' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                            </a>
                            <span class="w-8 text-center text-sm font-bold tabular-nums text-slate-900">{{ $item->so_luong }}</span>
                            <a href="{{ route('gio_hang.tang', $item->id) }}"
                               class="store-qty-btn inline-flex items-center justify-center {{ $item->so_luong >= $maxSl ? 'opacity-30 pointer-events-none' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                            </a>
                        </div>

                        <form action="/gio_hang/xoa/{{ $item->id }}" method="POST" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Xóa sản phẩm này?')"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-rose-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Summary + Checkout --}}
        <div class="rounded-2xl bg-gradient-to-r from-teal-700 to-teal-900 text-white p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xl shadow-teal-900/20">
            <div>
                <p class="text-teal-200 text-xs font-medium mb-0.5">Tổng sản phẩm chọn (<span x-text="selected.length" class="font-bold text-white"></span> món)</p>
                <p class="text-2xl sm:text-3xl font-bold tabular-nums" x-text="fmt(total)">0đ</p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="/" class="inline-flex items-center gap-1 rounded-2xl border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 transition">Tiếp tục mua</a>
                <form method="POST" action="{{ route('checkout.select') }}" class="m-0">
                    @csrf
                    <template x-for="id in selected" :key="id">
                        <input type="hidden" name="item_ids[]" :value="id">
                    </template>
                    <button type="submit"
                            :disabled="selected.length === 0"
                            class="store-ocean-btn"
                            :class="selected.length === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                            x-text="selected.length === 0 ? 'Chọn sản phẩm...' : 'Thanh toán (' + selected.length + ' món)'">
                        Thanh toán
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(isset($goiY) && $goiY->isNotEmpty())
    <section class="mt-14">
        <h2 class="text-xl font-bold text-slate-900 mb-1">Có thể bạn thích</h2>
        <p class="text-sm text-slate-500 mb-5">Gợi ý theo danh mục.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($goiY as $sp)
            @php
                $thumb    = $sp->variants->first()?->images->first()?->hinh_anh;
                $thumbUrl = $thumb ? url_anh_public($thumb) : '';
                $bv       = $sp->variants->firstWhere('so_luong', '>', 0) ?? $sp->variants->first();
            @endphp
            <div class="store-filter-card p-4 flex gap-4 hover:shadow-lg hover:border-sky-200/80 transition-all duration-300">
                <a href="/san_pham/{{ $sp->id }}" class="w-20 h-20 shrink-0 rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden border border-slate-100 hover:scale-[1.02] transition-transform">
                    @if($thumbUrl)
                    <img src="{{ $thumbUrl }}" alt="" class="max-w-full max-h-full object-contain">
                    @endif
                </a>
                <div class="flex-1 min-w-0 flex flex-col">
                    <a href="/san_pham/{{ $sp->id }}" class="font-bold text-slate-900 hover:text-sky-700 text-sm line-clamp-2 transition-colors">{{ $sp->ten }}</a>
                    <p class="text-sm font-semibold text-sky-700 mt-1">{{ $sp->khoang_gia_hien_thi() }}</p>
                    <div class="mt-auto pt-3 flex flex-wrap gap-2">
                        @auth
                        @if($bv && $bv->so_luong > 0)
                        <form method="POST" action="/gio_hang/them" class="inline m-0">
                            @csrf
                            <input type="hidden" name="product_variant_id" value="{{ $bv->id }}">
                            <input type="hidden" name="so_luong" value="1">
                            <button type="submit" class="store-ocean-icon-btn" title="Thêm nhanh">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                            </button>
                        </form>
                        @endif
                        @endauth
                        <a href="/san_pham/{{ $sp->id }}" class="store-ghost-icon-btn" title="Chi tiết">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @endif
</div>
@endsection
