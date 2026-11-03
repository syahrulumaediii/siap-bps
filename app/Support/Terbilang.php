<?php

namespace App\Support;

class Terbilang
{
    /**
     * Basis kata bilangan dalam bahasa Indonesia.
     *
     * @var array<int, string>
     */
    private const SATUAN = [
        '',
        'Satu',
        'Dua',
        'Tiga',
        'Empat',
        'Lima',
        'Enam',
        'Tujuh',
        'Delapan',
        'Sembilan',
        'Sepuluh',
        'Sebelas',
    ];

    /**
     * Konversi angka nominal menjadi kalimat terbilang rupiah.
     */
    public static function make(float|int|string $angka, string $akhiran = 'Rupiah'): string
    {
        $nilai = (int) round((float) $angka);

        if ($nilai === 0) {
            return trim('Nol '.$akhiran);
        }

        if ($nilai < 0) {
            return trim('Minus '.self::konversi(abs($nilai)).' '.$akhiran);
        }

        return trim(self::konversi($nilai).' '.$akhiran);
    }

    /**
     * Rekursi konversi bilangan bulat positif.
     */
    private static function konversi(int $nilai): string
    {
        if ($nilai < 12) {
            return self::SATUAN[$nilai];
        }

        if ($nilai < 20) {
            return self::SATUAN[$nilai - 10].' Belas';
        }

        if ($nilai < 100) {
            $sisa = $nilai % 10;

            return trim(self::SATUAN[(int) ($nilai / 10)].' Puluh '.self::SATUAN[$sisa]);
        }

        if ($nilai < 200) {
            return trim('Seratus '.self::konversi($nilai - 100));
        }

        if ($nilai < 1000) {
            return trim(self::SATUAN[(int) ($nilai / 100)].' Ratus '.self::konversi($nilai % 100));
        }

        if ($nilai < 2000) {
            return trim('Seribu '.self::konversi($nilai - 1000));
        }

        if ($nilai < 1000000) {
            return trim(self::konversi((int) ($nilai / 1000)).' Ribu '.self::konversi($nilai % 1000));
        }

        if ($nilai < 1000000000) {
            return trim(self::konversi((int) ($nilai / 1000000)).' Juta '.self::konversi($nilai % 1000000));
        }

        if ($nilai < 1000000000000) {
            return trim(self::konversi((int) ($nilai / 1000000000)).' Miliar '.self::konversi($nilai % 1000000000));
        }

        return trim(self::konversi((int) ($nilai / 1000000000000)).' Triliun '.self::konversi($nilai % 1000000000000));
    }
}
