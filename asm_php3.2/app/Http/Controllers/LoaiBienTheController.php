<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreVariantTypeRequest;
use App\Http\Requests\UpdateVariantTypeRequest;
use Illuminate\Http\Request;
use App\Models\VariantType;

class LoaiBienTheController extends Controller
{
    public function danh_sach_loai_bien_the()
    {
        $loaiBienThes = VariantType::paginate(10);
        return view('admin.loai_bien_the.danh_sach', compact('loaiBienThes'));
    }
    public function them_loai_bien_the(StoreVariantTypeRequest $request)
    {
        VariantType::create($request->only('ten'));
        return back()->with('success', 'Thêm loại biến thể thành công');
    }
    public function sua_loai_bien_the(UpdateVariantTypeRequest $request, $id)
    {
        $loaiBienThe = VariantType::findOrFail($id);
        $loaiBienThe->update($request->only('ten'));
        return back()->with('success', 'Cập nhật thành công');
    }
    public function xoa_loai_bien_the($id)
    {
        $loaiBienThe = VariantType::withCount('categories')->findOrFail($id);
        if ($loaiBienThe->categories_count > 0) {
            return back()->withErrors(['xoa' => 'Khong the xoa loai bien the da gan danh muc.']);
        }

        $loaiBienThe->delete();
        return back()->with('success', 'Xóa thành công');
    }
}
