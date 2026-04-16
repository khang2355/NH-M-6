<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\VariantType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DanhMucController extends Controller
{
    public function danh_sach_danh_muc(Request $request)
    {
        $query = Category::with('variantTypes')->orderBy('id');
        if ($request->filled('q')) {
            $query->where('ten', 'like', '%' . trim($request->q) . '%');
        }
        $danhmucs     = $query->paginate(10)->withQueryString();
        $loaiBienThes = VariantType::all();
        return view('admin.danh_muc.danh_sach', compact('danhmucs', 'loaiBienThes'));
    }
    public function them_danh_muc(StoreCategoryRequest $request)
    {
        $data = $request->only('ten', 'mo_ta');
        if ($request->hasFile('hinh_anh')) {
            $data['hinh_anh'] = $request->file('hinh_anh')->store('categories', 'public');
        }
        $danhmuc = Category::create($data);
        $danhmuc->variantTypes()->sync($request->variant_types);
        return back()->with('success', 'Thêm danh mục thành công');
    }
    public function sua_danh_muc(UpdateCategoryRequest $request, $id)
    {
        $danhmuc = Category::findOrFail($id);
        $data = $request->only('ten', 'mo_ta');
        if ($request->hasFile('hinh_anh')) {
            if ($danhmuc->hinh_anh) {
                Storage::disk('public')->delete($danhmuc->hinh_anh);
            }
            $data['hinh_anh'] = $request->file('hinh_anh')->store('categories', 'public');
        }
        $danhmuc->update($data);
        $danhmuc->variantTypes()->sync($request->input('variant_types', []));
        return back()->with('success', 'Cập nhật thành công');
    }
    public function xoa_danh_muc($id)
    {
        $category = Category::withCount('products')->findOrFail($id);
        if ($category->products_count > 0) {
            return back()->withErrors(['xoa' => 'Khong the xoa danh muc da co san pham.']);
        }

        $category->delete();
        return back()->with('success', 'Xóa thành công');
    }
}
