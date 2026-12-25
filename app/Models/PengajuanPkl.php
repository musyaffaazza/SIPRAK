<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PengajuanPkl extends Model
{
    protected $table = 'pengajuan_pkl';

    public const BERKAS_PERSYARATAN = [
        [
            'key' => 'surat_izin_ortu',
            'column' => 'surat_izin_ortu_url',
            'label' => 'Formulir 1A: Surat Izin Orang Tua',
            'deskripsi' => 'Format PDF • Ditandatangani oleh orang tua / wali',
            'required' => true,
            'ok_label' => 'Valid & Ditandatangani',
        ],
        [
            'key' => 'surat_kesediaan_dudi',
            'column' => 'surat_kesediaan_dudi_url',
            'label' => 'Surat Kesediaan Menerima dari DUDI (MoU)',
            'deskripsi' => 'Format PDF • Stempel resmi perusahaan',
            'required' => true,
            'ok_label' => 'Disetujui & Berstempel',
        ],
        [
            'key' => 'pakta_integritas',
            'column' => 'pakta_integritas_url',
            'label' => 'Pakta Integritas Siswa & Komitmen K3',
            'deskripsi' => 'Format PDF • Dilengkapi meterai elektronik & tanda tangan siswa',
            'required' => true,
            'ok_label' => 'Terverifikasi Meterai',
        ],
        [
            'key' => 'portofolio',
            'column' => 'portofolio_url',
            'label' => 'Curriculum Vitae & Portofolio Siswa',
            'deskripsi' => 'Format PDF • Lampiran profil keahlian & ringkasan proyek',
            'required' => false,
            'ok_label' => 'Portofolio Lengkap',
        ],
    ];

    protected $fillable = [
        'uuid',
        'siswa_id',
        'industri_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'dokumen_url',
        'surat_izin_ortu_url',
        'surat_kesediaan_dudi_url',
        'pakta_integritas_url',
        'portofolio_url',
        'status',
        'dibuat_pada',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected static function booted(): void
    {
        static::creating(function (PengajuanPkl $pengajuan) {
            if (empty($pengajuan->uuid)) {
                $pengajuan->uuid = (string) Str::uuid7();
            }
            if (empty($pengajuan->dibuat_pada)) {
                $pengajuan->dibuat_pada = now();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function industri()
    {
        return $this->belongsTo(Industri::class, 'industri_id');
    }

    public function penugasan()
    {
        return $this->hasOne(PembimbingPenugasan::class, 'pengajuan_id');
    }

    public function getKodePengajuanAttribute()
    {
        $year = $this->tanggal_mulai ? $this->tanggal_mulai->format('Y') : date('Y');
        return '#PKL-' . $year . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
