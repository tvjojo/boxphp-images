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

class ImageService
{
    /**
     * @var string Upload directory
     */
    protected string $uploadDir;

    /**
     * @var array Allowed extensions
     */
    protected array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    /**
     * @var int Maximum file size in bytes
     */
    protected int $maxFileSize = 10 * 1024 * 1024; // 10MB

    public function __construct()
    {
        $this->uploadDir = $this->getUploadDirectory();
        $this->ensureUploadDirectoryExists();
    }

    /**
     * Upload and process an image
     *
     * @param string $filePath Temporary file path
     * @param string $fileName Custom filename (optional)
     * @param array $options Processing options
     * @return array Processed image info
     */
    public function upload(string $filePath, string $fileName = '', array $options = []): array
    {
        if (!is_uploaded_file($filePath)) {
            throw new \InvalidArgumentException('File is not a valid uploaded file');
        }

        $extension = strtolower(pathinfo($fileName ?: $filePath, PATHINFO_EXTENSION));
        $this->validateFile($extension, $filePath);

        $originalName = $fileName ?: basename($filePath);
        $storedName = $this->generateStoredName($originalName);
        $fullPath = $this->uploadDir . DIRECTORY_SEPARATOR . $storedName;

        if (!move_uploaded_file($filePath, $fullPath)) {
            throw new \RuntimeException('Failed to move uploaded file');
        }

        $result = [
            'original_name' => $originalName,
            'stored_name' => $storedName,
            'path' => $fullPath,
            'extension' => $extension,
            'size' => filesize($fullPath),
            'mime_type' => $this->getMimeType($fullPath),
            'width' => $options['width'] ?? null,
            'height' => $options['height'] ?? null,
            'uploaded_at' => date('Y-m-d H:i:s'),
        ];

        if (isset($options['width'], $options['height'])) {
            $this->resizeImage($fullPath, $options['width'], $options['height']);
            $result['resized'] = true;
        }

        return $result;
    }

    /**
     * Validate uploaded file
     *
     * @param string $extension File extension
     * @param string $filePath File path
     * @return void
     * @throws \InvalidArgumentException
     */
    protected function validateFile(string $extension, string $filePath): void
    {
        if (!in_array($extension, $this->allowedExtensions)) {
            throw new \InvalidArgumentException("Invalid file extension: {$extension}");
        }

        $size = filesize($filePath);
        if ($size > $this->maxFileSize) {
            throw new \InvalidArgumentException("File size exceeds maximum limit");
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($filePath);
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

        if (!in_array($mimeType, $allowedMimeTypes)) {
            throw new \InvalidArgumentException("Invalid file MIME type: {$mimeType}");
        }
    }

    /**
     * Get upload directory
     *
     * @return string Upload directory path
     */
    protected function getUploadDirectory(): string
    {
        $baseDir = $_SERVER['DOCUMENT_ROOT'] ?? dirname(__DIR__, 2);
        $uploadDir = $baseDir . '/uploads/images';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        return $uploadDir;
    }

    /**
     * Ensure upload directory exists
     *
     * @return void
     */
    protected function ensureUploadDirectoryExists(): void
    {
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Generate stored filename
     *
     * @param string $originalName Original filename
     * @return string Stored filename
     */
    protected function generateStoredName(string $originalName): string
    {
        $timestamp = time();
        $random = mt_rand(1000, 9999);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);

        return $timestamp . '_' . $random . '_' . $baseName . '.' . $extension;
    }

    /**
     * Get MIME type of file
     *
     * @param string $filePath File path
     * @return string MIME type
     */
    protected function getMimeType(string $filePath): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return $finfo->file($filePath);
    }

    /**
     * Resize image
     *
     * @param string $filePath File path
     * @param int $width Target width
     * @param int $height Target height
     * @return void
     */
    protected function resizeImage(string $filePath, int $width, int $height): void
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg($filePath);
                $output = imagecreatetruecolor($width, $height);
                imagescale($output, $width, $height);
                imagecopyresampled($output, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));
                imagejpeg($output, $filePath);
                imagedestroy($image);
                imagedestroy($output);
                break;

            case 'png':
                $image = imagecreatefrompng($filePath);
                $output = imagecreatetruecolor($width, $height);
                imagescale($output, $width, $height);
                imagecopyresampled($output, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));
                imagepng($output, $filePath);
                imagedestroy($image);
                imagedestroy($output);
                break;

            case 'gif':
                $image = imagecreatefromgif($filePath);
                $output = imagecreatetruecolor($width, $height);
                imagescale($output, $width, $height);
                imagecopyresampled($output, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));
                imagegif($output, $filePath);
                imagedestroy($image);
                imagedestroy($output);
                break;
        }
    }

    /**
     * Delete uploaded image
     *
     * @param string $storedName Stored filename
     * @return bool Success
     */
    public function delete(string $storedName): bool
    {
        $filePath = $this->uploadDir . DIRECTORY_SEPARATOR . $storedName;

        if (file_exists($filePath) && is_file($filePath)) {
            return unlink($filePath);
        }

        return false;
    }

    /**
     * Get uploaded image info
     *
     * @param string $storedName Stored filename
     * @return array Image info or null
     */
    public function getInfo(string $storedName): ?array
    {
        $filePath = $this->uploadDir . DIRECTORY_SEPARATOR . $storedName;

        if (file_exists($filePath) && is_file($filePath)) {
            return [
                'stored_name' => $storedName,
                'path' => $filePath,
                'size' => filesize($filePath),
                'mime_type' => $this->getMimeType($filePath),
                'extension' => strtolower(pathinfo($filePath, PATHINFO_EXTENSION)),
                'modified_at' => filemtime($filePath),
            ];
        }

        return null;
    }
}