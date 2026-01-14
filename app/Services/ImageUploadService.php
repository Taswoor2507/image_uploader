<?php

namespace App\Services;

use App\Models\Image;
use Cloudinary\Api\Admin\UploadConfig;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public function uploadImage(UploadedFile $file, bool $keepLocalCopy = false)
    {
        $localPath = null;
        
        try {
            // Configure Cloudinary directly
            $config = Configuration::instance();
            $config->cloud->cloudName = env('CLOUDINARY_CLOUD_NAME');
            $config->cloud->apiKey = env('CLOUDINARY_API_KEY');
            $config->cloud->apiSecret = env('CLOUDINARY_API_SECRET');
            
            $originalName = $file->getClientOriginalName();
            $localPath = $file->store('uploads', 'public');
            $fullLocalPath = storage_path('app/public/' . $localPath);

            // Upload to Cloudinary using direct API
            $uploadApi = new UploadApi();
            $uploadedFile = $uploadApi->upload(
                $fullLocalPath,
                [
                    'folder' => 'laravel_uploads',
                    'resource_type' => 'image'
                ]
            );

            // Check if upload was successful
            if (!$uploadedFile || !isset($uploadedFile['secure_url'])) {
                throw new Exception('Cloudinary upload failed');
            }

            // Save to database 
            $image = Image::create([
                'original_name' => $originalName,
                'local_path' => $keepLocalCopy ? $localPath : null,
                'cloudinary_url' => $uploadedFile['secure_url'],
                'cloudinary_pulic_id' => $uploadedFile['public_id'] ?? null,
                'cloudinary_format' => $uploadedFile['format'] ?? null,
                'file_size' => $file->getSize()
            ]);

            // Delete local file if not keeping a copy 
            if (!$keepLocalCopy) {
                Storage::disk('public')->delete($localPath);
            }

            return $image;
            
        } catch (\Throwable $th) {
            // Clean up local file if it exists
            if ($localPath) {
                Storage::disk('public')->delete($localPath);
            }
            throw new Exception('Image upload failed: ' . $th->getMessage());
        }
    }
}
