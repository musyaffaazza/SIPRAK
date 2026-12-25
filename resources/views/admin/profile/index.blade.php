@extends('layouts.admin')
@section('title', 'Edit Profil - SIPRAK')
@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-[#0f2942]">Edit Profil</h1>
        <p class="mt-1 text-sm text-slate-500">Perbarui kata sandi akun admin.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if($errors->any())
            <div class="m-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-6 p-6 sm:p-8">
                <div>
                    <label class="block text-sm font-bold text-slate-700">USER ID</label>
                    <div class="mt-2 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100 px-4 py-3.5">
                        <span class="font-bold text-slate-800">{{ $user->username }}</span>
                        <span class="text-xs font-semibold text-slate-400">Tidak dapat diubah</span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-base font-extrabold text-slate-900">Ubah Kata Sandi</h2>
                    <p class="mt-1 text-sm text-slate-500">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-bold text-slate-700">
                            Kata sandi baru
                            <input type="password" name="password" autocomplete="new-password" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-[#0f2942] focus:ring-[#0f2942]">
                        </label>
                        <label class="block text-sm font-bold text-slate-700">
                            Ulangi kata sandi baru
                            <input type="password" name="password_confirmation" autocomplete="new-password" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-[#0f2942] focus:ring-[#0f2942]">
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end border-t border-slate-100 bg-slate-50/70 p-6 sm:p-8">
                <button type="submit" class="rounded-xl bg-[#0f2942] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#1a385c]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection