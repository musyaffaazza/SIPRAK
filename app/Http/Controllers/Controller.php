<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

abstract class Controller
{
    protected function resolveKaprogJurusanId(Request $request): int
    {
        $guru = $request->user()?->guru;
        abort_unless($guru, 403, 'Akun kaprog belum terhubung ke data guru.');

        $jurusanId = (int) (Jurusan::where('kaprog_guru_id', $guru->id)->value('id') ?: $guru->jurusan_id);
        abort_if($jurusanId <= 0, 403, 'Jurusan kaprog belum ditentukan.');

        return $jurusanId;
    }

    protected function safeCsvCell(mixed $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $text;
        }

        return $text;
    }

    protected function resolvePerPage(Request $request, int $default = 7, array $allowed = [7, 10, 15, 25]): int
    {
        $perPage = (int) $request->input('per_page', $default);

        return in_array($perPage, $allowed, true) ? $perPage : $default;
    }

    protected function paginateCollection(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->forPage($currentPage, $perPage)->values(),
            $items->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }
}
