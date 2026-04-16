<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;

class DanhGiaController extends Controller
{
    public function themDanhGia(Request $request, OrderItem $orderItem)
    {
        $request->validate([
            'so_sao' => 'required|integer|min:1|max:5',
            'binh_luan' => 'nullable|string|max:1000',
        ]);

        $orderItem->load(['order', 'product']);

        abort_unless($orderItem->order && (int) $orderItem->order->user_id === (int) $request->user()->id, 403);
        abort_unless($orderItem->order->canBeReviewed(), 403);

        $daDanhGia = Review::where('order_item_id', $orderItem->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($daDanhGia) {
            return back()->withErrors([
                'danh_gia' => 'Ban da danh gia san pham nay roi.',
            ]);
        }

        Review::create([
            'order_id' => $orderItem->order_id,
            'order_item_id' => $orderItem->id,
            'product_id' => $orderItem->product_id,
            'user_id' => $request->user()->id,
            'so_sao' => $request->integer('so_sao'),
            'binh_luan' => $request->input('binh_luan'),
            'is_visible' => true,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Cam on ban da gui danh gia.');
    }
}
