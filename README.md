# Grin Address Checker

Check whether a Grin Slatepack address (`grin1…`) can be reached over Tor. The checker calls the wallet's foreign API and reports its current reachability.

[Open Grin Address Checker](https://grincheck.easygrin.org/) · [简体中文](https://grincheck.easygrin.org/?lang=zh)

## Using the checker

1. Paste a Grin wallet address and select **Check if this Wallet is Reachable**.
2. A checkmark means the wallet responded. A cross means the address could not be reached.
3. Select the address field to reuse a recently checked address. The browser cookie keeps up to 10 distinct addresses, most recent first, for 30 days.

The interface supports 19 languages. It uses the browser's `Accept-Language` preference and falls back to English. Add `?lang=en` or `?lang=zh` to override the preference.

## Screenshots

Both screenshots show a successful check on the live site. The wallet address has been redacted.

**English**

![Live English checker with a successful wallet reachability result](docs/check-en.png)

**简体中文**

![线上简体中文检测页面，显示钱包可以连接](docs/check-zh.png)

## Wallet check API

Send a GET request to `https://grincheck.easygrin.org/walletcheck/<grin-address>`.

| HTTP status | JSON | Meaning |
| --- | --- | --- |
| 200 | `{"isWalletValid":true}` | The wallet responded to the reachability probe. |
| 200 | `{"isWalletValid":false}` | The address is invalid or the wallet could not be reached. |

The method, path and response field match the checker previously used by EasyGrin Pool. The endpoint supports cross-origin requests and sends `Cache-Control: no-store`. The web form uses `POST /check/` with a `wallet` form field.

See [the Apache virtual host](deployment/grincheck.conf) for routing. The checker uses PHP with cURL and a Tor SOCKS proxy on `127.0.0.1:9050`.
