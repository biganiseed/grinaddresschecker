# Grin Address Checker

Check whether a Grin Slatepack address (`grin1…`) can be reached over Tor. The checker calls the wallet's foreign API and reports its current reachability.

[Open Grin Address Checker](https://grincheck.easygrin.org/)

## Using the checker

1. Paste a Grin wallet address and select **Check if this Wallet is Reachable**.
2. A checkmark means the wallet responded. A cross means the address could not be reached.
3. Select the address field to reuse a recently checked address. The browser cookie keeps up to 10 distinct addresses, most recent first, for 30 days.

## Multilingual support

The checker is available in **19 languages**. It follows the browser's language preferences and falls back to English when no supported language matches. Use the `lang` query parameter to choose a language explicitly, for example `?lang=fr` or `?lang=ja`.

## Screenshot

This screenshot shows a successful check on the live site. The wallet address has been redacted.

![Live checker with a successful wallet reachability result](docs/check-en.png)

## Wallet check API

Send a GET request to `https://grincheck.easygrin.org/walletcheck/<grin-address>`.

| HTTP status | JSON | Meaning |
| --- | --- | --- |
| 200 | `{"isWalletValid":true}` | The wallet responded to the reachability probe. |
| 200 | `{"isWalletValid":false}` | The address is invalid or the wallet could not be reached. |

The method, path and response field match the checker previously used by EasyGrin Pool. The endpoint supports cross-origin requests and sends `Cache-Control: no-store`. The web form uses `POST /check/` with a `wallet` form field.

See [the Apache virtual host](deployment/grincheck.conf) for routing. The checker uses PHP with cURL and a Tor SOCKS proxy on `127.0.0.1:9050`.
