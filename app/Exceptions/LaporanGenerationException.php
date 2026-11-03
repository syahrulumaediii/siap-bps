<?php

namespace App\Exceptions;

use RuntimeException;

class LaporanGenerationException extends RuntimeException
{
    /**
     * Report could not be generated.
     */
    public static function gagal(): self
    {
        return new self('Laporan gagal dibuat. Silakan coba kembali atau hubungi administrator.');
    }
}
