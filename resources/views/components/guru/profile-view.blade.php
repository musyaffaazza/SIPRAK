@props([
    'user',
    'action',
    'roleLabel' => 'Guru',
    'title' => 'Profil Guru',
])

@php
    $guru = $user?->guru;
    $profileName = $guru?->nama ?: ($user?->username ?: $roleLabel);
    $profileInitials = $guru?->initials ?: strtoupper(substr($profileName, 0, 2));
    $avatarUrl = $user?->avatar_url ? asset('storage/' . $user->avatar_url) : null;
    $jenisKelamin = match ($guru?->jenis_kelamin) {
        'P', 'Perempuan' => 'Perempuan',
        'L', 'Laki-laki' => 'Laki-laki',
        default => $guru?->jenis_kelamin ?: '-',
    };

    $readonlyFields = [
        ['label' => 'NIP', 'value' => $guru?->nip ?: '-'],
        ['label' => 'NUPTK', 'value' => $guru?->nuptk ?: '-'],
        ['label' => 'Nama Lengkap', 'value' => $profileName],
        ['label' => 'Jenis Kelamin', 'value' => $jenisKelamin],
        ['label' => 'Pendidikan Terakhir', 'value' => $guru?->pendidikan ?: '-', 'full' => true],
    ];
@endphp

<div class="space-y-5">
    <div>
        <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#0f2942]">{{ $title }}</h1>
        <p class="mt-1 text-xs sm:text-sm text-slate-500">Lihat data pokok kepegawaian serta perbarui foto profil dan kata sandi akun Anda.</p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Foto Profil Header Card (matching siswa profile) -->
        <section class="rounded-2xl border border-slate-200 bg-gradient-to-r from-white to-[#eef5f8] p-5 sm:p-6 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto {{ $profileName }}" width="64" height="64" class="h-16 w-16 rounded-xl object-cover border border-slate-200 shrink-0">
                    @else
                        <div class="h-16 w-16 rounded-xl bg-[#0f2942] text-white flex items-center justify-center text-xl font-extrabold shrink-0">
                            {{ $profileInitials }}
                        </div>
                    @endif
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">{{ $profileName }}</h2>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $roleLabel }} · NIP: {{ $guru?->nip ?: '-' }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Gunakan foto JPG, JPEG, atau PNG maksimal 2 MB.</p>
                    </div>
                </div>

                <label class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-[#0f2942] shadow-2xs transition hover:bg-slate-50">
                    <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L21 16m-9-9h.01M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 002 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Pilih Foto</span>
                    <input type="file" name="avatar" accept="image/png,image/jpeg" class="hidden">
                </label>
            </div>
        </section>

        <!-- Data Pokok -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-extrabold text-slate-900">Data Pokok</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                @foreach($readonlyFields as $field)
                    <div class="{{ !empty($field['full']) ? 'sm:col-span-2' : '' }}">
                        <label class="mb-1.5 block text-xs font-bold text-slate-800">{{ $field['label'] }}</label>
                        <div class="min-h-11 rounded-xl bg-[#eef3ff] px-3.5 py-3 text-sm text-slate-700 flex items-center">
                            <span class="truncate">{{ $field['value'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Keamanan Akun -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs">
            <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                <span class="w-9 h-9 rounded-xl bg-[#eef5f8] text-[#1d516b] flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-10 0v2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                    </svg>
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Keamanan Akun</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Perbarui password secara berkala untuk menjaga keamanan akun SIPRAK.</p>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-sky-100 bg-[#f4f8fb] px-4 py-3 text-xs text-slate-600">
                Kosongkan kedua field password jika tidak ingin mengubah password saat menyimpan profil.
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-ui.input name="password" type="password" label="Password Baru (opsional)" autocomplete="new-password" />
                <x-ui.input name="password_confirmation" type="password" label="Konfirmasi Password" autocomplete="new-password" />
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <p class="text-[11px] text-slate-500">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                <button type="submit" class="rounded-xl bg-[#0f2942] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#1a385c] transition">
                    Simpan Perubahan
                </button>
            </div>
        </section>
    </form>
</div>
