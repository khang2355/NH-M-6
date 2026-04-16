<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BienTheSanPhamController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\DanhMucController;
use App\Http\Controllers\DonHangController;
use App\Http\Controllers\GiaoHangController;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\LienHeController;
use App\Http\Controllers\LoaiBienTheController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuanLyDanhGiaController;
use App\Http\Controllers\QuanLyDonHangController;
use App\Http\Controllers\QuanLyHoanTraController;
use App\Http\Controllers\QuanLyLienHeController;
use App\Http\Controllers\QuanLyThanhToanController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\TaiKhoanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/dang_nhap', '/login');
Route::redirect('/dang_ky', '/register');

Route::get('/', [SanPhamController::class, 'trang_chu'])->name('home');
Route::get('/san_pham/{id}', [SanPhamController::class, 'hien_thi_chi_tiet'])->name('products.show');
Route::get('/danh_muc/{id}', [SanPhamController::class, 'danh_sach_theo_danh_muc'])->name('categories.show');
Route::get('/gioi_thieu', [PageController::class, 'gioi_thieu'])->name('gioi_thieu');
Route::get('/lien_he', [LienHeController::class, 'hien_thi_lien_he'])->name('contact.show');
Route::post('/lien_he', [LienHeController::class, 'gui_lien_he'])->name('contact.send');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = request()->user();

        if ($user?->role === 'admin') {
            return redirect('/quan_ly');
        }

        if ($user?->role === 'shipper') {
            return redirect()->route('shipper.orders.index');
        }

        return redirect()->route('orders.index');
    })->name('dashboard');

    Route::get('/gio_hang', [GioHangController::class, 'hien_thi_gio_hang'])->name('cart.index');
    Route::post('/gio_hang/them', [GioHangController::class, 'them_san_pham_gio_hang'])->name('cart.store');
    Route::post('/gio_hang/cap_nhat', [GioHangController::class, 'cap_nhat_gio_hang'])->name('cart.update');
    Route::delete('/gio_hang/xoa/{id}', [GioHangController::class, 'xoa_san_pham_gio_hang'])->name('cart.delete');
    Route::get('/gio_hang/tang/{id}', [GioHangController::class, 'tang'])->name('gio_hang.tang');
    Route::get('/gio_hang/giam/{id}', [GioHangController::class, 'giam'])->name('gio_hang.giam');
    Route::get('/gio_hang/tong_tien', [GioHangController::class, 'tinh_tong_tien'])->name('cart.total');

    Route::get('/thanh_toan', [DonHangController::class, 'formThanhToan'])->name('checkout.index');
    Route::post('/thanh_toan', [DonHangController::class, 'datHang'])->name('checkout.store');
    Route::post('/gio_hang/chon_thanh_toan', [DonHangController::class, 'chonThanhToan'])->name('checkout.select');

    Route::get('/don_hang', [DonHangController::class, 'danhSach'])->name('orders.index');
    Route::get('/don_hang/{order}', [DonHangController::class, 'chiTiet'])->name('orders.show');
    Route::post('/don_hang/{order}/huy', [DonHangController::class, 'huyDon'])->name('orders.cancel');
    Route::post('/don_hang/{order}/da_nhan', [DonHangController::class, 'xacNhanDaNhan'])->name('orders.confirm-received');
    Route::post('/don_hang/{order}/hoan_tra', [RefundController::class, 'store'])->name('orders.refund');

    Route::post('/danh_gia/{orderItem}', [DanhGiaController::class, 'themDanhGia'])->name('reviews.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/dang_xuat', [AuthenticatedSessionController::class, 'destroy'])->name('logout.alias');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/quan_ly', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/quan_ly_tai_khoan', [TaiKhoanController::class, 'danh_sach_tai_khoan'])->name('admin.users.index');
    Route::get('/quan_ly_tai_khoan/them', [TaiKhoanController::class, 'form_them_tai_khoan'])->name('admin.users.create');
    Route::post('/quan_ly_tai_khoan/them', [TaiKhoanController::class, 'them_tai_khoan'])->name('admin.users.store');
    Route::post('/quan_ly_tai_khoan/sua/{id}', [TaiKhoanController::class, 'sua_tai_khoan'])->name('admin.users.update');
    Route::match(['post', 'delete'], '/quan_ly_tai_khoan/xoa/{id}', [TaiKhoanController::class, 'xoa_tai_khoan'])->name('admin.users.delete');

    Route::get('/quan_ly_danh_muc', [DanhMucController::class, 'danh_sach_danh_muc'])->name('admin.categories.index');
    Route::post('/quan_ly_danh_muc/them', [DanhMucController::class, 'them_danh_muc'])->name('admin.categories.store');
    Route::post('/quan_ly_danh_muc/sua/{id}', [DanhMucController::class, 'sua_danh_muc'])->name('admin.categories.update');
    Route::match(['post', 'delete'], '/quan_ly_danh_muc/xoa/{id}', [DanhMucController::class, 'xoa_danh_muc'])->name('admin.categories.delete');

    Route::get('/quan_ly_loai_bien_the', [LoaiBienTheController::class, 'danh_sach_loai_bien_the'])->name('admin.variant-types.index');
    Route::post('/quan_ly_loai_bien_the/them', [LoaiBienTheController::class, 'them_loai_bien_the'])->name('admin.variant-types.store');
    Route::post('/quan_ly_loai_bien_the/sua/{id}', [LoaiBienTheController::class, 'sua_loai_bien_the'])->name('admin.variant-types.update');
    Route::match(['post', 'delete'], '/quan_ly_loai_bien_the/xoa/{id}', [LoaiBienTheController::class, 'xoa_loai_bien_the'])->name('admin.variant-types.delete');

    Route::get('/quan_ly_san_pham', [SanPhamController::class, 'danh_sach_san_pham'])->name('admin.products.index');
    Route::get('/quan_ly_san_pham/them', [SanPhamController::class, 'form_them_san_pham'])->name('admin.products.create');
    Route::post('/quan_ly_san_pham/them', [SanPhamController::class, 'them_san_pham'])->name('admin.products.store');
    Route::get('/quan_ly_san_pham/sua/{id}', [SanPhamController::class, 'form_sua_san_pham'])->name('admin.products.edit');
    Route::post('/quan_ly_san_pham/sua/{id}', [SanPhamController::class, 'sua_san_pham'])->name('admin.products.update');
    Route::match(['post', 'delete'], '/quan_ly_san_pham/xoa/{id}', [SanPhamController::class, 'xoa_san_pham'])->name('admin.products.delete');

    Route::get('/quan_ly_bien_the', [BienTheSanPhamController::class, 'danh_sach_bien_the'])->name('admin.variants.index');
    Route::post('/quan_ly_bien_the/them', [BienTheSanPhamController::class, 'them_bien_the'])->name('admin.variants.store');
    Route::post('/quan_ly_bien_the/sua/{id}', [BienTheSanPhamController::class, 'sua_bien_the'])->name('admin.variants.update');
    Route::match(['post', 'delete'], '/quan_ly_bien_the/xoa/{id}', [BienTheSanPhamController::class, 'xoa_bien_the'])->name('admin.variants.delete');
    Route::get('/quan_ly_bien_the/loai_theo_san_pham/{product_id}', [BienTheSanPhamController::class, 'lay_loai_bien_the_theo_san_pham'])->name('admin.variants.by-product');
    Route::get('/quan_ly_bien_the/loai_theo_danh_muc/{category_id}', [BienTheSanPhamController::class, 'lay_loai_bien_the_theo_danh_muc'])->name('admin.variants.by-category');

    Route::get('/quan_ly_banner', [BannerController::class, 'danh_sach_banner'])->name('admin.banners.index');
    Route::post('/quan_ly_banner/them', [BannerController::class, 'them_banner'])->name('admin.banners.store');
    Route::post('/quan_ly_banner/sua/{id}', [BannerController::class, 'sua_banner'])->name('admin.banners.update');
    Route::match(['post', 'delete'], '/quan_ly_banner/xoa/{id}', [BannerController::class, 'xoa_banner'])->name('admin.banners.delete');

    Route::get('/quan_ly_don_hang', [QuanLyDonHangController::class, 'danhSach'])->name('admin.orders.index');
    Route::get('/quan_ly_don_hang/{order}', [QuanLyDonHangController::class, 'chiTiet'])->name('admin.orders.show');
    Route::post('/quan_ly_don_hang/{order}/trang_thai', [QuanLyDonHangController::class, 'capNhatTrangThai'])->name('admin.orders.status');
    Route::post('/quan_ly_don_hang/{order}/gan_shipper', [QuanLyDonHangController::class, 'ganNhanVien'])->name('admin.orders.assign-shipper');
    Route::post('/quan_ly_don_hang/{order}/huy', [QuanLyDonHangController::class, 'huyDon'])->name('admin.orders.cancel');

    Route::get('/quan_ly_thanh_toan', [QuanLyThanhToanController::class, 'danhSach'])->name('admin.payments.index');
    Route::post('/quan_ly_thanh_toan/{order}/xac_nhan', [QuanLyThanhToanController::class, 'xacNhan'])->name('admin.payments.confirm');

    Route::get('/quan_ly_danh_gia', [QuanLyDanhGiaController::class, 'danhSach'])->name('admin.reviews.index');
    Route::post('/quan_ly_danh_gia/{review}/hien_thi', [QuanLyDanhGiaController::class, 'capNhatHienThi'])->name('admin.reviews.visibility');
    Route::post('/quan_ly_danh_gia/{review}/xoa', [QuanLyDanhGiaController::class, 'xoa'])->name('admin.reviews.delete');

    Route::get('/quan_ly_lien_he', [QuanLyLienHeController::class, 'danhSach'])->name('admin.contacts.index');
    Route::post('/quan_ly_lien_he/{contact}/xoa', [QuanLyLienHeController::class, 'xoa'])->name('admin.contacts.delete');
    Route::get('/quan_ly_hoan_tra', [QuanLyHoanTraController::class, 'index'])->name('admin.refunds.index');
    Route::post('/quan_ly_hoan_tra/{refund}/xu_ly', [QuanLyHoanTraController::class, 'xuLy'])->name('admin.refunds.process');
});

Route::prefix('giao_hang')->middleware(['auth', 'role:shipper'])->group(function () {
    Route::get('/', [GiaoHangController::class, 'danhSach'])->name('shipper.orders.index');
    Route::get('/{order}', [GiaoHangController::class, 'chiTiet'])->name('shipper.orders.show');
    Route::post('/{order}/nhan_don', [GiaoHangController::class, 'nhanDon'])->name('shipper.orders.accept');
    Route::post('/{order}/trang_thai', [GiaoHangController::class, 'capNhatTrangThai'])->name('shipper.orders.status');
    Route::post('/{order}/hoan_tra', [RefundController::class, 'store'])->name('shipper.orders.refund');
});

require __DIR__.'/auth.php';
