<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmPaymentRequest;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\DonHangService;
use Illuminate\Http\Request;

class QuanLyThanhToanController extends Controller
{
    public function danhSach(Request $request)
    {
        $query = PaymentTransaction::with(['order.user', 'confirmer'])->latest();

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        if ($request->filled('q')) {
            $tuKhoa = trim((string) $request->q);
            $query->where(function ($builder) use ($tuKhoa) {
                $builder->where('ma_giao_dich', 'like', '%'.$tuKhoa.'%')
                    ->orWhereHas('order', function ($orderQuery) use ($tuKhoa) {
                        $orderQuery->where('ma_don_hang', 'like', '%'.$tuKhoa.'%');
                    });
            });
        }

        $payments = $query->paginate(10)->withQueryString();
        $doanhThu = Order::where('trang_thai_don_hang', Order::STATUS_DELIVERED)
            ->where('trang_thai_thanh_toan', Order::PAYMENT_STATUS_PAID)
            ->sum('tong_thanh_toan');

        return view('admin.thanh_toan.danh_sach', compact('payments', 'doanhThu'));
    }

    public function xacNhan(ConfirmPaymentRequest $request, Order $order, DonHangService $donHangService)
    {
        $validated = $request->validated();

        $donHangService->xacNhanThanhToan(
            $order,
            $request->user(),
            $validated['ma_giao_dich'] ?? null,
            $validated['ghi_chu'] ?? null
        );

        return back()->with('success', 'Da xac nhan thanh toan.');
    }
}
