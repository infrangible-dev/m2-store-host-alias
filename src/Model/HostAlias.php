<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\StoreHostAlias\Model;

use FeWeDev\Base\Variables;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\RequestInterface;
use Magento\Store\Model\Store;

/**
 * Replaces the host name of the base URLs, if the shop was opened with one of its aliases.
 */
class HostAlias
{
    private const CONFIG_PATH = 'infrangible_storehostalias/general/hosts';

    private const URL_PATTERN = '#^(https?://)([^/:]+)#i';

    /**
     * @param RequestInterface $request
     * @param Variables $variables
     */
    public function __construct(protected RequestInterface $request, protected Variables $variables)
    {
    }

    /**
     * Returns the URL with the alias, or the same URL if there is no alias or the URL has another host name.
     *
     * @param Store $store
     * @param string $url
     *
     * @return string
     */
    public function replaceHost(Store $store, string $url): string
    {
        $alias = $this->getAlias($store);

        if ($alias === '') {
            return $url;
        }

        $host = $this->getHost($url);

        if ($host === '' || ! in_array($host, $this->getBaseHosts($store), true)) {
            return $url;
        }

        return $this->variables->stringValueOrDefault(preg_replace(self::URL_PATTERN, '${1}' . $alias, $url));
    }

    /**
     * Returns the host name of the request if it is an alias of the store, otherwise an empty string.
     *
     * @param Store $store
     *
     * @return string
     */
    public function getAlias(Store $store): string
    {
        $host = $this->getRequestHost();

        return $host !== '' && in_array($host, $this->getAliases($store), true) ? $host : '';
    }

    /**
     * Returns the host name of the request without port.
     *
     * @return string
     */
    private function getRequestHost(): string
    {
        return $this->request instanceof Http ?
            strtolower($this->variables->stringValueOrDefault($this->request->getHttpHost())) : '';
    }

    /**
     * Returns the aliases of a store.
     *
     * @param Store $store
     *
     * @return string[]
     */
    private function getAliases(Store $store): array
    {
        $hosts = preg_split(
            '/[\s,;]+/',
            strtolower($this->variables->stringValueOrDefault($store->getConfig(self::CONFIG_PATH))),
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        return $hosts === false ? [] : $hosts;
    }

    /**
     * Returns the host names of the base URLs of a store.
     *
     * @param Store $store
     *
     * @return string[]
     */
    private function getBaseHosts(Store $store): array
    {
        return array_map(
            fn (string $path): string => $this->getHost(
                $this->variables->stringValueOrDefault($store->getConfig($path))
            ),
            [Store::XML_PATH_UNSECURE_BASE_URL, Store::XML_PATH_SECURE_BASE_URL]
        );
    }

    /**
     * Returns the host name of a URL without port.
     *
     * @param string $url
     *
     * @return string
     */
    private function getHost(string $url): string
    {
        return preg_match(self::URL_PATTERN, $url, $matches) === 1 ? strtolower($matches[ 2 ]) : '';
    }
}
