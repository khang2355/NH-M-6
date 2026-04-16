@extends('admin.layouts.app')
@section('title', 'Liên hệ')
@section('breadcrumb', 'Liên hệ')
@section('page_title', 'Tin nhắn khách gửi')

@section('content')
<div class="max-w-6xl mx-auto space-y-4 admin-fade-up">
    @forelse($contacts as $contact)
    <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-lg shadow-slate-200/30">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">{{ $contact->ten }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $contact->email }} · {{ $contact->so_dien_thoai ?: 'Không có số điện thoại' }}</p>
                <p class="mt-3 text-slate-700 whitespace-pre-line">{{ $contact->noi_dung }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-slate-500">{{ $contact->created_at->format('d/m/Y H:i') }}</span>
                <form method="POST" action="/quan_ly_lien_he/{{ $contact->id }}/xoa" onsubmit="return confirm('Xóa liên hệ này?')">
                    @csrf
                    <button type="submit" class="rounded-2xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Xóa</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-slate-500">Chưa có liên hệ nào.</div>
    @endforelse
    @if($contacts->hasPages())
    <div class="mt-4 border-t border-slate-200 pt-4">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@endsection
