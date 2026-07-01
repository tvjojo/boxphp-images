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

use Psr\Container\ContainerInterface;

class ImageServiceProvider
{
    /**
     * @var ContainerInterface PSR Container
     */
    protected ContainerInterface $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    /**
     * Register services
     *
     * @return void
     */
    public function register(): void
    {
        $this->container->set('images.service', function () {
            return new ImageService();
        });

        $this->container->set('images.controller', function ($container) {
            return new ImageController($container->get('images.service'));
        });

        $this->container->set('images', function ($container) {
            return $container->get('images.controller');
        });
    }
}