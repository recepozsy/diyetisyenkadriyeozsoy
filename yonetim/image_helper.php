<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageHelper
{
    private $manager;

    public function __construct()
    {
        // create new image manager with GD driver
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Process a blog cover image.
     * Saves a main image (default 1280x720, 16:9) and a thumbnail (640x360) in WebP format.
     *
     * @param string $sourcePath Path to the uploaded temporary file
     * @param string $targetDir Directory to save the main image (e.g., __DIR__ . '/../images/')
     * @param string $fileName Base filename without extension
     * @param int $width Main image width (default 1280)
     * @param int $height Main image height (default 720)
     * @return array|false Associative array with 'main' and 'thumbnail' relative paths, or false on failure.
     */
    public function processBlogCover($sourcePath, $targetDir, $fileName, $width = 1280, $height = 720)
    {
        try {
            // Ensure target directories exist
            $mainDir = rtrim($targetDir, '/');
            $thumbDir = $mainDir . '/thumbnail';

            if (!is_dir($mainDir)) mkdir($mainDir, 0777, true);
            if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);

            $webpFileName = $fileName . '.webp';
            $mainTargetPath = $mainDir . '/' . $webpFileName;
            $thumbTargetPath = $thumbDir . '/' . $webpFileName;

            // Read image from file
            $image = $this->manager->read($sourcePath);

            // Create Main Image: Center crop to the given size (16:9 by default)
            // cover() resizes and crops to fill the given dimensions while maintaining aspect ratio
            $mainImage = clone $image;
            $mainImage->cover($width, $height);
            $mainImage->toWebp(80)->save($mainTargetPath);

            // Create Thumbnail: Center crop to 16:9 (640x360)
            $thumbImage = clone $image;
            $thumbImage->cover(640, 360);
            $thumbImage->toWebp(80)->save($thumbTargetPath);

            // Return relative paths (assuming $targetDir resolves to something like 'images/')
            // We'll return just the filename parts to be consistent with how it's used
            return [
                'main' => 'images/' . $webpFileName,
                'thumbnail' => '/images/thumbnail/' . $webpFileName
            ];
        } catch (Exception $e) {
            error_log("Image processing error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Process a CKEditor inline image.
     * Resizes to a max width of 1200px (maintaining aspect ratio) and saves as WebP.
     *
     * @param string $sourcePath Path to the uploaded temporary file
     * @param string $targetDir Directory to save the image (e.g., __DIR__ . '/../public/images/')
     * @param string $fileName Base filename without extension
     * @return string|false Relative URL path on success, false on failure.
     */
    public function processInlineImage($sourcePath, $targetDir, $fileName)
    {
        try {
            $dir = rtrim($targetDir, '/');
            if (!is_dir($dir)) mkdir($dir, 0777, true);

            $webpFileName = $fileName . '.webp';
            $targetPath = $dir . '/' . $webpFileName;

            $image = $this->manager->read($sourcePath);

            // Scale down if width is greater than 1200px, otherwise keep original dimensions
            $width = $image->width();
            if ($width > 1200) {
                // scaleToWidth maintains aspect ratio automatically in v3
                $image->scaleDown(width: 1200);
            }

            $image->toWebp(80)->save($targetPath);

            // Return relative path from web root
            return '../public/images/' . $webpFileName;

        } catch (Exception $e) {
             error_log("Inline image processing error: " . $e->getMessage());
             return false;
        }
    }
}
