<?php

namespace App\Exceptions;

use RuntimeException;

class LaporanTemplateException extends RuntimeException
{
    /**
     * Template is missing from local storage.
     */
    public static function belumTersedia(): self
    {
        return new self('Template laporan belum tersedia. Hubungi administrator.');
    }

    /**
     * Template exists but cannot be opened or processed.
     */
    public static function tidakValid(): self
    {
        return new self('Template laporan belum tersedia atau tidak dapat diproses. Hubungi administrator.');
    }

    /**
     * Uploaded template is not a valid Word document.
     */
    public static function unggahanTidakValid(): self
    {
        return new self('Template laporan tidak valid. Pastikan file .docx dapat dibuka.');
    }
}

