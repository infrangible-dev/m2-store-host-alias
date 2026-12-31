<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreHostAlias\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\StoreHostAlias\Model\HostAlias;
use Magento\Framework\App\Request\Http;
use Magento\Store\Model\Store;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests replacing the host name of the base URLs.
 */
class HostAliasTest extends TestCase
{
    /**
     * Only the base URLs of the shop are changed, and only for the set aliases.
     *
     * @param string|null $aliases
     * @param string $requestHost
     * @param string $url
     * @param string $expected
     *
     * @dataProvider getUrls
     * @return void
     */
    #[DataProvider('getUrls')]
    public function testReplaceHost(?string $aliases, string $requestHost, string $url, string $expected): void
    {
        $request = $this->createStub(Http::class);
        $request->method('getHttpHost')->willReturn($requestHost);

        $store = $this->createStub(Store::class);
        $store->method('getConfig')->willReturnCallback(
            static fn (string $path): ?string => match ($path) {
                'infrangible_storehostalias/general/hosts' => $aliases,
                'web/unsecure/base_url' => 'http://www.shop.test/',
                'web/secure/base_url' => 'https://www.shop.test/',
                default => null
            }
        );

        $this->assertSame($expected, (new HostAlias($request, new Variables()))->replaceHost($store, $url));
    }

    /**
     * Returns the aliases, the host name of the request, the base URL and the expected URL.
     *
     * @return array<string, array{string|null, string, string, string}>
     */
    public static function getUrls(): array
    {
        $aliases = "Partner.test\r\n2nd.test";
        $url = 'https://www.shop.test/de/';

        return [
            'alias'        => [$aliases, 'partner.test', $url, 'https://partner.test/de/'],
            'digit first'  => [$aliases, '2nd.test', $url, 'https://2nd.test/de/'],
            'port'         => [$aliases, 'partner.test', 'https://www.shop.test:8443/', 'https://partner.test:8443/'],
            'cdn'          => [$aliases, 'partner.test', 'https://cdn.test/media/', 'https://cdn.test/media/'],
            'base url'     => [$aliases, 'www.shop.test', $url, $url],
            'unknown host' => [$aliases, 'evil.test', $url, $url],
            'no aliases'   => [null, 'partner.test', $url, $url]
        ];
    }
}
