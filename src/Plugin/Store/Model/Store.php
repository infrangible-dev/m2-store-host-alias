<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreHostAlias\Plugin\Store\Model;

use Infrangible\StoreHostAlias\Model\HostAlias;
use Magento\Store\Model\Store as MagentoStore;

/**
 * Uses the alias of the request in the base URLs. Magento compares them with the request before it redirects.
 */
class Store
{
    /**
     * @param HostAlias $hostAlias
     */
    public function __construct(protected HostAlias $hostAlias)
    {
    }

    /**
     * Returns the base URL with the alias.
     *
     * @param MagentoStore $subject
     * @param string $result
     *
     * @return string
     */
    public function afterGetBaseUrl(MagentoStore $subject, string $result): string
    {
        return $this->hostAlias->replaceHost($subject, $result);
    }
}
