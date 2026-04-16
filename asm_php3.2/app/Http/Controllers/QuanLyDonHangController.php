<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignShipperRequest;
use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\DonHangService;
use Illuminate\Http\Request;

class QuanLyDonHangController extends Controller
{
    public function danhSach(Request $request)
    {
        $query = Order::with(['user', 'shipper', 'items', 'paymentTransactions'])
            ->latest();

        if ($request->filled('q')) {
            $tuKhoa = trim((string) $request->q);
            $query->where(function ($builder) use ($tuKhoa) {
                $builder->where('ma_don_hang', 'like', '%'.$tuKhoa.'%')
                    ->orWhere('ten_nguoi_nhan', 'like', '%'.$tuKhoa.'%')
                    ->orWhere('so_dien_thoai_nguoi_nhan', 'like', '%'.$tuKhoa.'%');
            });
        }

        if ($request->filled('trang_thai_don_hang')) {
            $query->where('trang_thai_don_hang', $request->trang_thai_don_hang);
        }

        if ($request->filled('trang_thai_thanh_toan')) {
            $query->where('trang_thai_thanh_toan', $request->trang_thai_thanh_toan);
        }

        $orders = $query->paginate(10)->withQueryString();
        $shippers = User::where('role', 'shipper')->orderBy('name')->get();

        return view('admin.don_hang.danh_sach', compact('orders', 'shippers'));
    }

    public function chiTiet(Order $order)
    {
        $order->load([
            'user',
            'shipper',
            'items',
            'statusHistories.changer',
            'paymentTransactions.confirmer',
        ]);
        $shippers = User::where('role', 'shipper')->orderBy('name')->get();

        return view('admin.don_hang.chi_tiet', compact('order', 'shippers'));
    }

    public function capNhatTrangThai(UpdateOrderStatusRequest $request, Order $order, DonHangService $donHangService)
    {
        $validated = $request->validated();
        $toStatus  = $validated['trang_thai_don_hang'];

        // Chặn can thiệp sau khi đã giao cho shipper
        if (in_array($order->trang_thai_don_hang, [
            Order::STATUS_ASSIGNED_TO_SHIPPER,
            Order::STATUS_IN_TRANSIT,
            Order::STATUS_OUT_FOR_DELIVERY,
            Order::STATUS_DELIVERED,
            Order::STATUS_CANCELLED,
        ], true)) {
            return back()->withErrors([
                'trang_thai_don_hang' => 'Không thể can thiệp đơn hàng sau khi đã giao cho nhân viên vận chuyển.',
            ]);
        }

        // Ràng buộc: chuyển sang "Chờ đơn vị vận chuyển" khi thanh toán CK
        // phải đã xác nhận thanh toán trước rồi mới chuyển tiếp
        if ($toStatus === Order::STATUS_AWAITING_CARRIER
            && $order->phuong_thuc_thanh_toan === Order::PAYMENT_METHOD_BANK_TRANSFER
            && $order->trang_thai_thanh_toan !== Order::PAYMENT_STATUS_PAID
        ) {
            return back()->withErrors([
                'trang_thai_don_hang' => 'Đơn chuyển khoản phải được xác nhận thanh toán trước khi bàn giao cho đơn vị vận chuyển.',
            ]);
        }

        $donHangService->capNhatTrangThai(
            $order,
            $toStatus,
            $request->user(),
            'Admin cập nhật trạng thái đơn',
            $validated['ghi_chu'] ?? null
        );

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }

    public function ganNhanVien(AssignShipperRequest $request, Order $order, DonHangService $donHangService)
    {
        $validated = $request->validated();

        $shipper = User::findOrFail($validated['shipper_id']);
        $donHangService->ganShipper($order, $shipper, $request->user());

        return back()->with('success', 'Da gan nhan vien giao hang.');
    }

    public function huyDon(CancelOrderRequest $request, Order $order, DonHangService $donHangService)
    {
        $donHangService->huyDonHang($order, $request->user(), $request->input('ghi_chu_huy'));

        return back()->with('success', 'Da huy don hang.');
    }
}
