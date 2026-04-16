@extends('admin.layouts.app')
@section('title', 'Tài khoản')
@section('breadcrumb', 'Tài khoản')
@section('page_title', 'Quản lý tài khoản')

@section('content')
@php
    $inputClass = 'w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition outline-none';
@endphp

{{-- Alpine modal sửa tài khoản (fixed overlay, không bị cắt bởi overflow) --}}
<div x-data="{
    open: false,
    user: {},
    openEdit(u) { this.user = u; this.open = true; },
    closeEdit() { this.open = false; }
}"
@keydown.escape.window="closeEdit()">

    {{-- Overlay --}}
    <template x-teleport="body">
    <div x-show="open" x-cloak
         class="fixed inset-0 z-[9999] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center px-4"
         @click.self="closeEdit()">
        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl shadow-slate-900/30"
             @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">Sửa tài khoản</h3>
                <button @click="closeEdit()" class="admin-icon-btn admin-icon-btn--slate" title="Đóng">
                    @include('admin.partials.icon', ['name' => 'x-mark', 'class' => 'w-5 h-5'])
                </button>
            </div>
            <form method="POST"
                  :action="'/quan_ly_tai_khoan/sua/' + user.id"
                  class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Họ tên</label>
                    <input type="text" name="name" :value="user.name" class="{{ $inputClass }}" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
                    <input type="email" name="email" :value="user.email" class="{{ $inputClass }}" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" :value="user.so_dien_thoai" class="{{ $inputClass }}" placeholder="Số điện thoại">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Mật khẩu mới <span class="normal-case font-normal text-slate-400">(để trống)</span></label>
                    <input type="password" name="password" class="{{ $inputClass }}" placeholder="••••••">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Vai trò</label>
                    <select name="role" class="{{ $inputClass }}" required>
                        <template x-for="r in ['user', 'shipper', 'admin']" :key="r">
                            <option :value="r" :selected="r === user.role" x-text="r"></option>
                        </template>
                    </select>
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="submit" class="admin-btn-primary flex-1">Lưu thay đổi</button>
                    <button type="button" @click="closeEdit()" class="admin-btn-ghost">Hủy</button>
                </div>
            </form>
        </div>
    </div>
    </template>

    {{-- Danh sách --}}
    <div class="max-w-6xl mx-auto space-y-6 admin-fade-up">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm text-slate-500">Role hỗ trợ: <strong>admin</strong>, <strong>user</strong>, <strong>shipper</strong>.</p>
            <a href="/quan_ly_tai_khoan/them" class="admin-btn-compact no-underline">Thêm tài khoản</a>
        </div>

        <div class="admin-table-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold text-xs uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Họ tên</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Điện thoại</th>
                            <th class="px-4 py-3">Vai trò</th>
                            <th class="px-4 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-4 font-mono text-slate-500">{{ $user->id }}</td>
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $user->email }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $user->so_dien_thoai ?: '---' }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold
                                    {{ $user->role === 'admin' ? 'bg-violet-100 text-violet-700'
                                        : ($user->role === 'shipper' ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-slate-100 text-slate-700') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    {{-- Nút Sửa → mở modal fixed (không bị overflow clip) --}}
                                    <button type="button"
                                        class="admin-icon-btn admin-icon-btn--indigo"
                                        title="Sửa tài khoản"
                                        @click="openEdit({
                                            id: {{ $user->id }},
                                            name: @js($user->name),
                                            email: @js($user->email),
                                            so_dien_thoai: @js($user->so_dien_thoai ?? ''),
                                            role: @js($user->role)
                                        })">
                                        @include('admin.partials.icon', ['name' => 'pencil', 'class' => 'w-5 h-5'])
                                    </button>

                                    {{-- Nút Xóa --}}
                                    <form method="POST" action="/quan_ly_tai_khoan/xoa/{{ $user->id }}"
                                          onsubmit="return confirm('Xóa tài khoản {{ addslashes($user->name) }}?')">
                                        @csrf
                                        <button type="submit"
                                            class="admin-icon-btn admin-icon-btn--rose"
                                            @disabled($user->id === auth()->id())
                                            title="Xóa">
                                            @include('admin.partials.icon', ['name' => 'trash', 'class' => 'w-5 h-5'])
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
