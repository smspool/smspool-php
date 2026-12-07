# SMSPool\DepositsApi

Add balance to your account by sending cryptocurrency.

All URIs are relative to https://api.smspool.net, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**requestAddress()**](DepositsApi.md#requestAddress) | **POST** /request/address | Deposit address |
| [**requestPaymentMethods()**](DepositsApi.md#requestPaymentMethods) | **GET** /request/payment_methods | Deposit methods |


## `requestAddress()`

```php
requestAddress($method): mixed
```

Deposit address

Returns your deposit address for a cryptocurrency, and creates it on the first call. What you send to the address is added to your balance once the payment confirms, less the method's fee.  You have one address per method. Later calls return the same address, so you can store it and reuse it for every deposit. An address can be replaced, for example by you on the [deposit page](https://www.smspool.net/balance/deposit); the address it replaced still credits your balance.  Send only the method's coin, on the method's network. Any other coin or network sent to the address is permanently lost.  An extra API key needs Full access for this endpoint. A Read only or Orders key is refused with `API_KEY_SCOPE`.  ### Response  - `success`: `1` when an address is returned. - `address`: the address to send to. - `minimum_deposit`: the smallest deposit in USD; `0` means there is none. A smaller payment is not credited. - `minimum_coin`, `minimum_ticker` and `minimum_label`: on some methods only. The minimum in the coin (`null` while the exchange rate is unknown), the coin's ticker, and the minimum as text. On these methods a smaller payment waits at the payment processor until you send the rest. - `fee_percent` and `fee_fixed`: the fee taken from each deposit, as a percentage of the amount plus a fixed amount in USD. - `fee_label`: the fee as text; empty when there is no fee. - `fee_live`: `true` when `fee_fixed` is an estimate of the network's current cost. The fee is then worked out again when your payment is credited and can be a little higher or lower.  ### When there is no address  These all answer with HTTP 200, so check for `address`:  - A method that is paid through a hosted checkout page has no address. The response has no `success` or `address`; it has a field named `create_..._form` set to `1`, and the fee fields. Deposit with such a method on the website. - `success: 0` with `Invalid payment method`: `method` is not the name of an active deposit method. - `success: 0` with `Failed to generate your address, please try again later!`: the payment processor did not issue an address. Try again later, or use another method.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = SMSPool\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SMSPool\Api\DepositsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$method = 'method_example'; // string | The deposit method: a `name` from `/request/payment_methods`, such as `BTC` or `USDT.TRON`

try {
    $result = $apiInstance->requestAddress($method);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DepositsApi->requestAddress: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **method** | **string**| The deposit method: a &#x60;name&#x60; from &#x60;/request/payment_methods&#x60;, such as &#x60;BTC&#x60; or &#x60;USDT.TRON&#x60; | |

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestPaymentMethods()`

```php
requestPaymentMethods(): mixed
```

Deposit methods

Lists the cryptocurrencies you can deposit with, one entry per coin and network. It needs no API key.  Pass an entry's `name` as `method` to `/request/address` to get your deposit address for it.  ### Response  A JSON array. Each entry has:  - `name`: the method's identifier. A coin that runs on several networks has one entry per network, named `COIN.NETWORK` (`USDT.TRON`). - `display_name`: the name shown on the website. - `category_name`: the group the method is listed under. - `minimum_deposit`: the smallest deposit in USD; `0` means there is none. - `fee_percent` and `fee_fixed`: the fee taken from a deposit, as a percentage of the amount plus a fixed amount in USD.  The other fields are for internal use and can change without notice.  For some methods the minimum and the fixed fee follow the network's current cost. `/request/address` returns the figures that apply at that moment, so use those when they differ from this list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\DepositsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);

try {
    $result = $apiInstance->requestPaymentMethods();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DepositsApi->requestPaymentMethods: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
