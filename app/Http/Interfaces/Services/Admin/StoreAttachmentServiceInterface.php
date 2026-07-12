<?php

declare(strict_types=1);

namespace App\Http\Interfaces\Services\Admin;

use Illuminate\Http\UploadedFile;

interface StoreAttachmentServiceInterface
{
    public function storeImage(string $srcPath): string;

    public function storeBase64Image(string $image): string;

    public function storeFile($file, string $srcPath): string;
}
