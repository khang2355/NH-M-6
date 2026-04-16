<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DonHangService;
use Illuminate\Http\Request;

class GiaoHangController extends Controller
{
    public function danhSach()
    {
        $availableOrders = Order::with(['user', 'items'])
            ->where('trang_thai_don_hang', Order::STATUS_AWAITING_CARRIER)
            ->whereNull('shipper_id')
            ->latest()
            ->paginate(10, ['*'], 'available_page')
            ->withQueryString();

        $myOrders = Order::with(['user', 'items'])
            ->where('shipper_id', auth()->id())
            ->whereNotIn('trang_thai_don_hang', [
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])
            ->latest()
            ->paginate(10, ['*'], 'my_page')
            ->withQueryString();

        $doneOrders = Order::with(['user', 'items'])
            ->where('shipper_id', auth()->id())
            ->whereIn('trang_thai_don_hang', [
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ])
            ->latest()
            ->paginate(10, ['*'], 'done_page')
            ->withQueryString();

        return view('shipper.don_hang.danh_sach', compact('availableOrders', 'myOrders', 'doneOrders'));
    }

    public function chiTiet(Order $order)
    {
        abort_unless(
            $order->shipper_id === auth()->id()
                || $order->trang_thai_don_hang === Order::STATUS_AWAITING_CARRIER,
            403
        );

        $order->load([
            'user',
            'items',
            'statusHistories.changer',
            'paymentTransactions',
        ]);

        return view('shipper.don_hang.chi_tiet', compact('order'));
    }

    public function nhanDon(Order $order, DonHangService $donHangService)
    {
        $donHangService->ganShipper($order, auth()->user(), auth()->user());

        return redirect()->route('shipper.orders.show', $order)
            ->with('success', 'Bạn đã nhận đơn ' . $order->ma_don_hang . ' thành công!');
    }

    public function capNhatTrangThai(Request $request, Order $order, DonHangService $donHangService)
    {
        $validated = $request->validate([
            'trang_thai_don_hang' => 'required|in:in_transit,out_for_delivery,delivered',
        ]);

        $donHangService->capNhatTrangThaiGiaoHang($order, $request->user(), $validated['trang_thai_don_hang']);

        return redirect()->route('shipper.orders.show', $order)
            ->with('success', 'Đã cập nhật tiến trình giao hàng.');
    }
}
