<?php

namespace App\Http\Services\Admin;

use App\Http\Interfaces\Services\Admin\StoreAttachmentServiceInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreAttachmentService implements StoreAttachmentServiceInterface
{
    public function storeImage(string $srcPath): string
    {
        return parse_url($srcPath, PHP_URL_PATH);
    }

    public function storeBase64Image(string $image): string
    {
        try {
            // Decode the image
            $exploded = explode(',', $image);
            $decoded = base64_decode(end($exploded));

            // Generate a filename with extension
            $extension = $this->getImageExtension($exploded[0]);
            $filename = Str::random(10) . '.' . $extension;

            $path = 'profiles-imgs/' . $filename;

            // Store the image
            Storage::disk('public')->put($path, $decoded);

            return 'storage/' . $path;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function storeFile($file, string $srcPath): string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(10) . uniqid() . '.' . $extension;

        Storage::disk('public')->putFileAs($srcPath, $file, $filename);
        return 'storage/' . $srcPath . '/' . $filename;
    }

    private function getImageExtension($base64Header)
    {
        preg_match('/data:image\/(.*?);base64/', $base64Header, $matches);
        return $matches[1];
    }
}
