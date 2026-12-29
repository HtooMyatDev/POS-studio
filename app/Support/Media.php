<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function diskName(): string
    {
        return (string) config('filesystems.default', 'local');
    }

    public static function usesCloudDisk(): bool
    {
        return in_array(self::diskName(), ['r2', 's3'], true);
    }

    public static function upload(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $fileName = uniqid() . '_' . $baseName . '.' . $extension;

        if (self::usesCloudDisk()) {
            Storage::disk(self::diskName())->putFileAs($folder, $file, $fileName);
        } else {
            $targetDir = public_path($folder);
            if (! is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }
            $file->move($targetDir, $fileName);
        }

        return $fileName;
    }

    public static function delete(?string $fileName, string $folder): void
    {
        if (empty($fileName)) {
            return;
        }

        $folder = trim($folder, '/');

        if (self::usesCloudDisk()) {
            Storage::disk(self::diskName())->delete($folder . '/' . ltrim($fileName, '/'));
            return;
        }

        $path = public_path($folder . '/' . ltrim($fileName, '/'));
        if (file_exists($path)) {
            unlink($path);
        }
    }

    public static function url(?string $fileName, string $folder, ?string $fallback = null): string
    {
        if (empty($fileName)) {
            return $fallback ? asset($fallback) : '';
        }

        if (str_starts_with($fileName, 'http://') || str_starts_with($fileName, 'https://')) {
            return $fileName;
        }

        $folder = trim($folder, '/');
        $cleanName = ltrim($fileName, '/');

        if (self::usesCloudDisk()) {
            $baseUrl = config('filesystems.disks.' . self::diskName() . '.url');
            if (! empty($baseUrl)) {
                return rtrim($baseUrl, '/') . '/' . $folder . '/' . $cleanName;
            }

            return Storage::disk(self::diskName())->url($folder . '/' . $cleanName);
        }

        return asset($folder . '/' . $cleanName);
    }
}
