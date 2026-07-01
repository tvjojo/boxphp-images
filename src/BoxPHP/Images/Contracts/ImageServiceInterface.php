<?php
/**
 * BoxPHP Images - Image Processing and Upload Package
 *
 * @package BoxPHP\Images\Contracts
 * @author BoxPHP Contributors
 * @copyright Copyright 2026 BoxPHP By tvjojo, asterhuang, 黄波涛; 5viv.com
 * @license Apache-2.0
 * @link https://github.com/boxphp/boxphp-images
 */

namespace BoxPHP\Images\Contracts;

use BoxPHP\Images\ImageService;

/**
 * Image Service Interface
 *
 * @template T of ImageService
 */
interface ImageServiceInterface
{
    /**
     * Upload and process an image
     *
     * @param string $filePath Temporary file path
     * @param string $fileName Custom filename (optional)
     * @param array $options Processing options
     * @return array Processed image info
     */
    public function upload(string $filePath, string $fileName = '', array $options = []): array;

    /**
     * Delete uploaded image
     *
     * @param string $storedName Stored filename
     * @return bool Success
     */
    public function delete(string $storedName): bool;

    /**
     * Get uploaded image info
     *
     * @param string $storedName Stored filename
     * @return array Image info or null
     */
    public function getInfo(string $storedName): ?array;
}