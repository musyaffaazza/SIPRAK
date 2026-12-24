<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $public = Storage::disk('public');
        $local = Storage::disk('local');
        $paths = [];

        foreach (['dokumen-pkl', 'surat-balasan', 'izin', 'sakit', 'jurnal'] as $directory) {
            $paths = [...$paths, ...$public->allFiles($directory)];
        }

        foreach ($paths as $path) {
            if ($local->exists($path)) {
                continue;
            }

            $local->put($path, $public->get($path));
            $public->delete($path);
        }
    }

    public function down(): void
    {
        $public = Storage::disk('public');
        $local = Storage::disk('local');
        $paths = [];

        foreach (['dokumen-pkl', 'surat-balasan', 'izin', 'sakit', 'jurnal'] as $directory) {
            $paths = [...$paths, ...$local->allFiles($directory)];
        }

        foreach ($paths as $path) {
            if ($public->exists($path)) {
                continue;
            }

            $public->put($path, $local->get($path));
            $local->delete($path);
        }
    }
};
