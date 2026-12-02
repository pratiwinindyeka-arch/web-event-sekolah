<?php
namespace App\Services;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class QrService
{
    /** Hasilkan gambar PNG (binary string) dari teks token. */
    public static function png(string $data): string
    {
        $result = (new Builder(
            writer: new PngWriter(),
            data: $data,
            size: 300,
            margin: 10,
        ))->build();

        return $result->getString();
    }
}
