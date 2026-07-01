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

/**
 * Image Controller Interface
 */
interface ImageControllerInterface
{
    /**
     * Handle file upload
     *
     * @param array $files $_FILES array
     * @param array $options Processing options
     * @return array Upload result
     */
    public function upload(array $files, array $options = []): array;

    /**
     * Delete uploaded image
     *
     * @param string $storedName Stored filename
     * @return array Delete result
     */
    public function delete(string $storedName): array;

    /**
     * Get image info
     *
     * @param string $storedName Stored filename
     * @return array Get result
     */
    public function getInfo(string $storedName): array;
}