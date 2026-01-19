<?php
/**
 * Copyright (c) 2026. All rights reserved.
 * @author: Volodymyr Hryvinskyi <mailto:volodymyr@hryvinskyi.com>
 */

declare(strict_types=1);

namespace Hryvinskyi\SeoRobotsProductApi\Api;

use Magento\Catalog\Model\Product;

interface GetProductRobotsInterface
{
    /**
     * Get robots meta tag value for a product
     *
     * @param Product $product
     * @return string|null
     */
    public function getMetaRobots(Product $product): ?string;

    /**
     * Get X-Robots-Tag header directives for a product
     *
     * @param Product $product
     * @return array
     */
    public function getXRobotsDirectives(Product $product): array;
}
