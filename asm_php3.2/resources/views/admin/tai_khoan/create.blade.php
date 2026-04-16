@extends('admin.layouts.app')
@section('title', 'Tạo tài khoản')
@section('breadcrumb', 'Tài khoản')
@section('page_title', 'Tạo tài khoản mới')

@section('content')
@php
    $inputClass = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition outline-none';
@endphp
<div class="max-w-xl mx-auto space-y-6 admin-fade-up">
    <a href="/quan_ly_tai_khoan" class="admin-btn-ghost text-sm inline-flex">Quay lại danh sách</a>

    <div class="rounded-3xl border border-slate-100 bg-white p-6 sm:p-8 shadow-lg">
        <p class="text-sm text-slate-500 mb-5">Có thể tạo tài khoản khách hàng, admin hoặc nhân viên giao hàng.</p>

        <form method="POST" action="/quan_ly_tai_khoan/them" class="space-y-4">
            @csrf
            <input type="text" name="name" class="{{ $inputClass }}" placeholder="Họ tên" value="{{ old('name') }}" required>
            <input type="email" name="email" class="{{ $inputClass }}" placeholder="Email" value="{{ old('email') }}" required>
            <input type="text" name="so_dien_thoai" class="{{ $inputClass }}" placeholder="Số điện thoại" value="{{ old('so_dien_thoai') }}">
            <input type="password" name="password" class="{{ $inputClass }}" placeholder="Mật khẩu" required minlength="6">
            <select name="role" class="{{ $inputClass }}" required>
                <option value="user" @selected(old('role') === 'user')>user</option>
                <option value="shipper" @selected(old('role') === 'shipper')>shipper</option>
                <option value="admin" @selected(old('role') === 'admin')>admin</option>
            </select>
            <button type="submit" class="admin-btn-primary">Tạo tài khoản</button>
        </form>
    </div>
</div>
@endsection
