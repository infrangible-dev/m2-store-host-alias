# Infrangible Store Host Alias

Serves a store under further host names. Normally, Magento redirects every other host name to the base URL. With this
module, visitors stay on the host name that they opened, and all links of the page use it as well.

This is useful for example for partner portals, campaign domains, a second domain behind a proxy or a test domain with
the data of the live shop, without a store view of its own.

## How it works

- If the host name of the request is one of the set aliases, it replaces the host name of the base URLs: of links,
  forms, scripts, styles and images.
- Scheme, port and path of the base URLs stay the same.
- Cached parts of the pages are kept separately for each alias.
- Base URLs with another host name, for example of a CDN for images, do not change.
- Only the set host names are used. A request with any other host name is redirected to the base URL as before, so
  nobody can place foreign links in the shop.
- The admin, cron jobs and console commands always use the base URL. Mails that are sent during a request with an alias
  link to the alias.

## Configuration

Stores > Configuration > Infrangible Solutions > Host Aliases, per website or store view: one host name per line,
without `https://` and without port. Without host names, nothing changes.

Also needed:

- The web server or proxy has to forward the host name to Magento, with the website or store view of the alias (the
  variables `MAGE_RUN_CODE` and `MAGE_RUN_TYPE`), if it is not the default one.
- A TLS certificate that contains the alias.
- Stores > Configuration > General > Web > Default Cookie Settings > Cookie Domain has to be empty, otherwise customers
  cannot sign in under the alias. The session and the cart are separate for each host name.

Search engines see the alias as a site of its own with the same content, also the canonical links use the alias. If this
is not wanted, let the web server send the header `X-Robots-Tag: noindex` for the alias.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-store-host-alias
bin/magento module:enable Infrangible_StoreHostAlias
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Store Host Alias is licensed under the MIT License - see the LICENSE file for details.
