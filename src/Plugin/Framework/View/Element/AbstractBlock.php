<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreHostAlias\Plugin\Framework\View\Element;

use Infrangible\StoreHostAlias\Model\HostAlias;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\AbstractBlock as MagentoAbstractBlock;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Caches the blocks of each alias separately. Many blocks contain links, but the host name is not part of their cache.
 */
class AbstractBlock
{
    /**
     * @param HostAlias $hostAlias
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(protected HostAlias $hostAlias, protected StoreManagerInterface $storeManager)
    {
    }

    /**
     * Returns the cache key with the alias.
     *
     * @param MagentoAbstractBlock $subject
     * @param string $result
     *
     * @return string
     * @throws NoSuchEntityException
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetCacheKey(MagentoAbstractBlock $subject, string $result): string
    {
        $store = $this->storeManager->getStore();

        $alias = $store instanceof Store ? $this->hostAlias->getAlias($store) : '';

        return $alias === '' ? $result : sprintf('%s_%s', $result, hash('sha256', $alias));
    }
}
