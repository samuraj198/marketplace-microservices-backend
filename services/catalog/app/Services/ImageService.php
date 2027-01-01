<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImageService
{
    public function uploadImage(Model $model, UploadedFile $file): string
    {
        $entityType = strtolower(class_basename($model));
        Log::info("ImageService: uploading image", [
            'entity_type' => $entityType,
            'image_name' => $file->getClientOriginalName()
        ]);
        try {
            $response = Http::timeout(20)->attach(
                'img',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post('http://image_processor:8080/process', [
                'entity_type' => $entityType,
            ]);

            if ($response->failed()) {
                throw new \RuntimeException('Ошибка обработки картинки: ' .
                $response->json('error') ?? $response->body());
            }

            Log::info("ImageService: uploaded image", [
                'entity_type' => $entityType,
                'new_image_name' => $response->json('filename')
            ]);

            return $response->json('filename');
        } catch (\Throwable $e) {
            Log::error("ImageService: uploading image failed", [
                'entity_type' => $entityType,
                'image_name' => $file->getClientOriginalName(),
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw $e;
        }
    }
}
