<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancelOrderRequest;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\DonHangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonHangController extends Controller
{
    public function formThanhToan(Request $request)
    {
        $cart = Cart::with(['items.variant.product', 'items.variant.images'])
            ->firstOrCreate(['user_id' => Auth::id()]);

        // Nếu user chọn items cụ thể (từ giỏ hàng qua checkbox)
        $selectedIds = $request->session()->get('checkout_item_ids', null);

        $items = $selectedIds
            ? $cart->items->whereIn('id', $selectedIds)->values()
            : $cart->items;

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors([
                'gio_hang' => 'Giỏ hàng đang trống, không thể thanh toán.',
            ]);
        }

        return view('store.don_hang.thanh_toan', compact('cart', 'items'));
    }

    /**
     * User chọn items trong giỏ rồi bấm "Thanh toán" → lưu session rồi redirect checkout
     */
    public function chonThanhToan(Request $request)
    {
        $ids = $request->input('item_ids', []);
        if (empty($ids)) {
            return back()->withErrors(['item_ids' => 'Vui lòng chọn ít nhất 1 sản phẩm.']);
        }
        $request->session()->put('checkout_item_ids', $ids);
        return redirect()->route('checkout.index');
    }

    public function datHang(CheckoutRequest $request, DonHangService $donHangService)
    {
        $validated = $request->validated();
        $order = $donHangService->taoDonHangTuGio($request->user(), $validated);

        // Xóa session items đã chọn
        $request->session()->forget('checkout_item_ids');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Đặt hàng thành công! Mã đơn: ' . $order->ma_don_hang);
    }

    public function danhSach(Request $request)
    {
        $query = Order::with(['items.review', 'shipper'])
            ->where('user_id', Auth::id())
            ->latest();

        if ($request->filled('trang_thai_don_hang')) {
            $query->where('trang_thai_don_hang', $request->trang_thai_don_hang);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('store.don_hang.danh_sach', compact('orders'));
    }

    public function chiTiet(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 403);

        $order->load([
            'items.product.variants.images',
            'items.review',
            'paymentTransactions.confirmer',
            'statusHistories.changer',
            'shipper',
        ]);

        return view('store.don_hang.chi_tiet', compact('order'));
    }

    public function huyDon(CancelOrderRequest $request, Order $order, DonHangService $donHangService)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 403);

        $donHangService->huyDonHang($order, $request->user(), $request->input('ghi_chu_huy'));

        return redirect()->route('orders.show', $order)->with('success', 'Đơn hàng đã được hủy.');
    }

    /**
     * Khách hàng xác nhận đã nhận hàng (sau khi shipper mark delivered)
     */
    public function xacNhanDaNhan(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 403);
        abort_unless($order->trang_thai_don_hang === Order::STATUS_DELIVERED, 422);

        $order->update(['customer_confirmed_at' => now()]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Cảm ơn bạn đã xác nhận nhận hàng!');
    }
}
