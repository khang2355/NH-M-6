<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'san_pham' => Product::count(),
            'danh_muc' => Category::count(),
            'bien_the' => ProductVariant::count(),
            'banner' => Banner::count(),
            'tai_khoan' => User::count(),
            'lien_he' => Contact::count(),
            'don_hang' => Order::count(),
            'danh_gia' => Review::count(),
            'doanh_thu' => Order::where('trang_thai_don_hang', Order::STATUS_DELIVERED)
                ->sum('tong_thanh_toan'),
        ];

        $san_pham_moi = Product::with('category')->latest()->take(5)->get();

        return view('admin.dashboard_main', compact('stats', 'san_pham_moi'));
    }
}
