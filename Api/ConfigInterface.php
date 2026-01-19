<?php
/**
 * Copyright (c) 2026. All rights reserved.
 * @author: Volodymyr Hryvinskyi <mailto:volodymyr@hryvinskyi.com>
 */

declare(strict_types=1);

namespace Hryvinskyi\SeoRobotsProductApi\Api;

use Magento\Store\Model\ScopeInterface;

interface ConfigInterface
{
    /**
     * Attribute codes for product robots
     */
    public const PRODUCT_META_TAG_ATTRIBUTE_CODE = 'seo_robots_meta_tag';
    public const PRODUCT_USE_SAME_AS_META_ATTRIBUTE_CODE = 'seo_robots_use_same_as_meta';
    public const PRODUCT_X_ROBOTS_HEADER_ATTRIBUTE_CODE = 'seo_robots_x_header';

    /**
     * Check if product robots functionality is enabled
     *
     * @param mixed $scopeCode
     * @param string $scopeType
     * @return bool
     */
    public function isEnabled($scopeCode = null, string $scopeType = ScopeInterface::SCOPE_STORE): bool;
}
