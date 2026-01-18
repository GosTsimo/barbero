<?php

namespace App\Services;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    /**
     * Upload an image to Cloudinary
     *
     * @param UploadedFile $file
     * @param string $folder
     * @param array $options
     * @return array
     */
    public function uploadImage(UploadedFile $file, string $folder = 'portfolio', array $options = []): array
    {
        try {
            $folderPath = config("cloudinary.folders.{$folder}", "barbero/{$folder}");

            $uploadOptions = array_merge([
                'folder' => $folderPath,
                'resource_type' => 'image',
                'transformation' => [
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ],
            ], $options);

            $result = Cloudinary::upload($file->getRealPath(), $uploadOptions);

            return [
                'success' => true,
                'public_id' => $result->getPublicId(),
                'url' => $result->getSecurePath(),
                'width' => $result->getWidth(),
                'height' => $result->getHeight(),
                'format' => $result->getExtension(),
                'size' => $result->getSize(),
                'thumbnail_url' => $this->getTransformedUrl($result->getPublicId(), 'thumbnail'),
                'medium_url' => $this->getTransformedUrl($result->getPublicId(), 'medium'),
            ];
        } catch (\Exception $e) {
            Log::error('Cloudinary upload error', [
                'error' => $e->getMessage(),
                'folder' => $folder,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Upload multiple images
     *
     * @param array $files
     * @param string $folder
     * @return array
     */
    public function uploadMultipleImages(array $files, string $folder = 'portfolio'): array
    {
        $results = [];

        foreach ($files as $index => $file) {
            if ($file instanceof UploadedFile) {
                $result = $this->uploadImage($file, $folder);
                $result['order'] = $index + 1;
                $results[] = $result;
            }
        }

        return $results;
    }

    /**
     * Upload image from base64 string
     *
     * @param string $base64
     * @param string $folder
     * @param array $options
     * @return array
     */
    public function uploadBase64(string $base64, string $folder = 'portfolio', array $options = []): array
    {
        try {
            $folderPath = config("cloudinary.folders.{$folder}", "barbero/{$folder}");

            // Handle data URI format
            if (strpos($base64, 'data:image') === 0) {
                $base64 = $base64; // Keep as is, Cloudinary accepts data URI
            } else {
                $base64 = 'data:image/jpeg;base64,' . $base64;
            }

            $uploadOptions = array_merge([
                'folder' => $folderPath,
                'resource_type' => 'image',
                'transformation' => [
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ],
            ], $options);

            $result = Cloudinary::upload($base64, $uploadOptions);

            return [
                'success' => true,
                'public_id' => $result->getPublicId(),
                'url' => $result->getSecurePath(),
                'width' => $result->getWidth(),
                'height' => $result->getHeight(),
                'format' => $result->getExtension(),
                'size' => $result->getSize(),
                'thumbnail_url' => $this->getTransformedUrl($result->getPublicId(), 'thumbnail'),
                'medium_url' => $this->getTransformedUrl($result->getPublicId(), 'medium'),
            ];
        } catch (\Exception $e) {
            Log::error('Cloudinary base64 upload error', [
                'error' => $e->getMessage(),
                'folder' => $folder,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete an image from Cloudinary
     *
     * @param string $publicId
     * @return array
     */
    public function deleteImage(string $publicId): array
    {
        try {
            $result = Cloudinary::destroy($publicId);

            return [
                'success' => $result['result'] === 'ok',
                'result' => $result['result'],
            ];
        } catch (\Exception $e) {
            Log::error('Cloudinary delete error', [
                'error' => $e->getMessage(),
                'public_id' => $publicId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Delete multiple images
     *
     * @param array $publicIds
     * @return array
     */
    public function deleteMultipleImages(array $publicIds): array
    {
        $results = [];

        foreach ($publicIds as $publicId) {
            $results[$publicId] = $this->deleteImage($publicId);
        }

        return $results;
    }

    /**
     * Get transformed URL for an image
     *
     * @param string $publicId
     * @param string $transformation
     * @return string
     */
    public function getTransformedUrl(string $publicId, string $transformation = 'thumbnail'): string
    {
        $config = config("cloudinary.transformations.portfolio.{$transformation}", [
            'width' => 300,
            'height' => 300,
            'crop' => 'fill',
            'quality' => 'auto',
        ]);

        return cloudinary()->image($publicId)->resize(
            \Cloudinary\Transformation\Resize::fill($config['width'], $config['height'])
        )->delivery(
            \Cloudinary\Transformation\Delivery::quality(\Cloudinary\Transformation\Quality::auto())
        )->delivery(
            \Cloudinary\Transformation\Delivery::format(\Cloudinary\Transformation\Format::auto())
        )->toUrl();
    }

    /**
     * Get all transformation URLs for an image
     *
     * @param string $publicId
     * @return array
     */
    public function getAllTransformations(string $publicId): array
    {
        return [
            'original' => cloudinary()->image($publicId)->toUrl(),
            'thumbnail' => $this->getTransformedUrl($publicId, 'thumbnail'),
            'medium' => $this->getTransformedUrl($publicId, 'medium'),
            'large' => $this->getTransformedUrl($publicId, 'large'),
        ];
    }
}
