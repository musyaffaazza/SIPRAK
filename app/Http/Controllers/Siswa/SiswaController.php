<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    private function siswa(Request $request)
    {
        return $request->user()->siswa()->with([
            'rombel',
            'jurusan',
            'pengajuanPkl.industri.pembimbingGuru',
            'penugasanPembimbing.pembimbing',
        ])->firstOrFail();
    }

    private function hasPenempatanPkl($siswa): bool
    {
        return $siswa->pengajuanPkl?->status === 'disetujui';
    }

    private function penempatanRequiredRedirect(string $route)
    {
        return redirect()->route($route)->with('info', 'Silakan ajukan tempat PKL terlebih dahulu.');
    }

    public function dashboard(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $absensi = $hasPenempatanPkl
            ? DB::table('absensi')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get()
            : collect();
        $jurnalPending = $hasPenempatanPkl
            ? DB::table('jurnal')
                ->where('siswa_id', $siswa->id)
                ->whereIn('status', ['draft', 'ditolak'])
                ->orderBy('tanggal')
                ->get()
            : collect();
        $jurnalBelum = $jurnalPending->count();

        return view('siswa.dashboard.dashboard', compact('siswa', 'absensi', 'jurnalBelum', 'jurnalPending', 'hasPenempatanPkl'));
    }

    public function ajukanPkl(Request $request)
    {
        $siswa = $this->siswa($request);
        $industri = DB::table('industri')->where('status', 'aktif')->orderBy('nama')->get();
        $approvals = collect();
        if ($siswa->pengajuanPkl) {
            $approvals = DB::table('approval')
                ->leftJoin('guru', 'guru.id', '=', 'approval.guru_id')
                ->where('approval.pengajuan_id', $siswa->pengajuanPkl->id)
                ->select('approval.*', 'guru.nama as guru_nama')
                ->orderByDesc('approval.diproses_pada')
                ->get();
        }
        // Approved applications stay on read-only status page; they cannot be submitted again.
        $showForm = $siswa->pengajuanPkl?->status !== 'disetujui'
            && !($request->boolean('status') && $siswa->pengajuanPkl && $siswa->pengajuanPkl->status !== 'draft');
        return view('siswa.ajukan-pkl.ajukan-pkl', compact('siswa', 'industri', 'approvals', 'showForm'));
    }

    public function simpanPengajuan(Request $request)
    {
        $siswa = $this->siswa($request);
        if ($siswa->pengajuanPkl?->status === 'disetujui') {
            return redirect()->route('siswa.ajukan-pkl', ['status' => 1])
                ->withErrors(['pengajuan' => 'Pengajuan PKL Anda sudah disetujui dan tidak dapat diajukan ulang.']);
        }
        $isDraft = $request->input('action') === 'draft';
        $data = $request->validate(['industri_id' => ['required', 'integer', 'exists:industri,id'], 'industri_nama' => ['nullable', 'string', 'max:255'], 'industri_alamat' => ['nullable', 'string', 'max:500'], 'industri_latitude' => ['nullable', 'numeric'], 'industri_longitude' => ['nullable', 'numeric'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'], 'dokumen' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:5120']]);
        unset($data['industri_nama'], $data['industri_alamat'], $data['industri_latitude'], $data['industri_longitude']);
        unset($data['dokumen']);
        $dokumenUrl = $request->boolean('hapus_dokumen') ? null : $siswa->pengajuanPkl?->dokumen_url;
        if ($request->hasFile('dokumen')) {
            $dokumenUrl = $request->file('dokumen')->store('dokumen-pkl', 'public');
        }
        DB::table('pengajuan_pkl')->updateOrInsert(['siswa_id' => $siswa->id], [...$data, 'dokumen_url' => $dokumenUrl, 'status' => $isDraft ? 'draft' : 'menunggu_walikelas', 'dibuat_pada' => now(), 'updated_at' => now(), 'created_at' => now()]);
        if ($isDraft) {
            return redirect()->route('siswa.ajukan-pkl')->with('success', 'Draf pengajuan PKL berhasil disimpan.');
        }
        return redirect()->route('siswa.ajukan-pkl', ['status' => 1])->with('success', 'Pengajuan PKL berhasil dikirim dan sedang dalam antrean verifikasi.');
    }

    public function unggahSuratBalasan(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$siswa->pengajuanPkl) {
            return redirect()->route('siswa.ajukan-pkl')->withErrors(['surat_balasan' => 'Belum ada pengajuan PKL aktif.']);
        }
        $request->validate([
            'surat_balasan' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);
        $path = $request->file('surat_balasan')->store('surat-balasan', 'public');
        DB::table('pengajuan_pkl')->where('id', $siswa->pengajuanPkl->id)->update([
            'dokumen_url' => $path,
            'updated_at' => now(),
        ]);

        return redirect()->route('siswa.ajukan-pkl', ['status' => 1])->with('success', 'Surat balasan industri berhasil diunggah.');
    }

    public function unduhSuratPengantar(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$siswa->pengajuanPkl) {
            return redirect()->route('siswa.ajukan-pkl');
        }
        $jenis = $request->query('jenis', 'pengantar');
        return view('siswa.ajukan-pkl.surat-pengantar', compact('siswa', 'jenis'));
    }

    public function profil(Request $request)
    {
        $siswa = $this->siswa($request);
        $user = $request->user();
        return view('siswa.profil.profil', compact('siswa', 'user'));
    }

    public function simpanProfil(Request $request)
    {
        $siswa = $this->siswa($request);
        $user = $request->user();
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'kota' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $siswa->update([
            'nama' => $data['nama'],
            'email' => $data['email'] ?? $siswa->email,
            'no_hp' => $data['no_hp'] ?? $siswa->no_hp,
            'kota' => $data['kota'] ?? $siswa->kota,
        ]);

        if (array_key_exists('email', $data) && $data['email']) {
            $user->email = $data['email'];
        }
        if (!empty($data['password'])) {
            $user->password_hash = \Illuminate\Support\Facades\Hash::make($data['password']);
        }
        if ($request->hasFile('avatar')) {
            $user->avatar_url = $request->file('avatar')->store('profile', 'public');
        }
        $user->save();

        return redirect()->route('siswa.profil')->with('success', 'Profil siswa berhasil diperbarui.');
    }

    public function jurnal(Request $request)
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

        $dates = $items->pluck('tanggal')->all();
        $absensiByDate = empty($dates)
            ? collect()
            : DB::table('absensi')->where('siswa_id', $siswa->id)->whereIn('tanggal', $dates)->get()->keyBy('tanggal');

        return view('siswa.jurnal.jurnal', compact('siswa', 'items', 'totalCount', 'ditinjauCount', 'tertundaCount', 'absensiByDate', 'hasPenempatanPkl'));
    }

    public function cetakJurnal(Request $request, int $id)
    {
        $siswa = $this->siswa($request);
        $entry = DB::table('jurnal')
            ->leftJoin('guru', 'guru.id', '=', 'jurnal.guru_id')
            ->where('jurnal.id', $id)
            ->where('jurnal.siswa_id', $siswa->id)
            ->select('jurnal.*', 'guru.nama as reviewer_nama')
            ->firstOrFail();

        return view('siswa.jurnal.cetak', compact('siswa', 'entry'));
    }
    public function tulisJurnal(Request $request)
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

        $totalJurnal = DB::table('jurnal')->where('siswa_id', $siswa->id)->distinct()->count('tanggal');
        $hariKe = $existingJurnal
            ? DB::table('jurnal')->where('siswa_id', $siswa->id)->where('tanggal', '<=', $targetDate)->distinct()->count('tanggal')
            : $totalJurnal + 1;

        $targetCarbon = \Carbon\Carbon::parse($targetDate);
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

    public function simpanJurnal(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.jurnal');
        }
        $isDraft = $request->input('mode') === 'draft';
        $journalId = $request->integer('id') ?: null;
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'kegiatan' => ['required', 'string', $isDraft ? 'min:10' : 'min:50', 'max:1000'],
            'bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $existing = $journalId
            ? DB::table('jurnal')->where('siswa_id', $siswa->id)->where('id', $journalId)->first()
            : null;

        if ($journalId && !$existing) {
            abort(404);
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
            'deskripsi' => $data['kegiatan'],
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
    public function absensi(Request $request)
    {
        $siswa = $this->siswa($request);
        $hasPenempatanPkl = $this->hasPenempatanPkl($siswa);
        $items = DB::table('absensi')->where('siswa_id', $siswa->id)->orderByDesc('tanggal')->get();
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $riwayatPekanIni = $items
            ->filter(fn ($item) => $item->tanggal >= $weekStart->toDateString() && $item->tanggal <= $weekEnd->toDateString())
            ->take(5)
            ->values();
        // Keep history visible when seeded/demo records are outside current week.
        if ($riwayatPekanIni->isEmpty()) {
            $riwayatPekanIni = $items->take(5)->values();
        }
        $persentasePekanIni = $riwayatPekanIni->isNotEmpty()
            ? round($riwayatPekanIni->where('status', 'hadir')->count() / $riwayatPekanIni->count() * 100)
            : 0;

        return view('siswa.absensi.absensi', compact('siswa', 'items', 'riwayatPekanIni', 'persentasePekanIni', 'hasPenempatanPkl'));
    }
    public function simpanHadir(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        DB::table('absensi')->updateOrInsert(
            ['siswa_id' => $siswa->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'jam_masuk' => now()->format('H:i:s'), 'keterangan' => 'Presensi hadir via SIPRAK', 'dibuat_pada' => now()]
        );
        return redirect()->route('siswa.absensi')->with('success', 'Presensi hadir berhasil dikirim.');
    }
    public function simpanIzin(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['jenis_izin' => ['required', 'string', 'max:100'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'keterangan' => ['nullable', 'string', 'max:1000'], 'dokumen_izin' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_izin')->store('izin', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'izin', 'keterangan' => $data['jenis_izin'].' | '.$data['keterangan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);
        return redirect()->route('siswa.absensi')->with('izin_terkirim', true);
    }
    public function simpanSakit(Request $request)
    {
        $siswa = $this->siswa($request);
        if (!$this->hasPenempatanPkl($siswa)) {
            return $this->penempatanRequiredRedirect('siswa.absensi');
        }
        $data = $request->validate(['faskes' => ['required', 'string', 'max:200'], 'diagnosa' => ['required', 'string', 'max:200'], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'catatan' => ['nullable', 'string', 'max:1000'], 'dokumen_sakit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']]);
        $dokumen = $request->file('dokumen_sakit')->store('sakit', 'public');
        DB::table('absensi')->updateOrInsert(['siswa_id' => $siswa->id, 'tanggal' => $data['tanggal_mulai']], ['status' => 'sakit', 'keterangan' => $data['diagnosa'].' | '.$data['catatan'], 'bukti_url' => $dokumen, 'dibuat_pada' => now()]);
        return redirect()->route('siswa.absensi')->with('sakit_terkirim', true);
    }
    public function nilai(Request $request) { $siswa = $this->siswa($request); $items = DB::table('penilaian')->where('siswa_id', $siswa->id)->get(); return view('siswa.nilai.nilai', compact('siswa', 'items')); }
}
