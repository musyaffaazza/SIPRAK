@props(['title' => 'Data gagal dimuat', 'message' => 'Terjadi kendala saat mengambil data.', 'action' => null, 'actionLabel' => 'Coba lagi'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-rose-200 bg-rose-50 px-6 py-12 text-center']) }} role="alert">
    <h3 class="text-sm font-extrabold text-rose-900">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-rose-700">{{ $message }}</p>
    @if($action)
        <a href="{{ $action }}" class="mt-4 inline-flex min-h-11 items-center justify-center rounded-xl border border-rose-300 bg-white px-4 py-2.5 text-xs font-bold text-rose-800 transition hover:bg-rose-100">
            {{ $actionLabel }}
        </a>
    @endif
</div>
