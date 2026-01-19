<?php
/**
 * Copyright (c) 2026. All rights reserved.
 * @author: Volodymyr Hryvinskyi <mailto:volodymyr@hryvinskyi.com>
 */

declare(strict_types=1);

namespace Hryvinskyi\SeoRobotsProductApi\Api;

use Magento\Catalog\Model\Product;

interface ProductRobotsResolverInterface
{
    /**
     * Get robots directives array for product meta tag
     *
     * @param Product $product
     * @return array
     */
    public function getProductRobotsDirectives(Product $product): array;

    /**
     * Get X-Robots-Tag header directives for product
     * Returns directives with optional bot names (e.g., ['googlebot: noindex', 'bingbot: nofollow'])
     *
     * @param Product $product
     * @return array
     */
    public function getProductXRobotsDirectives(Product $product): array;
}
