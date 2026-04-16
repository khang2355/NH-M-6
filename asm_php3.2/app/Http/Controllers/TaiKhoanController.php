<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TaiKhoanController extends Controller
{
    public function danh_sach_tai_khoan(Request $request)
    {
        $query = User::orderBy('id');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($b) use ($q) {
                $b->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%")
                  ->orWhere('so_dien_thoai', 'like', "%$q%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.tai_khoan.index', compact('users'));
    }

    public function form_them_tai_khoan()
    {
        return view('admin.tai_khoan.create');
    }

    public function them_tai_khoan(StoreUserRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'so_dien_thoai' => $request->so_dien_thoai,
            'role' => $request->role,
        ]);

        return redirect('/quan_ly_tai_khoan')->with('success', 'Thêm tài khoản thành công');
    }

    public function sua_tai_khoan(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->only('name', 'email', 'role', 'so_dien_thoai');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        return back()->with('success', 'Cập nhật tài khoản thành công');
    }

    public function xoa_tai_khoan($id)
    {
        if ((int) $id === auth()->id()) {
            return back()->withErrors(['xoa' => 'Không thể xóa chính tài khoản đang đăng nhập.']);
        }
        $user = User::withCount(['orders', 'assignedOrders'])->findOrFail($id);
        if ($user->orders_count > 0 || $user->assignedOrders_count > 0) {
            return back()->withErrors(['xoa' => 'Khong the xoa tai khoan da phat sinh don hang hoac duoc gan giao hang.']);
        }

        $user->delete();

        return back()->with('success', 'Xóa tài khoản thành công');
    }
}
