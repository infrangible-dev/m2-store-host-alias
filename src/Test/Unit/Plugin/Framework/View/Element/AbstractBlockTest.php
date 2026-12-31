<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreHostAlias\Test\Unit\Plugin\Framework\View\Element;

use Infrangible\StoreHostAlias\Model\HostAlias;
use Infrangible\StoreHostAlias\Plugin\Framework\View\Element\AbstractBlock;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\AbstractBlock as MagentoAbstractBlock;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\TestCase;

/**
 * Tests that the blocks of an alias have their own cache.
 */
class AbstractBlockTest extends TestCase
{
    /**
     * The key only changes for an alias, and it contains no characters that a cache refuses.
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function testCacheKey(): void
    {
        $this->assertSame('BLOCK_1', $this->getCacheKey(''));

        $key = $this->getCacheKey('partner.example.com');

        $this->assertMatchesRegularExpression('/^BLOCK_1_[a-z0-9]+$/', $key);
        $this->assertSame($key, $this->getCacheKey('partner.example.com'));
        $this->assertNotSame($key, $this->getCacheKey('other.example.com'));
    }

    /**
     * Returns the cache key of a block.
     *
     * @param string $alias
     *
     * @return string
     * @throws NoSuchEntityException
     */
    private function getCacheKey(string $alias): string
    {
        $hostAlias = $this->createStub(HostAlias::class);
        $hostAlias->method('getAlias')->willReturn($alias);

        $storeManager = $this->createStub(StoreManagerInterface::class);
        $storeManager->method('getStore')->willReturn($this->createStub(Store::class));

        return (new AbstractBlock($hostAlias, $storeManager))->afterGetCacheKey(
            $this->createStub(MagentoAbstractBlock::class),
            'BLOCK_1'
        );
    }
}
