@extends('layouts.store')
@section('title', 'Thanh toán')

@section('content')
@php
    $tong = $items->sum(fn ($item) => $item->so_luong * $item->variant->gia_thanh_toan($item->variant->product));
@endphp
<div class="container mx-auto px-4 lg:px-8 py-8 lg:py-12">
    <div class="grid grid-cols-1 xl:grid-cols-[1.5fr,0.9fr] gap-8">
        <div class="store-filter-card p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Thông tin nhận hàng</h1>
            <p class="mt-1 text-sm text-slate-500">Vui lòng điền đầy đủ thông tin để nhận hàng.</p>

            <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 space-y-5"
                  x-data="{ method: '{{ old('phuong_thuc_thanh_toan', 'cod') }}' }">
                @csrf

                {{-- Họ tên & Email --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Họ tên người nhận *</label>
                        <input class="store-field @error('ten_nguoi_nhan') border-rose-400 bg-rose-50 @enderror"
                               type="text" name="ten_nguoi_nhan"
                               value="{{ old('ten_nguoi_nhan', auth()->user()->name) }}"
                               placeholder="Họ tên người nhận" required>
                        @error('ten_nguoi_nhan')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email người nhận *</label>
                        <input class="store-field @error('email_nguoi_nhan') border-rose-400 bg-rose-50 @enderror"
                               type="email" name="email_nguoi_nhan"
                               value="{{ old('email_nguoi_nhan', auth()->user()->email) }}"
                               placeholder="Email" required>
                        @error('email_nguoi_nhan')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Số điện thoại --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Số điện thoại *</label>
                    <input class="store-field @error('so_dien_thoai_nguoi_nhan') border-rose-400 bg-rose-50 @enderror"
                           type="text" name="so_dien_thoai_nguoi_nhan"
                           value="{{ old('so_dien_thoai_nguoi_nhan', auth()->user()->so_dien_thoai) }}"
                           placeholder="Số điện thoại liên hệ" required>
                    @error('so_dien_thoai_nguoi_nhan')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Địa chỉ --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Địa chỉ giao hàng *</label>
                    <textarea class="store-field min-h-24 @error('dia_chi_nguoi_nhan') border-rose-400 bg-rose-50 @enderror"
                              name="dia_chi_nguoi_nhan"
                              placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"
                              required>{{ old('dia_chi_nguoi_nhan') }}</textarea>
                    @error('dia_chi_nguoi_nhan')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ghi chú --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ghi chú cho cửa hàng</label>
                    <textarea class="store-field min-h-20" name="ghi_chu"
                              placeholder="Yêu cầu đặc biệt, giờ nhận hàng...">{{ old('ghi_chu') }}</textarea>
                </div>

                {{-- Phương thức thanh toán --}}
                <div class="rounded-3xl border border-slate-200 p-5 space-y-3">
                    <div class="text-sm font-bold text-slate-900">Hình thức thanh toán *</div>

                    <label class="flex items-start gap-3 rounded-2xl border-2 p-4 cursor-pointer transition-all"
                           :class="method === 'cod' ? 'border-teal-400 bg-teal-50/50' : 'border-slate-200 bg-white'">
                        <input type="radio" name="phuong_thuc_thanh_toan" value="cod"
                               x-model="method" class="mt-1 accent-teal-600">
                        <span>
                            <span class="block font-bold text-slate-900">COD — Thanh toán khi nhận hàng</span>
                            <span class="block text-sm text-slate-500 mt-0.5">Bạn trả tiền mặt khi shipper giao hàng đến. Trạng thái thanh toán sẽ tự cập nhật khi giao xong.</span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 rounded-2xl border-2 p-4 cursor-pointer transition-all"
                           :class="method === 'bank_transfer' ? 'border-teal-400 bg-teal-50/50' : 'border-slate-200 bg-white'">
                        <input type="radio" name="phuong_thuc_thanh_toan" value="bank_transfer"
                               x-model="method" class="mt-1 accent-teal-600">
                        <span>
                            <span class="block font-bold text-slate-900">Chuyển khoản ngân hàng</span>
                            <span class="block text-sm text-slate-500 mt-0.5">Đơn ở trạng thái <strong>Chờ xác nhận</strong> cho đến khi admin xác nhận đã nhận thanh toán.</span>
                        </span>
                    </label>

                    {{-- Thông tin CK + QR (chỉ hiện khi chọn bank_transfer) --}}
                    <div x-show="method === 'bank_transfer'" x-cloak
                         class="rounded-2xl bg-amber-50 border border-amber-200 p-4 space-y-4">
                        <div class="text-sm font-bold text-amber-800">Thông tin chuyển khoản</div>

                        {{-- QR Code VietQR --}}
                        <div class="flex flex-col sm:flex-row items-center gap-5">
                            <div class="shrink-0 rounded-2xl overflow-hidden border-2 border-amber-200 shadow-lg bg-white p-2">
                                <img src="https://img.vietqr.io/image/VCB-1049308165-compact2.png?accountName=NGUYEN+DUC+KIEN"
                                     alt="QR chuyển khoản Vietcombank"
                                     class="w-44 h-44 object-contain">
                            </div>
                            <div class="space-y-1.5 text-sm">
                                <div class="flex gap-2"><span class="text-slate-500 w-28 shrink-0">Ngân hàng:</span><strong class="text-slate-900">Vietcombank (VCB)</strong></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-28 shrink-0">Số tài khoản:</span><strong class="text-teal-700 text-base font-bold">1049308165</strong></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-28 shrink-0">Chủ tài khoản:</span><strong class="text-slate-900">NGUYEN DUC KIEN</strong></div>
                                <div class="flex gap-2"><span class="text-slate-500 w-28 shrink-0">Nội dung CK:</span><strong class="text-slate-900">Họ tên + SĐT</strong></div>
                                <div class="mt-2 rounded-xl bg-amber-100 px-3 py-2 text-xs text-amber-800">
                                    💡 Đơn hàng sẽ ở trạng thái <strong>Chờ xác nhận</strong> cho đến khi Admin xác nhận đã nhận thanh toán.
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-amber-200">
                            <div>
                                <label class="block text-xs font-semibold text-amber-700 mb-1">Mã giao dịch (nếu có)</label>
                                <input class="store-field @error('ma_giao_dich') border-rose-400 @enderror"
                                       type="text" name="ma_giao_dich"
                                       value="{{ old('ma_giao_dich') }}"
                                       placeholder="Mã giao dịch ngân hàng">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-amber-700 mb-1">Ghi chú thanh toán</label>
                                <input class="store-field"
                                       type="text" name="ghi_chu_thanh_toan"
                                       value="{{ old('ghi_chu_thanh_toan') }}"
                                       placeholder="VD: Đã CK lúc 9h sáng">
                            </div>
                        </div>
                    </div>

                    @error('phuong_thuc_thanh_toan')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="store-ocean-btn w-full store-shine">
                    Đặt hàng ngay
                </button>
            </form>
        </div>

        {{-- Tóm tắt đơn --}}
        <div class="space-y-5">
            <div class="store-filter-card p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Đơn hàng của bạn</h2>
                <div class="space-y-3">
                    @foreach($items as $item)
                    <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 px-4 py-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-900 truncate">{{ $item->variant->product->ten }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                @foreach($item->variant->gia_tri_bien_the as $key => $value)
                                    <span>{{ $key }}: {{ $value }}</span>@if(!$loop->last) · @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="text-right text-sm shrink-0">
                            <div class="text-slate-500">{{ $item->so_luong }} x {{ number_format($item->variant->gia_thanh_toan($item->variant->product)) }}đ</div>
                            <div class="font-bold text-slate-900">{{ number_format($item->so_luong * $item->variant->gia_thanh_toan($item->variant->product)) }}đ</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="store-summary-bar rounded-3xl bg-gradient-to-br from-slate-900 to-teal-900 text-white p-6 shadow-xl shadow-slate-900/20">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-teal-100">
                        <span>Tổng hàng</span>
                        <span>{{ number_format($tong) }}đ</span>
                    </div>
                    <div class="flex justify-between text-teal-100">
                        <span>Phí vận chuyển</span>
                        <span class="text-emerald-400 font-semibold">Miễn phí</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 border-t border-white/20">
                        <span class="font-bold text-white">Tổng thanh toán</span>
                        <span class="text-3xl font-bold">{{ number_format($tong) }}đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
