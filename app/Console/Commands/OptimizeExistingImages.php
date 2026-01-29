<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Food;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class OptimizeExistingImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Show what would be optimized without making changes}';
    protected $description = 'Optimize existing food images that were uploaded before the optimization feature';

    private ImageOptimizationService $imageService;

    public function __construct(ImageOptimizationService $imageService)
    {
        parent::__construct();
        $this->imageService = $imageService;
    }

    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        if ($isDryRun) {
            $this->info('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $foods = Food::whereNotNull('image')->get();
        
        if ($foods->isEmpty()) {
            $this->info('No food items with images found.');
            return;
        }

        $this->info("Found {$foods->count()} food items with images.");
        $this->newLine();

        $optimized = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($foods as $food) {
            $this->line("Processing: {$food->name}");
            
            if (!$food->image || !Storage::disk('public')->exists($food->image)) {
                $this->warn("  ⚠️  Image file not found: {$food->image}");
                $skipped++;
                continue;
            }

            try {
                $imagePath = Storage::disk('public')->path($food->image);
                $imageInfo = getimagesize($imagePath);
                
                if (!$imageInfo) {
                    $this->warn("  ⚠️  Invalid image file");
                    $skipped++;
                    continue;
                }

                $currentWidth = $imageInfo[0];
                $currentHeight = $imageInfo[1];
                $currentSize = Storage::disk('public')->size($food->image);

                // Check if optimization is needed
                $settings = ImageOptimizationService::getSettings();
                $needsOptimization = $currentWidth > $settings['max_width'] || 
                                   $currentHeight > $settings['max_height'] || 
                                   $currentSize > ($settings['max_file_size'] * 1024);

                if (!$needsOptimization) {
                    $this->info("  ✅ Already optimized ({$currentWidth}×{$currentHeight}, " . round($currentSize/1024, 2) . "KB)");
                    $skipped++;
                    continue;
                }

                if ($isDryRun) {
                    $this->warn("  🔄 Would optimize: {$currentWidth}×{$currentHeight} (" . round($currentSize/1024, 2) . "KB)");
                    $optimized++;
                    continue;
                }

                // Create a temporary UploadedFile instance
                $tempFile = $this->createTempUploadedFile($imagePath);
                
                if (!$tempFile) {
                    $this->error("  ❌ Could not create temporary file");
                    $errors++;
                    continue;
                }

                // Optimize the image
                $result = $this->imageService->optimizeImage($tempFile, 'food-images');
                
                // Clean up temp file
                @unlink($tempFile->getPathname());

                if (!$result['success']) {
                    $this->error("  ❌ Optimization failed: {$result['message']}");
                    $errors++;
                    continue;
                }

                // Update the food record with new image path
                $oldPath = $food->image;
                $food->update(['image' => $result['path']]);

                // Delete old image
                if ($oldPath !== $result['path']) {
                    Storage::disk('public')->delete($oldPath);
                }

                $this->info("  ✅ Optimized: {$result['original_size']['width']}×{$result['original_size']['height']} → {$result['optimized_size']['width']}×{$result['optimized_size']['height']} ({$result['compression_ratio']}% compression)");
                $optimized++;

            } catch (\Exception $e) {
                $this->error("  ❌ Error: " . $e->getMessage());
                $errors++;
            }
        }

        $this->newLine();
        $this->info("📊 Summary:");
        $this->line("  Optimized: {$optimized}");
        $this->line("  Skipped: {$skipped}");
        $this->line("  Errors: {$errors}");

        if ($isDryRun && $optimized > 0) {
            $this->newLine();
            $this->info("To actually optimize the images, run:");
            $this->line("php artisan images:optimize");
        }
    }

    private function createTempUploadedFile(string $imagePath): ?UploadedFile
    {
        try {
            $tempPath = tempnam(sys_get_temp_dir(), 'img_opt_');
            copy($imagePath, $tempPath);
            
            $originalName = basename($imagePath);
            $mimeType = mime_content_type($tempPath);
            $size = filesize($tempPath);
            
            return new UploadedFile(
                $tempPath,
                $originalName,
                $mimeType,
                null,
                true // test mode
            );
        } catch (\Exception $e) {
            return null;
        }
    }
}