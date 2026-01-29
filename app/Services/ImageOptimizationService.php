<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizationService
{
    private ImageManager $manager;
    
    // Image optimization settings
    private const MAX_WIDTH = 800;
    private const MAX_HEIGHT = 600;
    private const MAX_FILE_SIZE = 2048; // KB
    private const QUALITY = 85;
    private const ALLOWED_FORMATS = ['jpg', 'jpeg', 'png', 'webp'];
    
    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }
    
    /**
     * Optimize and resize uploaded image
     */
    public function optimizeImage(UploadedFile $file, string $directory = 'food-images'): array
    {
        try {
            // Validate file
            $validation = $this->validateImage($file);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message']
                ];
            }
            
            // Generate unique filename
            $filename = $this->generateFilename($file);
            $path = $directory . '/' . $filename;
            
            // Process image
            $image = $this->manager->read($file->getPathname());
            
            // Get original dimensions
            $originalWidth = $image->width();
            $originalHeight = $image->height();
            
            // Calculate new dimensions maintaining aspect ratio
            $dimensions = $this->calculateDimensions($originalWidth, $originalHeight);
            
            // Resize image
            $image->resize($dimensions['width'], $dimensions['height']);
            
            // Convert to RGB if needed (removes transparency for JPEG)
            if (in_array($file->getClientOriginalExtension(), ['png', 'webp']) && 
                $this->shouldConvertToJpeg($file)) {
                $image->toJpeg(self::QUALITY);
                $filename = $this->changeExtension($filename, 'jpg');
                $path = $directory . '/' . $filename;
            }
            
            // Save optimized image
            $encodedImage = $image->toJpeg(self::QUALITY);
            Storage::disk('public')->put($path, $encodedImage);
            
            return [
                'success' => true,
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'filename' => $filename,
                'original_size' => [
                    'width' => $originalWidth,
                    'height' => $originalHeight,
                    'file_size' => $file->getSize()
                ],
                'optimized_size' => [
                    'width' => $dimensions['width'],
                    'height' => $dimensions['height'],
                    'file_size' => strlen($encodedImage)
                ],
                'compression_ratio' => round((1 - strlen($encodedImage) / $file->getSize()) * 100, 2)
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Image processing failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Validate uploaded image
     */
    private function validateImage(UploadedFile $file): array
    {
        // Check file size
        if ($file->getSize() > self::MAX_FILE_SIZE * 1024) {
            return [
                'valid' => false,
                'message' => 'Image file size must be less than ' . self::MAX_FILE_SIZE . 'KB. Current size: ' . round($file->getSize() / 1024, 2) . 'KB'
            ];
        }
        
        // Check file format
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_FORMATS)) {
            return [
                'valid' => false,
                'message' => 'Invalid image format. Allowed formats: ' . implode(', ', self::ALLOWED_FORMATS)
            ];
        }
        
        // Check if it's actually an image
        if (!getimagesize($file->getPathname())) {
            return [
                'valid' => false,
                'message' => 'File is not a valid image'
            ];
        }
        
        return ['valid' => true];
    }
    
    /**
     * Calculate optimal dimensions maintaining aspect ratio
     */
    private function calculateDimensions(int $originalWidth, int $originalHeight): array
    {
        // If image is already within limits, keep original size
        if ($originalWidth <= self::MAX_WIDTH && $originalHeight <= self::MAX_HEIGHT) {
            return [
                'width' => $originalWidth,
                'height' => $originalHeight
            ];
        }
        
        // Calculate aspect ratio
        $aspectRatio = $originalWidth / $originalHeight;
        
        // Determine new dimensions
        if ($originalWidth > $originalHeight) {
            // Landscape orientation
            $newWidth = min($originalWidth, self::MAX_WIDTH);
            $newHeight = round($newWidth / $aspectRatio);
            
            // Check if height exceeds limit
            if ($newHeight > self::MAX_HEIGHT) {
                $newHeight = self::MAX_HEIGHT;
                $newWidth = round($newHeight * $aspectRatio);
            }
        } else {
            // Portrait orientation
            $newHeight = min($originalHeight, self::MAX_HEIGHT);
            $newWidth = round($newHeight * $aspectRatio);
            
            // Check if width exceeds limit
            if ($newWidth > self::MAX_WIDTH) {
                $newWidth = self::MAX_WIDTH;
                $newHeight = round($newWidth / $aspectRatio);
            }
        }
        
        return [
            'width' => (int) $newWidth,
            'height' => (int) $newHeight
        ];
    }
    
    /**
     * Generate unique filename
     */
    private function generateFilename(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $timestamp = now()->format('Y-m-d_H-i-s');
        $random = Str::random(8);
        
        return "{$name}_{$timestamp}_{$random}.{$extension}";
    }
    
    /**
     * Check if image should be converted to JPEG
     */
    private function shouldConvertToJpeg(UploadedFile $file): bool
    {
        // Convert PNG/WEBP to JPEG if file size is large
        return $file->getSize() > 500 * 1024; // 500KB threshold
    }
    
    /**
     * Change file extension
     */
    private function changeExtension(string $filename, string $newExtension): string
    {
        return pathinfo($filename, PATHINFO_FILENAME) . '.' . $newExtension;
    }
    
    /**
     * Delete old image file
     */
    public function deleteImage(string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return true;
    }
    
    /**
     * Get image optimization settings for display
     */
    public static function getSettings(): array
    {
        return [
            'max_width' => self::MAX_WIDTH,
            'max_height' => self::MAX_HEIGHT,
            'max_file_size' => self::MAX_FILE_SIZE,
            'quality' => self::QUALITY,
            'allowed_formats' => self::ALLOWED_FORMATS
        ];
    }
}