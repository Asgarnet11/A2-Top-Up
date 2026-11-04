<?php

declare(strict_types=1);

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class ImageService
{
    protected const MAX_FILE_SIZE = 2097152; // 2MB in bytes
    protected const ALLOWED_MIME_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate authentic binary MIME type, enforce size limits, and convert to optimized WebP.
     *
     * @return array{path: string, width: int, height: int}
     * @throws RuntimeException
     */
    public function processUploadToWebp(UploadedFile $file, string $subfolder = 'popups', int $quality = 85): array
    {
        if (! $file->isValid()) {
            throw new RuntimeException($file->getErrorString() . '(' . $file->getError() . ')');
        }

        if ($file->getSize() > self::MAX_FILE_SIZE) {
            throw new RuntimeException('Ukuran berkas melebihi batas maksimal 2MB.');
        }

        $tmpPath = $file->getTempName();

        // Authentic binary MIME check using finfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $realMime = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        if (! isset(self::ALLOWED_MIME_TYPES[$realMime])) {
            throw new RuntimeException('Format berkas tidak valid. Hanya JPG, PNG, dan WebP yang diizinkan.');
        }

        // Target directory setup
        $targetDir = FCPATH . 'uploads/' . trim($subfolder, '/') . '/';
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $randomName = 'popup_' . bin2hex(random_bytes(8)) . '_' . time() . '.webp';
        $destPath = $targetDir . $randomName;

        // Load image into GD resource
        $image = match ($realMime) {
            'image/jpeg' => @imagecreatefromjpeg($tmpPath),
            'image/png'  => @imagecreatefrompng($tmpPath),
            'image/webp' => @imagecreatefromwebp($tmpPath),
            default      => false,
        };

        if ($image === false) {
            throw new RuntimeException('Gagal memproses berkas gambar.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        // Preserve alpha transparency for PNG/WebP conversions
        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        // Save as optimized WebP
        $success = imagewebp($image, $destPath, $quality);
        imagedestroy($image);

        if (! $success || ! file_exists($destPath)) {
            throw new RuntimeException('Gagal mengonversi gambar ke format WebP.');
        }

        return [
            'path'   => '/uploads/' . trim($subfolder, '/') . '/' . $randomName,
            'width'  => $width,
            'height' => $height,
        ];
    }
}

