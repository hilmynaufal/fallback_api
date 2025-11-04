<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait FileUploadTrait
{
    /**
     * Upload file to specified folder
     *
     * @param UploadedFile $file
     * @param string $folder
     * @return string Path to uploaded file
     */
    public function uploadFile(UploadedFile $file, string $folder = 'uploads/dokumentasi'): string
    {
        // Ensure folder exists
        $fullPath = public_path($folder);
        if (!File::exists($fullPath)) {
            File::makeDirectory($fullPath, 0755, true);
        }

        // Generate unique filename
        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

        // Move file to public folder
        $file->move($fullPath, $filename);

        // Return relative path
        return $folder . '/' . $filename;
    }

    /**
     * Delete file from public folder
     *
     * @param string|null $path
     * @return bool
     */
    public function deleteFile(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        $fullPath = public_path($path);

        if (File::exists($fullPath)) {
            return File::delete($fullPath);
        }

        return false;
    }

    /**
     * Get full URL for a file path
     *
     * @param string|null $path
     * @return string|null
     */
    public function getFileUrl(?string $path): ?string
    {
        return $path ? url($path) : null;
    }
}
