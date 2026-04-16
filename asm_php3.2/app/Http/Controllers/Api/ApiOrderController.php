<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\DonHangService;
use Illuminate\Http\Request;

class ApiOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['items.product', 'statusHistories', 'paymentTransactions'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
        return response()->json($orders);
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'statusHistories', 'paymentTransactions', 'shipper'])
            ->findOrFail($id);
        return response()->json($order);
    }

    public function store(CheckoutRequest $request, DonHangService $donHangService)
    {
        $validated = $request->validated();
        $order = $donHangService->taoDonHangTuGio($request->user(), $validated);
        return response()->json($order, 201);
    }

    public function cancel(CancelOrderRequest $request, $id, DonHangService $donHangService)
    {
        $order = Order::findOrFail($id);
        $donHangService->huyDonHang($order, $request->user(), $request->input('ghi_chu_huy'));
        return response()->json($order);
    }

    public function updateStatus(Request $request, $id, DonHangService $donHangService)
    {
        $request->validate([
            'trang_thai_don_hang' => 'required|in:pending,preparing,awaiting_carrier',
            'ghi_chu' => 'nullable|string|max:500',
        ]);
        
        $order = Order::findOrFail($id);
        $donHangService->capNhatTrangThai(
            $order,
            $request->trang_thai_don_hang,
            $request->user(),
            'Admin cap nhat trang thai',
            $request->ghi_chu
        );
        return response()->json($order);
    }

    public function confirmPayment(Request $request, $id, DonHangService $donHangService)
    {
        $request->validate([
            'ma_giao_dich' => 'nullable|string|max:255',
            'ghi_chu' => 'nullable|string|max:500',
        ]);
        
        $order = Order::findOrFail($id);
        $donHangService->xacNhanThanhToan(
            $order,
            $request->user(),
            $request->ma_giao_dich,
            $request->ghi_chu
        );
        return response()->json($order);
    }
}
