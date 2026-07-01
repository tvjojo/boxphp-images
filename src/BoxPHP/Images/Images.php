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
use BoxPHP\Images\ImageController;
use BoxPHP\Images\ImageServiceProvider;

class Images
{
    /**
     * @var ImageService Image service
     */
    public ImageService $service;

    /**
     * @var ImageController Image controller
     */
    public ImageController $controller;

    /**
     * @var ImageServiceProvider Service provider
     */
    public ImageServiceProvider $provider;

    public function __construct(
        ImageService $service,
        ImageController $controller,
        ImageServiceProvider $provider
    ) {
        $this->service = $service;
        $this->controller = $controller;
        $this->provider = $provider;
    }
}