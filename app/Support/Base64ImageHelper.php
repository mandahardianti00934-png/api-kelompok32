<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

class Base64ImageHelper
{
    public const MAX_BYTES = 2 * 1024 * 1024; // 2 MB

    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /**
     * Ubah file gambar upload menjadi string Data URI Base64.
     */
    public static function encodeUploadedFile(UploadedFile $file): string
    {
        $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/png';
        if ($mime === 'image/jpg') {
            $mime = 'image/jpeg';
        }

        if (!in_array($mime, self::ALLOWED_MIMES, true)) {
            throw new InvalidArgumentException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
        }

        $binary = file_get_contents($file->getRealPath());
        if ($binary === false || strlen($binary) === 0) {
            throw new InvalidArgumentException('File gambar tidak dapat dibaca.');
        }

        if (strlen($binary) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Ukuran gambar maksimal 2 MB.');
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    /**
     * Ubah file lokal (misalnya untuk seeder) menjadi string Data URI Base64.
     */
    public static function encodeLocalPath(string $absolutePath): ?string
    {
        if (!is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }

        $binary = file_get_contents($absolutePath);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }

        $mime = 'image/png';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $detected = finfo_buffer($finfo, $binary);
                finfo_close($finfo);
                if (is_string($detected) && in_array($detected, self::ALLOWED_MIMES, true)) {
                    $mime = $detected;
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($binary);
    }

    /**
     * Validasi dan normalisasi input teks Base64 (baik Data URI penuh maupun raw base64).
     */
    public static function normalizeBase64String(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $trimmed = trim($input);
        if ($trimmed === '') {
            return null;
        }

        $mime = null;
        $rawBase64 = $trimmed;

        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/s', $trimmed, $matches)) {
            $mime = strtolower($matches[1]);
            if ($mime === 'image/jpg') {
                $mime = 'image/jpeg';
            }
            if (!in_array($mime, self::ALLOWED_MIMES, true)) {
                throw new InvalidArgumentException('Tipe MIME Base64 harus image/jpeg, image/png, image/webp, atau image/gif.');
            }
            $rawBase64 = $matches[2];
        }

        $cleaned = preg_replace('/\s+/', '', $rawBase64);
        $decoded = base64_decode($cleaned, true);

        if ($decoded === false || strlen($decoded) === 0) {
            throw new InvalidArgumentException('String Base64 tidak valid.');
        }

        if (strlen($decoded) > self::MAX_BYTES) {
            throw new InvalidArgumentException('Ukuran gambar Base64 melebihi batas maksimal 2 MB.');
        }

        if ($mime === null) {
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $detected = finfo_buffer($finfo, $decoded);
                    finfo_close($finfo);
                    if (is_string($detected) && in_array($detected, self::ALLOWED_MIMES, true)) {
                        $mime = $detected;
                    }
                }
            }
            if ($mime === null) {
                throw new InvalidArgumentException('Konten Base64 bukan gambar valid (JPG/PNG/WEBP/GIF).');
            }
        }

        return 'data:' . $mime . ';base64,' . $cleaned;
    }

    /**
     * Ekstrak metadata ringkas dari string Data URI Base64.
     */
    public static function inspect(?string $dataUri): array
    {
        if (!$dataUri) {
            return [
                'has_image'   => false,
                'mime_type'   => null,
                'text_length' => 0,
                'approx_kb'   => 0,
                'preview'     => null,
            ];
        }

        $mime = 'image/png';
        $payload = $dataUri;
        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/s', $dataUri, $matches)) {
            $mime = $matches[1];
            $payload = $matches[2];
        }

        $approxBytes = (int) floor((strlen($payload) * 3) / 4);

        return [
            'has_image'   => true,
            'mime_type'   => $mime,
            'text_length' => strlen($dataUri),
            'approx_kb'   => round($approxBytes / 1024, 2),
            'preview'     => substr($dataUri, 0, 80) . (strlen($dataUri) > 80 ? '...' : ''),
        ];
    }
}
