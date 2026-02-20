<?php

namespace App\Observers;

use App\Models\Konten;

class KontenObserver
{
    /**
     * Handle the Konten "created" event.
     */
    public function created(Konten $konten): void
    {
        // Cari kegiatan terkait
        $kegiatan = $konten->kegiatan;

        // Jika ada, ubah statusnya jadi 'selesai'
        if ($kegiatan) {
            $kegiatan->update([
                'status' => 'selesai'
            ]);
        }
    }

    /**
     * Handle the Konten "deleted" event.
     */
    public function deleted(Konten $konten): void
    {
        // Opsional: Kalau rencana konten dihapus, status kegiatan balik jadi pending?
        // Kalau mau, uncomment baris bawah ini:

        // if ($konten->kegiatan) {
        //     $konten->kegiatan->update(['status' => 'pending']);
        // }
    }
}
