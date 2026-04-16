<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RefundRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RefundController extends Controller
{
    /**
     * Khách hàng / Shipper tạo yêu cầu hoàn trả
     */
    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'ly_do_loai' => 'required|in:customer_refused,not_received,wrong_item,damaged,other',
            'ly_do'      => 'nullable|string|max:1000',
        ]);

        // Nếu shipper click "khách từ chối nhận" thì ly_do_loai = customer_refused
        $isShipper = Auth::user()->role === 'shipper';
        if ($isShipper) {
            abort_unless($order->shipper_id === Auth::id(), 403);
        } else {
            abort_unless($order->user_id === Auth::id(), 403);
            abort_unless($order->canRequestRefund(), 422, 'Đơn hàng không thể yêu cầu hoàn trả ở trạng thái hiện tại.');
        }

        // Không cho tạo trùng
        if ($order->refundRequests()->where('trang_thai', 'pending')->exists()) {
            return back()->withErrors(['refund' => 'Đơn hàng đã có yêu cầu hoàn trả đang chờ xử lý.']);
        }

        $order->refundRequests()->create([
            'user_id'   => $order->user_id,
            'shipper_id' => $isShipper ? Auth::id() : null,
            'ly_do_loai' => $validated['ly_do_loai'],
            'ly_do'      => $validated['ly_do'],
            'trang_thai' => 'pending',
        ]);

        // Nếu shipper báo khách từ chối → đổi trạng thái đơn về cancelled
        if ($isShipper && $validated['ly_do_loai'] === 'customer_refused') {
            $order->update(['trang_thai_don_hang' => Order::STATUS_CANCELLED]);
        }

        $redirectRoute = $isShipper
            ? route('shipper.orders.show', $order)
            : route('orders.show', $order);

        return redirect($redirectRoute)->with('success', 'Yêu cầu hoàn trả đã được gửi. Admin sẽ xử lý sớm nhất có thể.');
    }
}
