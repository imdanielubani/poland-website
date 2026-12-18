<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Stores administrator-uploaded images safely:
 * - content is decoded and re-encoded with GD, which discards metadata
 *   (EXIF/GPS) and anything appended to the file;
 * - the stored name is random and the extension comes from the re-encoded
 *   format, never from the client;
 * - very large images are downscaled.
 * SVG and other script-capable formats are not accepted.
 */
final class MediaUploader
{
    public const MAX_EDGE = 2560;

    private const MAX_PIXELS = 24_000_000;

    /** Approximate GD memory per pixel (truecolour + working copy when scaling). */
    private const BYTES_PER_PIXEL = 10;

    private const PROCESSING_MEMORY = '512M';

    private const QUALITY = 82;

    public function store(UploadedFile $file, string $alt, string $folder, ?int $userId): Media
    {
        $info = @getimagesize($file->getRealPath());
        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw ValidationException::withMessages(['file' => 'The file is not a supported image (JPEG, PNG or WebP).']);
        }
        [$width, $height] = $info;
        if ($width * $height > self::MAX_PIXELS || ! $this->ensureMemory($width * $height * self::BYTES_PER_PIXEL)) {
            throw ValidationException::withMessages(['file' => 'The image dimensions are too large. Please upload an image under 24 megapixels.']);
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file->getRealPath()),
        };
        if ($image === false) {
            throw ValidationException::withMessages(['file' => 'The image could not be read.']);
        }

        $image = $this->orient($image, $file, $info[2]);
        $image = $this->downscale($image);
        $width = imagesx($image);
        $height = imagesy($image);

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);
        ob_start();
        $ok = imagewebp($image, null, self::QUALITY);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        if (! $ok || $bytes === '') {
            throw new RuntimeException('Image encoding failed.');
        }

        $path = 'media/'.now()->format('Y/m').'/'.Str::uuid()->toString().'.webp';
        Storage::disk('public')->put($path, $bytes, ['visibility' => 'public']);

        $media = new Media(['alt_text' => $alt, 'folder' => $folder]);
        $media->forceFill([
            'disk' => 'public',
            'path' => $path,
            'original_name' => Str::limit(preg_replace('/[^\pL\pN ._-]/u', '', $file->getClientOriginalName()) ?: 'image', 180, ''),
            'mime_type' => 'image/webp',
            'size' => strlen($bytes),
            'width' => $width,
            'height' => $height,
            'uploaded_by' => $userId,
        ])->save();

        return $media;
    }

    public function delete(Media $media): void
    {
        Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }

    /** Applies the EXIF orientation of JPEG photographs before metadata is discarded. */
    private function orient(\GdImage $image, UploadedFile $file, int $type): \GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }
        $orientation = (int) (@exif_read_data($file->getRealPath())['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }

    private function downscale(\GdImage $image): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, self::MAX_EDGE / max($w, $h));
        if ($scale >= 1) {
            return $image;
        }

        $scaled = imagescale($image, (int) round($w * $scale), (int) round($h * $scale), IMG_BICUBIC);
        if ($scaled === false) {
            return $image;
        }
        imagedestroy($image);

        return $scaled;
    }

    /** Raises the memory limit for this request if needed (where the host allows it). */
    private function ensureMemory(int $needed): bool
    {
        $limit = $this->bytes((string) ini_get('memory_limit'));
        if ($limit < 0 || memory_get_usage() + $needed < $limit) {
            return true;
        }
        @ini_set('memory_limit', self::PROCESSING_MEMORY);
        $limit = $this->bytes((string) ini_get('memory_limit'));

        return $limit < 0 || memory_get_usage() + $needed < $limit;
    }

    private function bytes(string $value): int
    {
        $value = trim($value);
        if ($value === '-1') {
            return -1;
        }
        $number = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
