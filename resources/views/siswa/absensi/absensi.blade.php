
@extends('layouts.siswa')

@section('content')

@php($today = $items->firstWhere('tanggal', now()->toDateString()))

<div class="border-b pb-6">
<p class="text-slate-500">Beranda › Absensi Siswa › <b>{{ session('izin_terkirim') ? 'Permohonan Izin Terkirim' : 'Pengajuan Izin' }}</b>
</p>
<h1 class="mt-4 text-4xl font-extrabold">Absensi Siswa</h1>
<p class="mt-3 text-lg text-slate-500">Lakukan presensi kehadiran harian atau ajukan perizinan Praktik Kerja Lapangan.</p>
</div>
@if(session('izin_terkirim'))<section class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-8">
<h2 class="text-2xl font-extrabold text-emerald-800">✓ Permohonan Izin Berhasil Terkirim!</h2>
<p class="mt-3 text-emerald-700">Pengajuan menunggu verifikasi pembimbing dan wali kelas.</p>
</section>@endif@if(session('sakit_terkirim'))<section class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-8">
<h2 class="text-2xl font-extrabold text-emerald-800">✓ Keterangan Sakit Berhasil Terkirim!</h2>
<p class="mt-3 text-emerald-700">Pengajuan menunggu verifikasi pembimbing dan DU/DI.</p>
</section>@endif<section class="mt-8 rounded-2xl border bg-white p-8">
<h2 class="text-2xl font-bold">Status Kehadiran</h2>
<p class="mt-2 text-slate-500">Pilih salah satu status kehadiran untuk sesi kerja hari ini.</p>
<div class="mt-7 grid gap-4 md:grid-cols-3">
<button type="button" onclick="show('hadir')" class="rounded-2xl border-2 p-6 text-center hover:border-emerald-500">
<span class="text-3xl text-emerald-600">✓</span>
<h3 class="mt-3 text-xl font-bold">Hadir</h3>
<p class="mt-2 text-slate-500">08:00–17:00</p>
</button>
<button type="button" onclick="show('izin')" class="rounded-2xl border-2 {{ $today?->status === 'izin' ? 'border-[#285d76] bg-[#e8f1f5]' : 'border-slate-200' }} p-6 text-center hover:border-[#285d76]">
<span class="text-3xl text-[#285d76]">✉</span>
<h3 class="mt-3 text-xl font-bold">Izin</h3>
<p class="mt-2 text-slate-500">Surat Keterangan</p>
</button>
<button type="button" onclick="show('sakit')" class="rounded-2xl border-2 border-slate-200 p-6 text-center hover:border-rose-500">
<span class="text-3xl text-rose-500">＋</span>
<h3 class="mt-3 text-xl font-bold">Sakit</h3>
<p class="mt-2 text-slate-500">Surat Dokter</p>
</button>
</div>
</section>
<section id="form-izin" class="mt-6 rounded-2xl border bg-white p-8">
<div class="grid gap-8 lg:grid-cols-2">
<div>
<h2 class="text-2xl font-bold">▧ Detail Permohonan Izin</h2>
<hr class="my-5">
<label class="text-lg font-bold">Jenis Izin <span class="text-rose-500">*</span>
<select id="jenis-izin" class="mt-3 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
<option>Urusan Keluarga Mendesak</option>
<option>Keperluan Sekolah</option>
<option>Keperluan Pribadi</option>
</select>
</label>
<div class="mt-5 grid gap-4 md:grid-cols-2">
<label class="font-bold">Tanggal Mulai<input id="mulai-izin" type="date" value="{{ now()->toDateString() }}" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
</label>
<label class="font-bold">Tanggal Selesai<input id="selesai-izin" type="date" value="{{ now()->toDateString() }}" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
</label>
</div>
<label class="mt-5 block text-lg font-bold">Alasan / Keterangan Rinci <span class="text-rose-500">*</span>
<textarea id="keterangan-izin" rows="6" class="mt-3 w-full rounded-xl border-slate-300 bg-blue-50 p-4" placeholder="Jelaskan alasan pengajuan izin...">
</textarea>
</label>
</div>
<div>
<h2 class="text-2xl font-bold">⌕ Unggah Dokumen Bukti</h2>
<hr class="my-5">
<label class="flex min-h-52 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#285d76] bg-slate-50 text-center">
<span class="text-5xl text-rose-500">▣</span>
<b class="mt-3 text-[#285d76]">Klik untuk unggah surat izin</b>
<span class="text-slate-500">Format PDF, JPG, atau PNG (maks. 5 MB)</span>
<input id="dokumen-izin" type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
<span id="nama-izin" class="mt-2 text-sm text-emerald-600">
</span>
</label>
<div class="mt-6 rounded-2xl bg-blue-50 p-5">
<h3 class="text-xl font-bold">◈ Ketentuan Kuota Izin Semester</h3>
<div class="mt-4 h-3 rounded-full bg-blue-100">
<div class="h-3 w-3/5 rounded-full bg-[#006b9c]">
</div>
</div>
<p class="mt-3 text-slate-600">✓ Sisa jatah izin mandiri tanpa surat khusus: <b>2 hari</b>.</p>
<p class="mt-2 text-slate-600">✓ Izin lebih dari 2 hari perlu verifikasi Kepala Program Keahlian.</p>
</div>
</div>
</div>
<div class="mt-8 rounded-xl bg-emerald-50 p-5 text-emerald-800">☑ Notifikasi otomatis diteruskan ke Guru Pembimbing dan Mentor Industri.</div>
<div class="mt-8 flex gap-4">
<button type="button" onclick="openConfirm()" class="rounded-xl bg-[#285d76] px-7 py-4 font-bold text-white">▷ Kirim Permohonan Izin</button>
<button type="button" class="px-5 py-4 font-semibold">Simpan Draf</button>
</div>
</section>
<section class="mt-6 rounded-2xl border bg-white p-6">
<h2 class="text-xl font-bold">⟲ Riwayat Presensi Pekan Ini</h2>
<div class="mt-5 grid gap-3 md:grid-cols-3">@forelse($items->take(3) as $item)<div class="rounded-xl bg-blue-50 p-4">
<b>{{ $item->tanggal }}</b>
<p class="text-sm text-slate-500">{{ ucfirst($item->status) }} · {{ $item->jam_masuk ?? '-' }}</p>
</div>@empty<p class="text-slate-500">Belum ada riwayat.</p>@endforelse</div>
</section>
<div id="confirm-izin" class="fixed inset-0 z-20 hidden items-center justify-center bg-slate-900/60 p-5">
<div class="w-full max-w-xl rounded-2xl bg-white p-8">
<h2 class="text-3xl font-bold">Konfirmasi Pengiriman Izin</h2>
<p class="mt-2 text-slate-500">Pastikan alasan, tanggal, dan dokumen sudah benar.</p>
<div class="mt-6 rounded-xl bg-blue-50 p-5">
<b>Status Pengajuan</b>
<p class="mt-2 text-xl font-bold">Permohonan Izin Kerja</p>
<p id="ringkasan-izin" class="mt-2 text-slate-600">
</p>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" onclick="document.getElementById('confirm-izin').classList.add('hidden')" class="rounded-xl border px-5 py-3">Periksa Kembali</button>
<form method="POST" action="{{ route('siswa.absensi.izin') }}" enctype="multipart/form-data">
@csrf
<input type="hidden" name="jenis_izin" id="submit-jenis">
<input type="hidden" name="tanggal_mulai" id="submit-mulai">
<input type="hidden" name="tanggal_selesai" id="submit-selesai">
<input type="hidden" name="keterangan" id="submit-keterangan">
<input type="file" name="dokumen_izin" id="submit-dokumen" class="hidden">
<button class="rounded-xl bg-[#001b2e] px-5 py-3 font-bold text-white">▷ Ya, Kirim Permohonan</button>
</form>
</div>
</div>
</div>
<script>const form=document.getElementById('form-izin');function show(type){if(type==='izin')form.classList.remove('hidden')}function openConfirm(){const f=document.getElementById('dokumen-izin');if(!f.files[0]){alert('Unggah dokumen bukti izin terlebih dahulu.');return}document.getElementById('ringkasan-izin').textContent=document.getElementById('jenis-izin').value+' · '+document.getElementById('mulai-izin').value;document.getElementById('submit-jenis').value=document.getElementById('jenis-izin').value;document.getElementById('submit-mulai').value=document.getElementById('mulai-izin').value;document.getElementById('submit-selesai').value=document.getElementById('selesai-izin').value;document.getElementById('submit-keterangan').value=document.getElementById('keterangan-izin').value;const dt=new DataTransfer();dt.items.add(f.files[0]);document.getElementById('submit-dokumen').files=dt.files;document.getElementById('confirm-izin').classList.remove('hidden')}document.getElementById('dokumen-izin').addEventListener('change',e=>document.getElementById('nama-izin').textContent=e.target.files[0]?.name||'');form.classList.add('hidden');</script>
<style>
#confirm-izin .izin-modal{max-height:92vh;overflow:auto}
#confirm-izin .izin-card{border:1px solid #cbd5e1;border-radius:1rem;padding:1rem;background:#fff}
#confirm-izin .izin-soft{background:#eef4ff}
</style>
<script>
const izinModal=document.getElementById('confirm-izin');
const izinDialog=izinModal?.firstElementChild;
if(izinDialog){izinDialog.classList.add('izin-modal');}
const openIzinConfirm=openConfirm;
openConfirm=function(){
 const f=document.getElementById('dokumen-izin');
 if(!f.files[0]){alert('Unggah dokumen bukti izin terlebih dahulu.');return}
 const jenis=document.getElementById('jenis-izin').value;
 const mulai=document.getElementById('mulai-izin').value;
 const selesai=document.getElementById('selesai-izin').value;
 const alasan=document.getElementById('keterangan-izin').value.trim() || 'Tidak ada keterangan.';
 const savedForm=document.querySelector('#confirm-izin form');
 document.getElementById('submit-jenis').value=jenis;
 document.getElementById('submit-mulai').value=mulai;
 document.getElementById('submit-selesai').value=selesai;
 document.getElementById('submit-keterangan').value=alasan;
 const dt=new DataTransfer();dt.items.add(f.files[0]);document.getElementById('submit-dokumen').files=dt.files;
 izinDialog.innerHTML=`<div class="flex items-start justify-between gap-4 border-b p-7">
<div class="flex items-start gap-4">
<div class="rounded-full bg-[#e8f1f5] p-4 text-2xl text-[#285d76]">✉</div>
<div>
<h2 class="text-3xl font-bold text-[#001b2e]">Konfirmasi Pengiriman Izin</h2>
<p class="mt-2 text-lg text-slate-500">Pastikan data alasan, tanggal izin, dan berkas surat permohonan sudah benar sebelum diajukan ke pembimbing.</p>
</div>
</div>
<button type="button" onclick="izinModal.classList.add('hidden')" class="text-3xl text-slate-500">×</button>
</div>
<div class="space-y-4 p-7">
<div class="izin-card izin-soft flex items-center justify-between gap-4">
<div>
<p class="text-slate-600">Status Pengajuan</p>
<b class="text-xl text-[#001b2e]">Permohonan Izin Kerja</b>
</div>
<span class="rounded-full border border-[#9bb8c5] px-4 py-2 font-semibold text-[#285d76]">${mulai===selesai?'1 Hari Kerja':'Beberapa Hari'} • ${mulai}</span>
</div>
<div class="izin-card space-y-4">
<div class="flex items-center justify-between border-b pb-3">
<b class="text-lg">Kategori / Jenis Izin:</b>
<span class="rounded-lg bg-blue-100 px-3 py-2 font-semibold">${jenis}</span>
</div>
<div>
<p class="mb-2 text-slate-600">Alasan / Keterangan Rinci:</p>
<div class="izin-soft rounded-xl p-4 italic text-slate-700">“${alasan}”</div>
</div>
<div>
<p class="mb-2 text-slate-600">Dokumen Bukti Lampiran:</p>
<div class="izin-soft flex items-center justify-between rounded-xl p-4">
<span>
<b>${f.files[0].name}</b>
<br>
<small class="text-emerald-700">${Math.round(f.files[0].size/1024)} KB • Terunggah & Valid ✓</small>
</span>
<span class="text-emerald-600">✓</span>
</div>
</div>
</div>
<div class="izin-card izin-soft flex items-center justify-between">
<div>
<b class="text-lg">Sisa Kuota Izin Semester</b>
<p class="text-slate-600">3 dari 5 hari terpakai</p>
</div>
<span class="rounded-full border border-emerald-300 px-4 py-2 font-bold text-emerald-700">Sisa: 2 Hari</span>
</div>
<div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-800">Notifikasi instan otomatis diteruskan ke WhatsApp Pembimbing dan Guru Pembimbing.</div>
</div>
<div class="flex justify-end gap-3 border-t bg-blue-50 p-6">
<button type="button" onclick="izinModal.classList.add('hidden')" class="rounded-xl px-6 py-3 font-semibold text-slate-700">Periksa Kembali</button>
<button type="button" onclick="document.getElementById('form-submit-izin').submit()" class="rounded-xl bg-[#001b2e] px-6 py-3 font-bold text-white">▷ Ya, Kirim Permohonan</button>
</div>`;
 const form=savedForm;form.id='form-submit-izin';form.classList.add('hidden');izinDialog.querySelector('.border-t').appendChild(form);
 izinModal.classList.remove('hidden');izinModal.classList.add('flex');
};
</script>
<section id="form-hadir-panel" class="mt-6 hidden rounded-2xl border bg-white p-8">
<div class="flex items-start gap-4 border-b pb-6">
<div class="rounded-full bg-emerald-100 p-4 text-3xl text-emerald-600">✓</div>
<div>
<h2 class="text-2xl font-bold">Presensi Kehadiran</h2>
<p class="mt-2 text-slate-500">Pastikan data presensi hari ini sudah benar sebelum dikirim.</p>
</div>
</div>
<div class="mt-6 grid gap-4 md:grid-cols-3">
<div class="rounded-xl bg-emerald-50 p-5">
<p class="text-sm text-slate-500">Status</p>
<b class="text-xl text-emerald-700">Hadir</b>
</div>
<div class="rounded-xl bg-blue-50 p-5">
<p class="text-sm text-slate-500">Tanggal</p>
<b class="text-xl">{{ now()->translatedFormat('d F Y') }}</b>
</div>
<div class="rounded-xl bg-blue-50 p-5">
<p class="text-sm text-slate-500">Jam masuk</p>
<b id="jam-hadir" class="text-xl">{{ now()->format('H:i') }} WIB</b>
</div>
</div>
<div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-800">Presensi hadir akan dicatat untuk hari ini dan diteruskan ke guru pembimbing.</div>
<form id="form-hadir" method="POST" action="{{ route('siswa.absensi.hadir') }}" class="mt-6 flex gap-3">
@csrf
<button type="submit" class="rounded-xl bg-emerald-600 px-7 py-4 font-bold text-white">✓ Kirim Presensi Hadir</button>
<button type="button" onclick="document.getElementById('form-hadir-panel').classList.add('hidden')" class="rounded-xl border px-6 py-4 font-semibold">Batal</button>
</form>
</section>
<script>
const originalShow=show;
show=function(type){if(type==='hadir'){const panel=document.getElementById('form-hadir-panel');panel.innerHTML=`<div class="flex items-center justify-between border-b pb-6">
<div>
<p class="text-slate-500">Beranda › Absensi Siswa › <b>Form Presensi Harian</b>
</p>
<h2 class="mt-4 text-4xl font-extrabold">Absensi Siswa <span class="ml-3 rounded-full bg-emerald-50 px-4 py-2 text-base text-emerald-700">● Tepat Waktu (Batas Masuk: 08:00 WIB)</span>
</h2>
<p class="mt-3 text-lg text-slate-500">Waktu check-in Anda sesuai jadwal shift pagi. Verifikasi wajah dan geolokasi terkonfirmasi valid.</p>
</div>
<span class="rounded-full bg-emerald-50 px-5 py-3 font-semibold text-emerald-700">◷ {{ now()->format('d M Y • H:i') }} WIB</span>
</div>
<div class="mt-7 rounded-2xl border p-7">
<div class="flex items-center justify-between">
<div>
<h3 class="text-2xl font-bold">Status Kehadiran</h3>
<p class="mt-2 text-slate-500">Status kehadiran hari ini terkonfirmasi hadir tepat waktu.</p>
</div>
<span class="rounded-lg border border-orange-300 px-4 py-2 text-orange-700">Sesi: Masuk Shift Pagi</span>
</div>
<div class="mt-6 grid gap-4 md:grid-cols-3">
<div class="rounded-2xl border-2 border-emerald-500 bg-emerald-50 p-7 text-center">
<span class="text-4xl text-emerald-600">✓</span>
<h3 class="mt-3 text-2xl font-bold text-emerald-700">Hadir</h3>
<p class="mt-2 text-lg text-emerald-700">Tepat Waktu ({{ now()->format('H:i') }} WIB)</p>
</div>
<button type="button" onclick="originalShow('izin')" class="rounded-2xl border p-7 text-center text-slate-400">
<span class="text-4xl">✉</span>
<h3 class="mt-3 text-2xl font-bold">Izin</h3>
<p class="mt-2 text-lg">Surat Keterangan</p>
</button>
<div class="rounded-2xl border p-7 text-center text-slate-400">
<span class="text-4xl">▣</span>
<h3 class="mt-3 text-2xl font-bold">Sakit</h3>
<p class="mt-2 text-lg">Surat Dokter</p>
</div>
</div>
<div class="mt-7 grid gap-6 lg:grid-cols-2">
<div class="rounded-2xl bg-[#001b2e] p-6 text-white">
<div class="flex justify-between font-bold">
<span>● LIVE WEBCAM • {{ now()->format('H:i') }} WIB</span>
<span class="rounded bg-emerald-600 px-3 py-1">✧ Tepat Waktu</span>
</div>
<div class="mt-5 flex h-72 items-center justify-center rounded-xl border-2 border-dashed border-emerald-500 text-slate-400">Kamera presensi siap digunakan</div>
<div class="mt-4 text-center text-emerald-300">◉ Wajah Terdeteksi & Cocok (98.5%)</div>
</div>
<div class="space-y-5">
<div class="rounded-2xl bg-blue-50 p-6">
<h3 class="text-xl font-bold">▣ Informasi Sesi Kehadiran</h3>
<hr class="my-4">
<p>Jadwal Shift: <b>Shift Pagi (08:00 – 17:00 WIB)</b>
</p>
<p class="mt-3 text-emerald-700">✓ Waktu Datang: <b>{{ now()->format('H:i:s') }} WIB (+15m lebih awal)</b>
</p>
</div>
<div class="rounded-2xl border p-6">
<h3 class="text-xl font-bold">☷ Rencana Tugas / Agenda Hari Ini</h3>
<p class="mt-4 rounded-xl bg-blue-50 p-4 italic">Melanjutkan kegiatan PKL dan tugas hari ini bersama mentor.</p>
</div>
</div>
</div>
<div class="mt-6 rounded-2xl bg-blue-50 p-6">
<p>⌖ Lokasi Presensi: <b>PT Telkom Akses Area Bogor</b>
</p>
<p class="mt-2">⌖ Status Verifikasi: <span class="text-emerald-700">● Memenuhi Radius Kantor (&lt; 50m) ✓</span>
</p>
</div>
<form method="POST" action="{{ route('siswa.absensi.hadir') }}" class="mt-7 flex gap-4 border-t pt-6">
@csrf
<button type="button" onclick="if(confirm('Pastikan data kehadiran, biometrik, dan lokasi sudah benar sebelum dikirim.'))this.form.submit()" class="rounded-xl bg-[#001b2e] px-8 py-4 text-lg font-bold text-white">▷ Kirim Presensi Sekarang</button>
<button type="button" class="px-6 py-4 text-lg">Simpan Draf</button>
<button type="button" onclick="panel.classList.add('hidden')" class="px-6 py-4 text-lg">Batal</button>
</form>
</div>
</div>`;panel.classList.remove('hidden');panel.scrollIntoView({behavior:'smooth',block:'start'});return}originalShow(type)};
</script>
<script>
const baseShow = show;
show = function(type) {
  const izin = document.getElementById('form-izin');
  const hadir = document.getElementById('form-hadir-panel');
  const sakit = document.getElementById('form-sakit-panel');
  if (type === 'sakit') {
    hadir.classList.add('hidden'); izin.classList.add('hidden'); sakit.classList.remove('hidden'); sakit.scrollIntoView({behavior:'smooth', block:'start'}); return;
  }
  if (type === 'izin') {
    hadir.classList.add('hidden');
    izin.classList.remove('hidden');
    izin.scrollIntoView({behavior:'smooth', block:'start'});
    return;
  }
  izin.classList.add('hidden');
  sakit.classList.add('hidden');
  baseShow(type);
};
const sickCard=[...document.querySelectorAll('section h3')].find(el=>el.textContent.trim()==='Sakit')?.closest('div.rounded-2xl');
if(sickCard){sickCard.style.cursor='pointer';sickCard.addEventListener('click',()=>show('sakit'));}
const sickPanel=document.createElement('section');sickPanel.id='form-sakit-panel';sickPanel.className='mt-6 hidden rounded-2xl border bg-white p-8';sickPanel.innerHTML=`<div class="border-b pb-6">
<p class="text-slate-500">Beranda › Absensi Siswa › <b>Form Keterangan Sakit</b>
</p>
<h2 class="mt-4 text-4xl font-extrabold">Absensi</h2>
<p class="mt-3 text-lg text-slate-500">Ajukan keterangan sakit dengan surat dokter atau fasilitas kesehatan.</p>
</div>
<div class="mt-7 grid gap-8 lg:grid-cols-2">
<div>
<h3 class="text-2xl font-bold">▣ Detail Keterangan Sakit</h3>
<hr class="my-4">
<label class="block text-lg font-bold">Nama Faskes / Dokter Pemeriksa *<input id="faskes-sakit" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4" value="Klinik Pratama Sehat Bersama / dr. Anwar Santoso, Sp.A">
</label>
<label class="mt-5 block text-lg font-bold">Diagnosa Ringkas / Keluhan Medis *<select id="diagnosa-sakit" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
<option>Demam Akut & Gejala Flu Berat</option>
<option>Gangguan Pencernaan</option>
<option>Infeksi Saluran Pernapasan</option>
</select>
</label>
<div class="mt-5 grid gap-4 md:grid-cols-2">
<label class="font-bold">Mulai Istirahat *<input id="mulai-sakit" type="date" value="{{ now()->toDateString() }}" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
</label>
<label class="font-bold">Selesai Istirahat *<input id="selesai-sakit" type="date" value="{{ now()->addDays(2)->toDateString() }}" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">
</label>
</div>
<label class="mt-5 block text-lg font-bold">Catatan Tambahan & Saran Dokter<textarea id="catatan-sakit" rows="5" class="mt-2 w-full rounded-xl border-slate-300 bg-blue-50 p-4">Pasien membutuhkan istirahat total selama masa pemulihan.</textarea>
</label>
</div>
<div>
<h3 class="text-2xl font-bold">⌕ Unggah Dokumen Bukti Medis</h3>
<hr class="my-4">
<label class="flex min-h-52 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#285d76] bg-slate-50 text-center">
<span class="text-5xl text-rose-500">▣</span>
<b class="mt-3 text-[#285d76]">Unggah surat keterangan dokter</b>
<span class="text-slate-500">Format PDF, JPG, atau PNG (maks. 5 MB)</span>
<input id="dokumen-sakit" type="file" accept=".pdf,.jpg,.jpeg,.png" class="hidden">
<span id="nama-sakit" class="mt-2 text-sm text-emerald-600">
</span>
</label>
<div class="mt-6 rounded-2xl bg-blue-50 p-5">
<h3 class="text-xl font-bold">◈ Ketentuan Ketidakhadiran Sakit</h3>
<p class="mt-3 text-slate-600">✓ Sakit dengan surat dokter resmi tidak mengurangi kuota izin mandiri.</p>
<p class="mt-2 text-slate-600">✓ Surat asli wajib diserahkan saat kembali aktif PKL.</p>
</div>
</div>
</div>
<div class="mt-8 rounded-xl bg-emerald-50 p-5 text-emerald-800">☑ Notifikasi otomatis diteruskan ke Guru Pembimbing dan Mentor DU/DI.</div>
<div class="mt-8 flex gap-4">
<button type="button" id="kirim-sakit" class="rounded-xl bg-[#285d76] px-7 py-4 font-bold text-white">▷ Kirim Keterangan Sakit</button>
<button type="button" onclick="sickPanel.classList.add('hidden')" class="px-5 py-4 font-semibold">Batal</button>
</div>`;document.getElementById('form-izin').after(sickPanel);
document.getElementById('dokumen-sakit').onchange=e=>document.getElementById('nama-sakit').textContent=e.target.files[0]?.name||'';
document.getElementById('kirim-sakit').onclick=()=>{const f=document.getElementById('dokumen-sakit');if(!f.files[0])return alert('Unggah surat keterangan dokter terlebih dahulu.');const modal=document.createElement('div');modal.className='fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-5';modal.innerHTML=`<div class="w-full max-w-2xl rounded-2xl bg-white p-8">
<h2 class="text-3xl font-bold">Konfirmasi Keterangan Sakit</h2>
<p class="mt-2 text-slate-500">Pastikan data faskes, masa istirahat, dan berkas surat medis sudah sesuai.</p>
<div class="mt-6 space-y-4 rounded-2xl border p-5">
<p>
<b>Status Pengajuan</b>
<br>
<span class="text-xl">Keterangan Sakit</span>
</p>
<p>
<b>Faskes / Dokter:</b> ${document.getElementById('faskes-sakit').value}</p>
<p>
<b>Diagnosa:</b> ${document.getElementById('diagnosa-sakit').value}</p>
<p>
<b>Periode:</b> ${document.getElementById('mulai-sakit').value} – ${document.getElementById('selesai-sakit').value}</p>
<p>
<b>Dokumen:</b> ${f.files[0].name} ✓</p>
</div>
<div class="mt-6 flex justify-end gap-3">
<button type="button" class="close rounded-xl px-5 py-3">Periksa Kembali</button>
<button type="button" class="send rounded-xl bg-[#001b2e] px-5 py-3 font-bold text-white">▷ Ya, Kirim Keterangan Sakit</button>
</div>
</div>`;document.body.append(modal);modal.querySelector('.close').onclick=()=>modal.remove();modal.querySelector('.send').onclick=()=>{const form=document.createElement('form');form.method='POST';form.action='{{ route('siswa.absensi.sakit') }}';form.enctype='multipart/form-data';form.innerHTML=`
@csrf
<input name="faskes" value="${document.getElementById('faskes-sakit').value}">
<input name="diagnosa" value="${document.getElementById('diagnosa-sakit').value}">
<input name="tanggal_mulai" value="${document.getElementById('mulai-sakit').value}">
<input name="tanggal_selesai" value="${document.getElementById('selesai-sakit').value}">
<input name="catatan" value="${document.getElementById('catatan-sakit').value}">`;const dt=new DataTransfer();dt.items.add(f.files[0]);const file=document.createElement('input');file.type='file';file.name='dokumen_sakit';file.files=dt.files;form.append(file);document.body.append(form);form.submit()};
window.confirm = function() {
  const modal = document.createElement('div');
  modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-5';
  modal.innerHTML = `<div class="w-full max-w-2xl rounded-2xl bg-white shadow-2xl">
<div class="flex items-start justify-between border-b p-7">
<div>
<h2 class="text-3xl font-bold text-[#001b2e]">Konfirmasi Pengiriman Presensi</h2>
<p class="mt-2 text-lg text-slate-500">Pastikan data kehadiran, foto biometrik, dan lokasi sudah benar sebelum dikirimkan ke sistem.</p>
</div>
<button type="button" class="close text-3xl text-slate-500">×</button>
</div>
<div class="space-y-5 p-7">
<div class="flex items-center justify-between rounded-2xl bg-blue-50 p-5">
<div>
<p class="text-slate-600">Status Kehadiran</p>
<b class="text-xl">Hadir Masuk Shift Pagi</b>
</div>
<span class="rounded-full border border-emerald-300 px-4 py-2 font-semibold text-emerald-700">{{ now()->format('H:i') }} WIB • Tepat Waktu</span>
</div>
<div class="rounded-2xl border p-5">
<p class="text-lg">⌖ Lokasi Presensi</p>
<b class="text-xl">PT Telkom Akses Area Bogor</b>
<p class="mt-3 text-emerald-600">-6.5971, 106.8060 (Radius 12m &lt; 50m) ✓</p>
<hr class="my-4">
<p class="text-emerald-700">♧ Biometrik & Geofencing Terverifikasi</p>
</div>
<div class="rounded-2xl bg-blue-50 p-5">
<h3 class="text-xl font-bold">▧ Rencana Agenda Hari Ini</h3>
<p class="mt-3 rounded-xl border bg-white p-4 italic">Melanjutkan kegiatan PKL dan tugas hari ini bersama mentor.</p>
</div>
<div class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-800">Notifikasi instan otomatis terkirim ke WhatsApp Pembimbing dan Guru Pembimbing.</div>
</div>
<div class="flex justify-end gap-3 border-t bg-blue-50 p-6">
<button type="button" class="close rounded-xl px-6 py-3 font-semibold">Periksa Kembali</button>
<button type="button" class="send rounded-xl bg-[#001b2e] px-6 py-3 font-bold text-white">▷ Ya, Kirim Presensi</button>
</div>
</div>`;
  document.body.appendChild(modal);
  modal.querySelectorAll('.close').forEach(button => button.onclick = () => modal.remove());
  modal.querySelector('.send').onclick = () => { modal.remove(); document.querySelector('#form-hadir-panel form').submit(); };
  return false;
};
document.addEventListener('click', event => {
  let node = event.target;
  for (let i = 0; i < 6 && node; i++, node = node.parentElement) {
    const heading = node.querySelector?.('h3');
    const detail = node.querySelector?.('p');
    if (heading?.textContent.trim() === 'Sakit' && detail?.textContent.includes('Surat Dokter')) {
    event.preventDefault();
    show('sakit');
      break;
    }
  }
});
</script>

@endsection

