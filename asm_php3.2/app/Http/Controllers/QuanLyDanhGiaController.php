<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class QuanLyDanhGiaController extends Controller
{
    public function danhSach(Request $request)
    {
        $query = Review::with(['user', 'product', 'order'])->latest();
        if ($request->filled('is_visible')) {
            $query->where('is_visible', (bool)$request->is_visible);
        }
        $reviews = $query->paginate(10)->withQueryString();

        return view('admin.danh_gia.danh_sach', compact('reviews'));
    }

    public function capNhatHienThi(Request $request, Review $review)
    {
        $request->validate([
            'is_visible' => 'required|boolean',
        ]);

        $review->update([
            'is_visible' => (bool) $request->boolean('is_visible'),
        ]);

        return back()->with('success', 'Da cap nhat trang thai hien thi danh gia.');
    }

    public function xoa(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Da xoa danh gia.');
    }
}
