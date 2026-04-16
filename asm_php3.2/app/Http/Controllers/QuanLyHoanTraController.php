<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RefundRequest;
use Illuminate\Http\Request;

class QuanLyHoanTraController extends Controller
{
    public function index(Request $request)
    {
        $query = RefundRequest::with(['order.user', 'user', 'shipper', 'processedBy'])
            ->latest();

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $refunds = $query->paginate(10)->withQueryString();

        $pendingCount    = RefundRequest::where('trang_thai', 'pending')->count();
        $processedCount  = RefundRequest::where('trang_thai', 'processed')->count();

        return view('admin.hoan_tra.index', compact('refunds', 'pendingCount', 'processedCount'));
    }

    public function xuLy(Request $request, RefundRequest $refund)
    {
        $validated = $request->validate([
            'ghi_chu_admin' => 'nullable|string|max:1000',
            'da_hoan_tien'  => 'boolean',
        ]);

        $refund->update([
            'trang_thai'    => 'processed',
            'processed_by'  => auth()->id(),
            'processed_at'  => now(),
            'ghi_chu_admin' => $validated['ghi_chu_admin'] ?? null,
            'da_hoan_tien'  => $request->boolean('da_hoan_tien'),
            'hoan_tien_at'  => $request->boolean('da_hoan_tien') ? now() : null,
        ]);

        // Nếu đánh dấu hoàn tiền và đơn chưa hủy → hủy đơn
        $order = $refund->order;
        if ($order->trang_thai_don_hang !== Order::STATUS_CANCELLED) {
            $order->update(['trang_thai_don_hang' => Order::STATUS_CANCELLED]);
        }

        return back()->with('success', 'Đã xử lý yêu cầu hoàn trả.');
    }
}
