# Grin Address Checker
Check whether a Grin Wallet is Reachable or not.

![](https://raw.githubusercontent.com/davidtavarez/grinaddresschecker/master/screenshot.PNG)


## Wallet check API

`GET /walletcheck/<grin-address>` accepts a Grin wallet address in the path.
It returns HTTP 200 with JSON `{"isWalletValid":true}` for a reachable wallet
and `{"isWalletValid":false}` for an invalid address or an unreachable wallet.
This matches the method, path and response field used by the former EasyGrin
Pool client. Browser clients can call it across origins. Responses are not cached.

The existing form endpoint remains `POST /check/` with a `wallet` field.
