<?php
/**
 * BoxPHP Images - Image Processing and Upload Package
 *
 * @package BoxPHP\Images
 * @author BoxPHP Contributors
 * @copyright Copyright 2026 BoxPHP By tvjojo, asterhuang, 黄波涛; 5viv.com
 * @license Apache-2.0
 * @link https://github.com/boxphp/boxphp-images
 */

namespace BoxPHP\Images;

use BoxPHP\Images\ImageService;

class ImageController
{
    /**
     * @var ImageService Image service
     */
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Handle file upload
     *
     * @param array $files $_FILES array
     * @param array $options Processing options
     * @return array Upload result
     */
    public function upload(array $files, array $options = []): array
    {
        if (!isset($files['image']) || $files['image']['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('No valid image file uploaded');
        }

        $file = $files['image'];
        $tempPath = $file['tmp_name'];
        $fileName = $file['name'];

        if (empty($fileName)) {
            throw new \RuntimeException('No file name provided');
        }

        try {
            $result = $this->imageService->upload($tempPath, $fileName, $options);
            return [
                'success' => true,
                'message' => 'Image uploaded successfully',
                'data' => $result
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Delete uploaded image
     *
     * @param string $storedName Stored filename
     * @return array Delete result
     */
    public function delete(string $storedName): array
    {
        $success = $this->imageService->delete($storedName);

        return [
            'success' => $success,
            'message' => $success ? 'Image deleted successfully' : 'Failed to delete image',
            'data' => null
        ];
    }

    /**
     * Get image info
     *
     * @param string $storedName Stored filename
     * @return array Get result
     */
    public function getInfo(string $storedName): array
    {
        $info = $this->imageService->getInfo($storedName);

        if ($info) {
            return [
                'success' => true,
                'message' => 'Image info retrieved successfully',
                'data' => $info
            ];
        }

        return [
            'success' => false,
            'message' => 'Image not found',
            'data' => null
        ];
    }
}