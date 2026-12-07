# SMSPool\InformationApi

Look up countries, services, pools, success rates and your balance.

All URIs are relative to https://api.smspool.net, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**countryRetrieveAll()**](InformationApi.md#countryRetrieveAll) | **GET** /country/retrieve_all | Country list |
| [**poolRetrieveAll()**](InformationApi.md#poolRetrieveAll) | **POST** /pool/retrieve_all | Pool list |
| [**poolRetrieveValid()**](InformationApi.md#poolRetrieveValid) | **POST** /pool/retrieve_valid | Suggested Pools |
| [**requestAutoCountry()**](InformationApi.md#requestAutoCountry) | **POST** /request/auto_country | Pick the best country for a service |
| [**requestBalance()**](InformationApi.md#requestBalance) | **POST** /request/balance | Balance |
| [**requestSuccessRate()**](InformationApi.md#requestSuccessRate) | **POST** /request/success_rate | Retrieve country success rates per service |
| [**requestSuggestedCountries()**](InformationApi.md#requestSuggestedCountries) | **POST** /request/suggested_countries | Suggested Countries |
| [**serviceRetrieveAll()**](InformationApi.md#serviceRetrieveAll) | **GET** /service/retrieve_all | Service list |


## `countryRetrieveAll()`

```php
countryRetrieveAll($show_all): mixed
```

Country list

This API endpoint is used to retrieve the full country list for SMSPool requests. It sends an HTTP GET request to the URL `https://api.smspool.net/country/retrieve_all`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$show_all = 'show_all_example'; // string

try {
    $result = $apiInstance->countryRetrieveAll($show_all);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->countryRetrieveAll: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **show_all** | **string**|  | [optional] |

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

## `poolRetrieveAll()`

```php
poolRetrieveAll(): mixed
```

Pool list

This API endpoint is used to retrieve a list of our active pools for SMSPool requests. It sends an HTTP POST request to the URL `https://api.smspool.net/pool/retrieve_all`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);

try {
    $result = $apiInstance->poolRetrieveAll();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->poolRetrieveAll: ', $e->getMessage(), PHP_EOL;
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

## `poolRetrieveValid()`

```php
poolRetrieveValid($service, $country, $web, $include_stock): mixed
```

Suggested Pools

This API endpoint is used to retrieve suggested pools for SMSPool requests. It sends an HTTP POST request to the URL `https://api.smspool.net/pool/retrieve_valid`.  Please use either the service ID, or the service name as service param.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$service = 'service_example'; // string | Service retrieved from ''Service list\\\" endpoint
$country = 'country_example'; // string | Country retrieved from ''Country list\\\" endpoint
$web = 'web_example'; // string | Return array format
$include_stock = 'include_stock_example'; // string

try {
    $result = $apiInstance->poolRetrieveValid($service, $country, $web, $include_stock);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->poolRetrieveValid: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **service** | **string**| Service retrieved from &#39;&#39;Service list\\\&quot; endpoint | |
| **country** | **string**| Country retrieved from &#39;&#39;Country list\\\&quot; endpoint | |
| **web** | **string**| Return array format | [optional] |
| **include_stock** | **string**|  | [optional] |

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestAutoCountry()`

```php
requestAutoCountry($service, $pricing_option): mixed
```

Pick the best country for a service

Returns the country SMSPool would order from for this service when you do not want to choose one (the quick order's \"Pick for me\"). It sends an HTTP POST request to the URL `https://api.smspool.net/request/auto_country`.  Every country with stock is scored on its expected success rate, weighed down when little stock backs it, minus a little per dollar, plus a bonus when it matches the country your request's IP resolves to (a local number verifies more often). The IP country is only used for that comparison; it is neither stored nor returned. Ties go to more stock, then the lower price. With `pricing_option=1` the cheapest country within reach of the best score wins instead.  `success_rate` is that expected rate. Where the service has at least 20 recent orders in the country it is the measured rate and `rate_measured` is true. With fewer, it is an estimate that blends those orders (`rate_orders` of them) with how the country does across all services and how the service does elsewhere, and `rate_measured` is false.  Send `auto_country=1` to `/purchase/sms` to order with the same choice in one call.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$service = 'service_example'; // string | Service name or service ID which can be retrieved at the /service/retrieve_all endpoint
$pricing_option = 56; // int | Set to 1 to prefer the cheapest country among those close to the best score; 0 (default) picks purely on the score.

try {
    $result = $apiInstance->requestAutoCountry($service, $pricing_option);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->requestAutoCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **service** | **string**| Service name or service ID which can be retrieved at the /service/retrieve_all endpoint | |
| **pricing_option** | **int**| Set to 1 to prefer the cheapest country among those close to the best score; 0 (default) picks purely on the score. | [optional] |

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestBalance()`

```php
requestBalance(): mixed
```

Balance

Retrieves your account balance in USD.  ### Request Parameters  Only your API key, sent as a bearer token.  ### Response  A JSON object with a `balance` field: the balance as a string with two decimals, for example `\"5.00\"`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = SMSPool\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->requestBalance();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->requestBalance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestSuccessRate()`

```php
requestSuccessRate($service, $country): mixed
```

Retrieve country success rates per service

This API endpoint is used to retrieve success per country for SMSPool requests. It sends an HTTP POST request to the URL `https://api.smspool.net/request/success_rate`.  Please use either the service ID, or the service name as service param.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$service = 'service_example'; // string | Service name or service ID which can be retrieved at the /service/retrieve_all endpoint
$country = 'country_example'; // string | Country name or country ID which can be retrieved at the /country/retrieve_all endpoint

try {
    $result = $apiInstance->requestSuccessRate($service, $country);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->requestSuccessRate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **service** | **string**| Service name or service ID which can be retrieved at the /service/retrieve_all endpoint | |
| **country** | **string**| Country name or country ID which can be retrieved at the /country/retrieve_all endpoint | [optional] |

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `requestSuggestedCountries()`

```php
requestSuggestedCountries($service): mixed
```

Suggested Countries

This API endpoint is used to retrieve suggested countries for SMS pool requests. It sends an HTTP POST request to the URL `https://api.smspool.net/request/suggested_countries`.  Please use either the service ID, or the service name as service param.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$service = 'service_example'; // string | Service name or service ID which can be retrieved at the /service/retrieve_all endpoint

try {
    $result = $apiInstance->requestSuggestedCountries($service);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->requestSuggestedCountries: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **service** | **string**| Service name or service ID which can be retrieved at the /service/retrieve_all endpoint | |

### Return type

**mixed**

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `serviceRetrieveAll()`

```php
serviceRetrieveAll($country): mixed
```

Service list

This API endpoint is used to retrieve the full service list for SMSPool requests. It sends an HTTP GET request to the URL `https://api.smspool.net/service/retrieve_all`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new SMSPool\Api\InformationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$country = 1; // string

try {
    $result = $apiInstance->serviceRetrieveAll($country);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InformationApi->serviceRetrieveAll: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country** | **string**|  | [optional] |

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
