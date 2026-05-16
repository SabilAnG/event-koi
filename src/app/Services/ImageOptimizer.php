<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Resize & compress uploaded image, return storage path.
     *
     * @param  UploadedFile  $file
     * @param  string  $folder  (e.g. "avatars", "contestants", "payment-proofs")
     * @param  int  $maxWidth  Resize jika lebih besar
     * @param  int  $quality  1-100
     */
    public function store(UploadedFile $file, string $folder, int $maxWidth = 1600, int $quality = 82): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $isJpeg = in_array($ext, ['jpg', 'jpeg']);
        $isPng  = $ext === 'png';
        $isWebp = $ext === 'webp';

        if (! ($isJpeg || $isPng || $isWebp)) {
            // Fallback: simpan apa adanya
            return $file->store($folder, 'public');
        }

        $src = match (true) {
            $isJpeg => @imagecreatefromjpeg($file->getRealPath()),
            $isPng  => @imagecreatefrompng($file->getRealPath()),
            $isWebp => @imagecreatefromwebp($file->getRealPath()),
        };

        if (! $src) {
            return $file->store($folder, 'public');
        }

        $w = imagesx($src);
        $h = imagesy($src);

        if ($w > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round($h * ($maxWidth / $w));
            $resized = imagecreatetruecolor($newW, $newH);

            if ($isPng || $isWebp) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
            imagedestroy($src);
            $src = $resized;
        }

        // Convert to JPEG untuk hemat (kecuali kalau transparan)
        $filename = $folder.'/'.Str::random(40).'.jpg';
        $absPath = storage_path('app/public/'.$filename);
        if (! is_dir(dirname($absPath))) {
            @mkdir(dirname($absPath), 0775, true);
        }

        // PNG dengan transparency → keep as PNG
        if ($isPng) {
            $filename = $folder.'/'.Str::random(40).'.png';
            $absPath = storage_path('app/public/'.$filename);
            if (! is_dir(dirname($absPath))) @mkdir(dirname($absPath), 0775, true);
            imagepng($src, $absPath, 8);
        } else {
            imagejpeg($src, $absPath, $quality);
        }
        imagedestroy($src);

        return $filename;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
