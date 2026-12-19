<?php

namespace App\Http\Controllers\Siswa\Jurnal;

use App\Http\Controllers\Siswa\SiswaController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JurnalController extends SiswaController
{
    public function index(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $baseQuery = DB::table('jurnal')->where('siswa_id', $siswa->id);
        $totalCount = (clone $baseQuery)->count();
        $ditinjauCount = (clone $baseQuery)->where('status', 'disetujui')->count();
        $tertundaCount = (clone $baseQuery)->whereIn('status', ['draft', 'ditolak'])->count();
        $items = (clone $baseQuery)
            ->leftJoin('guru', 'guru.id', '=', 'jurnal.guru_id')
            ->select('jurnal.*', 'guru.nama as reviewer_nama')
            ->orderByDesc('jurnal.tanggal')
            ->paginate(6)
            ->withQueryString();

        $items->getCollection()->transform(function ($item) {
            $item->catatan_pembimbing = $item->catatan_pembimbing ?? $item->solusi ?? null;
            $item->ditinjau_pada = $item->ditinjau_pada ?? null;

            return $item;
        });

        $dates = $items->pluck('tanggal')->all();
        $absensiByDate = empty($dates)
            ? collect()
            : DB::table('absensi')->where('siswa_id', $siswa->id)->whereIn('tanggal', $dates)->get()->keyBy('tanggal');

        return view('siswa.jurnal.index', compact('siswa', 'items', 'totalCount', 'ditinjauCount', 'tertundaCount', 'absensiByDate', 'hasPenempatanPkl'));
    }

    public function cetak(Request $request, int $id)
    {
        $siswa = $this->siswa($request);
        $entry = DB::table('jurnal')
            ->leftJoin('guru', 'guru.id', '=', 'jurnal.guru_id')
            ->where('jurnal.id', $id)
            ->where('jurnal.siswa_id', $siswa->id)
            ->select('jurnal.*', 'guru.nama as reviewer_nama')
            ->firstOrFail();

        $entry->catatan_pembimbing = $entry->catatan_pembimbing ?? $entry->solusi ?? null;
        $entry->ditinjau_pada = $entry->ditinjau_pada ?? null;

        return view('siswa.jurnal.cetak', compact('siswa', 'entry'));
    }

    public function tulis(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.jurnal');
        }
        $targetDate = $request->query('tanggal', now()->toDateString());
        $journalId = $request->integer('id') ?: null;
        $existingJurnal = DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->when($journalId, fn ($query) => $query->where('id', $journalId))
            ->when(!$journalId && !$request->boolean('baru'), fn ($query) => $query->where('tanggal', $targetDate))
            ->first();

        if ($existingJurnal) {
            $existingJurnal->catatan_pembimbing = $existingJurnal->catatan_pembimbing ?? $existingJurnal->solusi ?? null;
        }

        $totalJurnal = DB::table('jurnal')->where('siswa_id', $siswa->id)->distinct()->count('tanggal');
        $hariKe = $existingJurnal
            ? DB::table('jurnal')->where('siswa_id', $siswa->id)->where('tanggal', '<=', $targetDate)->distinct()->count('tanggal')
            : $totalJurnal + 1;

        $targetCarbon = Carbon::parse($targetDate);
        $mulai = $siswa->pengajuanPkl?->tanggal_mulai;
        $mingguKe = $mulai && $targetCarbon->gte($mulai)
            ? max(1, (int) floor($mulai->diffInDays($targetCarbon) / 7) + 1)
            : max(1, (int) ceil($hariKe / 5));

        $absensiHariIni = DB::table('absensi')
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $targetDate)
            ->first();

        return view('siswa.jurnal.tulis-jurnal', compact(
            'siswa',
            'targetDate',
            'targetCarbon',
            'existingJurnal',
            'hariKe',
            'mingguKe',
            'absensiHariIni'
        ));
    }

    public function store(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.jurnal');
        }
        $isDraft = $request->input('mode') === 'draft';
        $journalId = $request->integer('id') ?: null;
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', $isDraft ? 'min:10' : 'min:50', 'max:1000'],
            'kendala' => ['nullable', 'string', 'max:1000'],
            'bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $existing = $journalId
            ? DB::table('jurnal')->where('siswa_id', $siswa->id)->where('id', $journalId)->first()
            : null;

        if ($journalId && !$existing) {
            abort(404);
        }

        if (!$journalId && Schema::hasIndex('jurnal', 'jurnal_siswa_id_tanggal_unique') && DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $data['tanggal'])
            ->exists()) {
            return redirect()->route('siswa.jurnal.tulis', ['tanggal' => $data['tanggal']])
                ->withInput()
                ->withErrors(['tanggal' => 'Jurnal untuk tanggal ini sudah ada. Silakan perbarui entri yang sudah ada.']);
        }

        if (!$journalId && DB::table('jurnal')
            ->where('siswa_id', $siswa->id)
            ->where('tanggal', $data['tanggal'])
            ->count() >= 2) {
            return redirect()->route('siswa.jurnal.tulis', ['tanggal' => $data['tanggal'], 'baru' => 1])
                ->withInput()
                ->withErrors(['tanggal' => 'Maksimal 2 jurnal per hari.']);
        }

        $bukti = $request->boolean('hapus_bukti') ? null : $existing?->bukti_url;
        if ($request->hasFile('bukti')) {
            $bukti = $request->file('bukti')->store('jurnal', 'public');
        }

        $values = [
            'kegiatan' => $data['kegiatan'],
            'deskripsi' => $data['deskripsi'],
            'kendala' => filled($data['kendala'] ?? null) ? trim($data['kendala']) : null,
            'bukti_url' => $bukti,
            'status' => $isDraft ? 'draft' : 'diajukan',
            'dibuat_pada' => now('UTC'),
        ];

        if ($journalId) {
            DB::table('jurnal')->where('id', $journalId)->where('siswa_id', $siswa->id)->update($values);
        } else {
            DB::table('jurnal')->insert([...$values, 'siswa_id' => $siswa->id, 'tanggal' => $data['tanggal']]);
        }

        return redirect()->route('siswa.jurnal')->with('success', $isDraft ? 'Draf jurnal berhasil disimpan.' : 'Jurnal berhasil disimpan.');
    }
}
