<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\StoreDokumentasiRequest;
use Illuminate\Http\UploadedFile;

class StoreDokumentasiApiRequest extends StoreDokumentasiRequest
{
    protected function prepareForValidation(): void
    {
        // Izinkan mobile mengirim 'file' tunggal atau 'dokumentasi' tunggal dan konversi menjadi array 'dokumentasi'
        if (! $this->hasFile('dokumentasi') && $this->hasFile('file')) {
            $file = $this->file('file');
            $files = is_array($file) ? $file : [$file];
            $this->files->set('dokumentasi', $files);
            $this->merge(['dokumentasi' => $files]);
        } elseif ($this->hasFile('dokumentasi')) {
            $dok = $this->file('dokumentasi');
            if ($dok instanceof UploadedFile) {
                $this->files->set('dokumentasi', [$dok]);
                $this->merge(['dokumentasi' => [$dok]]);
            }
        }
    }
}
