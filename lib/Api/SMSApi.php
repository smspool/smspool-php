<?php
/**
 * SMSApi
 * PHP version 8.1
 *
 * @category Class
 * @package  SMSPool
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * SMSPool API
 *
 * Every endpoint accepts its parameters as form fields (POST) or query parameters (GET). A JSON object body (`Content-Type: application/json`) works too: its top-level fields are read as parameters; a parameter that is also in the query string or form body wins.  Authenticate with your API key from https://www.smspool.net/my/settings as a bearer token: `Authorization: Bearer <key>`. A `key` field in a POST body works too. Keep the key out of the URL: a URL is saved in browser history and can be recorded by proxies and logs on the way to us.  Use of the API is subject to the [Terms of Service](https://www.smspool.net/tos#api). Article 11 covers API use: sanctions and geographic restrictions, what you must require of your own users if you resell the service, and the safekeeping of keys.  ## Errors  An error answers with `success: 0`, a human-readable `message` and, where the API can name the cause, a machine-readable `type`. Check `type`, not the text of `message`. Parameter and key errors also carry `errors`, one entry per problem (`message`, `param`, `type`); the top-level `message` and `type` repeat the API key's entry when there is one, otherwise the first.  | `type` | HTTP | Meaning | | --- | --- | --- | | `MISSING_PARAMETER` | 400 | A required parameter was not sent | | `INVALID_PARAMETER` | varies | A parameter has a value the endpoint cannot use | | `INVALID_POOL` | 400 | `/purchase/sms`: the `pool` name does not exist | | `INVALID_KEY` | 401 / 403 | The API key is malformed (401) or unknown or revoked (403) | | `API_KEY_SCOPE` | 403 | The API key is not allowed to call this endpoint, or not from this IP address | | `RATE_LIMITED` | 429 | Too many requests; wait for the `Retry-After` header's seconds | | `IDEMPOTENCY_IN_PROGRESS` | 409 | The first request with this `Idempotency-Key` has not finished |  Endpoints add their own types (for example `OUT_OF_STOCK`). Older errors may have no `type`.  ## Idempotent purchases  `/purchase/sms`, `/purchase/rental`, `/esim/purchase` and `/voucher/generate` accept an optional `Idempotency-Key` header (or an `idempotency_key` parameter): 1 to 128 printable ASCII characters that you choose, unique per purchase, for example a UUID. If a request times out, send it again with the same key:  - the first request runs normally; - a repeat within 24 hours answers with the first request's status and body and the header `Idempotent-Replay: true`, and buys nothing; - a repeat while the first is still running answers `409` with `type: IDEMPOTENCY_IN_PROGRESS`; retry shortly.  A request that bought nothing (`success: 0`) does not use up its key, so it can be retried with the same one. A key belongs to your account and the endpoint. Requests without a key behave as they always have.  ## MCP server for AI assistants  `https://api.smspool.net/mcp` is a [Model Context Protocol](https://modelcontextprotocol.io) server: connect an AI assistant or agent to it (Claude, Cursor, VS Code and other MCP clients) and it can look up services and prices, order numbers, read the SMS codes and manage rentals for you.  Add it as a remote server (transport: Streamable HTTP) and send your API key as the header `Authorization: Bearer <key>`. In Claude Code, for example:  ``` claude mcp add --transport http smspool https://api.smspool.net/mcp --header \"Authorization: Bearer <key>\" ```  Or in a client that reads a JSON configuration:  ```json {\"mcpServers\": {\"smspool\": {\"type\": \"http\", \"url\": \"https://api.smspool.net/mcp\", \"headers\": {\"Authorization\": \"Bearer <key>\"}}}} ```  Give the assistant its own key rather than your main one: create one under [API keys](https://www.smspool.net/my/api_key) with the scope **Orders** (it can buy, cancel and refund) or **Read only** (it can look but not spend), and revoke it there when you are done. Without a key the catalog and price tools still work.  | Tools | What they do | Key | | --- | --- | --- | | `list_countries`, `search_services`, `list_pools`, `get_price`, `suggest_countries`, `check_stock`, `list_rentals`, `get_rental_pricing` | Catalog, prices and stock | none | | `get_balance`, `list_active_orders`, `get_order_history`, `check_order`, `list_my_rentals`, `get_rental_status`, `get_rental_messages` | Your balance, orders, SMS codes and rentals | Read only | | `order_sms`, `cancel_order`, `resend_sms`, `order_rental`, `extend_rental`, `refund_rental` | Buy, cancel and refund; these spend or return balance | Orders |  Each tool runs the API endpoint of the same purpose, so prices, rate limits, key scopes and IP allowlists are the same as for the API itself. The tools that change something are marked as such, so a client can ask you before it runs them. Deposits, account settings and API keys cannot be reached through the MCP server.  ## Webhooks  Instead of polling `/sms/check`, set a webhook URL under Settings → Developer and receive each SMS as a signed JSON `POST`. The events are listed under Webhooks below; setup, retries and signature checks are described in [How to set up webhooks](https://www.smspool.net/article/how-to-setup-webhooks-for-smspool-ec19b80ade92).  ## Health check  `GET /up` needs no key and answers `200 {\"status\":\"ok\",...}` or `503 {\"status\":\"degraded\",...}`.
 *
 * The version of the OpenAPI document: 1.0
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.25.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace SMSPool\Api;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\MultipartStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use SMSPool\ApiException;
use SMSPool\Configuration;
use SMSPool\FormDataProcessor;
use SMSPool\HeaderSelector;
use SMSPool\ObjectSerializer;

/**
 * SMSApi Class Doc Comment
 *
 * @category Class
 * @package  SMSPool
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class SMSApi
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * @var Configuration
     */
    protected $config;

    /**
     * @var HeaderSelector
     */
    protected $headerSelector;

    /**
     * @var int Host index
     */
    protected $hostIndex;

    /** @var string[] $contentTypes **/
    public const contentTypes = [
        'purchaseSms' => [
            'application/x-www-form-urlencoded',
        ],
        'requestActive' => [
            'application/json',
        ],
        'requestArchive' => [
            'application/json',
        ],
        'requestAreacodes' => [
            'application/x-www-form-urlencoded',
        ],
        'requestHistory' => [
            'application/x-www-form-urlencoded',
        ],
        'requestHistorySearch' => [
            'application/x-www-form-urlencoded',
        ],
        'smsActivate' => [
            'application/x-www-form-urlencoded',
        ],
        'smsAllStock' => [
            'application/x-www-form-urlencoded',
        ],
        'smsArchive' => [
            'application/x-www-form-urlencoded',
        ],
        'smsCancel' => [
            'application/x-www-form-urlencoded',
        ],
        'smsCancelAll' => [
            'application/json',
        ],
        'smsCheck' => [
            'application/x-www-form-urlencoded',
        ],
        'smsCheckResend' => [
            'application/x-www-form-urlencoded',
        ],
        'smsClearCache' => [
            'application/json',
        ],
        'smsMissed' => [
            'application/x-www-form-urlencoded',
        ],
        'smsReactivate' => [
            'application/x-www-form-urlencoded',
        ],
        'smsResend' => [
            'application/x-www-form-urlencoded',
        ],
        'smsStock' => [
            'application/x-www-form-urlencoded',
        ],
        'smsUnarchive' => [
            'application/x-www-form-urlencoded',
        ],
    ];

    /**
     * @param ClientInterface $client
     * @param Configuration   $config
     * @param HeaderSelector  $selector
     * @param int             $hostIndex (Optional) host index to select the list of hosts if defined in the OpenAPI spec
     */
    public function __construct(
        ?ClientInterface $client = null,
        ?Configuration $config = null,
        ?HeaderSelector $selector = null,
        int $hostIndex = 0
    ) {
        $this->client = $client ?: new Client();
        $this->config = $config ?: Configuration::getDefaultConfiguration();
        $this->headerSelector = $selector ?: new HeaderSelector();
        $this->hostIndex = $hostIndex;
    }

    /**
     * Set the host index
     *
     * @param int $hostIndex Host index (required)
     */
    public function setHostIndex($hostIndex): void
    {
        $this->hostIndex = $hostIndex;
    }

    /**
     * Get the host index
     *
     * @return int Host index
     */
    public function getHostIndex()
    {
        return $this->hostIndex;
    }

    /**
     * @return Configuration
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Operation purchaseSms
     *
     * Order SMS
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string|null $idempotency_key idempotency_key (optional)
     * @param  string|null $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (optional)
     * @param  string|null $pool The pool ID or name retrieved from the &#x60;Pool List&#x60; endpoint (optional). An unknown name answers 400 &#x60;INVALID_POOL&#x60;. (optional)
     * @param  float|null $max_price The max price you are willing to pay per number (optional)
     * @param  int|null $pricing_option Set to 0 if you&#39;d like the cheapest numbers, set to 1 for highest success rate (optional)
     * @param  int|null $quantity Quantity of numbers ordered, 1 to 20. Must be a whole number. (optional)
     * @param  string|null $areacode Areacodes you would like to include or exclude in JSON format (optional)
     * @param  int|null $exclude Set exclude to 1 if you would like to exclude all listed area codes. (optional)
     * @param  int|null $create_token Optional param; set to 1 if you&#39;d like to create a token link that anyone can access. (optional)
     * @param  string|null $activation_type Options: SMS, VOICE, FLASH. SMS will receive regular SMS, VOICE will receive phone calls that mentions the SMS and FLASH is for FLASH calls for verification. (optional)
     * @param  int|null $carrier Options: 1 or 2. Pick a carrier (only works for pool Foxtrot US) (optional)
     * @param  int|null $phonenumber In case you want to select a specific phone number to order. Digits with the country code; a leading +, spaces and dashes are ignored. (optional)
     * @param  int|null $auto_country Set to 1 to let SMSPool pick the country: every country with stock is scored on its expected success rate (estimated from the country&#39;s record across all services when the service has few orders there; weighed down when little stock backs it, minus a little per dollar) with a bonus for a local number, the country your request&#39;s IP resolves to; with pricing_option&#x3D;1 the cheapest country close to the best score wins. Ignored when country is sent. The response then carries auto_country with the chosen country and the reason. (optional)
     * @param  string|null $response Set to &#x60;v2&#x60; for one response shape whatever the quantity: &#x60;{success, orders, failed, message}&#x60;. Leave out for the legacy shapes. (optional)
     * @param  int|null $software software (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['purchaseSms'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed|mixed|mixed
     */
    public function purchaseSms($service, $idempotency_key = null, $country = null, $pool = null, $max_price = null, $pricing_option = null, $quantity = null, $areacode = null, $exclude = null, $create_token = null, $activation_type = null, $carrier = null, $phonenumber = null, $auto_country = null, $response = null, $software = null, string $contentType = self::contentTypes['purchaseSms'][0])
    {
        list($response) = $this->purchaseSmsWithHttpInfo($service, $idempotency_key, $country, $pool, $max_price, $pricing_option, $quantity, $areacode, $exclude, $create_token, $activation_type, $carrier, $phonenumber, $auto_country, $response, $software, $contentType);
        return $response;
    }

    /**
     * Operation purchaseSmsWithHttpInfo
     *
     * Order SMS
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string|null $idempotency_key (optional)
     * @param  string|null $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (optional)
     * @param  string|null $pool The pool ID or name retrieved from the &#x60;Pool List&#x60; endpoint (optional). An unknown name answers 400 &#x60;INVALID_POOL&#x60;. (optional)
     * @param  float|null $max_price The max price you are willing to pay per number (optional)
     * @param  int|null $pricing_option Set to 0 if you&#39;d like the cheapest numbers, set to 1 for highest success rate (optional)
     * @param  int|null $quantity Quantity of numbers ordered, 1 to 20. Must be a whole number. (optional)
     * @param  string|null $areacode Areacodes you would like to include or exclude in JSON format (optional)
     * @param  int|null $exclude Set exclude to 1 if you would like to exclude all listed area codes. (optional)
     * @param  int|null $create_token Optional param; set to 1 if you&#39;d like to create a token link that anyone can access. (optional)
     * @param  string|null $activation_type Options: SMS, VOICE, FLASH. SMS will receive regular SMS, VOICE will receive phone calls that mentions the SMS and FLASH is for FLASH calls for verification. (optional)
     * @param  int|null $carrier Options: 1 or 2. Pick a carrier (only works for pool Foxtrot US) (optional)
     * @param  int|null $phonenumber In case you want to select a specific phone number to order. Digits with the country code; a leading +, spaces and dashes are ignored. (optional)
     * @param  int|null $auto_country Set to 1 to let SMSPool pick the country: every country with stock is scored on its expected success rate (estimated from the country&#39;s record across all services when the service has few orders there; weighed down when little stock backs it, minus a little per dollar) with a bonus for a local number, the country your request&#39;s IP resolves to; with pricing_option&#x3D;1 the cheapest country close to the best score wins. Ignored when country is sent. The response then carries auto_country with the chosen country and the reason. (optional)
     * @param  string|null $response Set to &#x60;v2&#x60; for one response shape whatever the quantity: &#x60;{success, orders, failed, message}&#x60;. Leave out for the legacy shapes. (optional)
     * @param  int|null $software (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['purchaseSms'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function purchaseSmsWithHttpInfo($service, $idempotency_key = null, $country = null, $pool = null, $max_price = null, $pricing_option = null, $quantity = null, $areacode = null, $exclude = null, $create_token = null, $activation_type = null, $carrier = null, $phonenumber = null, $auto_country = null, $response = null, $software = null, string $contentType = self::contentTypes['purchaseSms'][0])
    {
        $request = $this->purchaseSmsRequest($service, $idempotency_key, $country, $pool, $max_price, $pricing_option, $quantity, $areacode, $exclude, $create_token, $activation_type, $carrier, $phonenumber, $auto_country, $response, $software, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation purchaseSmsAsync
     *
     * Order SMS
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string|null $idempotency_key (optional)
     * @param  string|null $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (optional)
     * @param  string|null $pool The pool ID or name retrieved from the &#x60;Pool List&#x60; endpoint (optional). An unknown name answers 400 &#x60;INVALID_POOL&#x60;. (optional)
     * @param  float|null $max_price The max price you are willing to pay per number (optional)
     * @param  int|null $pricing_option Set to 0 if you&#39;d like the cheapest numbers, set to 1 for highest success rate (optional)
     * @param  int|null $quantity Quantity of numbers ordered, 1 to 20. Must be a whole number. (optional)
     * @param  string|null $areacode Areacodes you would like to include or exclude in JSON format (optional)
     * @param  int|null $exclude Set exclude to 1 if you would like to exclude all listed area codes. (optional)
     * @param  int|null $create_token Optional param; set to 1 if you&#39;d like to create a token link that anyone can access. (optional)
     * @param  string|null $activation_type Options: SMS, VOICE, FLASH. SMS will receive regular SMS, VOICE will receive phone calls that mentions the SMS and FLASH is for FLASH calls for verification. (optional)
     * @param  int|null $carrier Options: 1 or 2. Pick a carrier (only works for pool Foxtrot US) (optional)
     * @param  int|null $phonenumber In case you want to select a specific phone number to order. Digits with the country code; a leading +, spaces and dashes are ignored. (optional)
     * @param  int|null $auto_country Set to 1 to let SMSPool pick the country: every country with stock is scored on its expected success rate (estimated from the country&#39;s record across all services when the service has few orders there; weighed down when little stock backs it, minus a little per dollar) with a bonus for a local number, the country your request&#39;s IP resolves to; with pricing_option&#x3D;1 the cheapest country close to the best score wins. Ignored when country is sent. The response then carries auto_country with the chosen country and the reason. (optional)
     * @param  string|null $response Set to &#x60;v2&#x60; for one response shape whatever the quantity: &#x60;{success, orders, failed, message}&#x60;. Leave out for the legacy shapes. (optional)
     * @param  int|null $software (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['purchaseSms'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function purchaseSmsAsync($service, $idempotency_key = null, $country = null, $pool = null, $max_price = null, $pricing_option = null, $quantity = null, $areacode = null, $exclude = null, $create_token = null, $activation_type = null, $carrier = null, $phonenumber = null, $auto_country = null, $response = null, $software = null, string $contentType = self::contentTypes['purchaseSms'][0])
    {
        return $this->purchaseSmsAsyncWithHttpInfo($service, $idempotency_key, $country, $pool, $max_price, $pricing_option, $quantity, $areacode, $exclude, $create_token, $activation_type, $carrier, $phonenumber, $auto_country, $response, $software, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation purchaseSmsAsyncWithHttpInfo
     *
     * Order SMS
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string|null $idempotency_key (optional)
     * @param  string|null $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (optional)
     * @param  string|null $pool The pool ID or name retrieved from the &#x60;Pool List&#x60; endpoint (optional). An unknown name answers 400 &#x60;INVALID_POOL&#x60;. (optional)
     * @param  float|null $max_price The max price you are willing to pay per number (optional)
     * @param  int|null $pricing_option Set to 0 if you&#39;d like the cheapest numbers, set to 1 for highest success rate (optional)
     * @param  int|null $quantity Quantity of numbers ordered, 1 to 20. Must be a whole number. (optional)
     * @param  string|null $areacode Areacodes you would like to include or exclude in JSON format (optional)
     * @param  int|null $exclude Set exclude to 1 if you would like to exclude all listed area codes. (optional)
     * @param  int|null $create_token Optional param; set to 1 if you&#39;d like to create a token link that anyone can access. (optional)
     * @param  string|null $activation_type Options: SMS, VOICE, FLASH. SMS will receive regular SMS, VOICE will receive phone calls that mentions the SMS and FLASH is for FLASH calls for verification. (optional)
     * @param  int|null $carrier Options: 1 or 2. Pick a carrier (only works for pool Foxtrot US) (optional)
     * @param  int|null $phonenumber In case you want to select a specific phone number to order. Digits with the country code; a leading +, spaces and dashes are ignored. (optional)
     * @param  int|null $auto_country Set to 1 to let SMSPool pick the country: every country with stock is scored on its expected success rate (estimated from the country&#39;s record across all services when the service has few orders there; weighed down when little stock backs it, minus a little per dollar) with a bonus for a local number, the country your request&#39;s IP resolves to; with pricing_option&#x3D;1 the cheapest country close to the best score wins. Ignored when country is sent. The response then carries auto_country with the chosen country and the reason. (optional)
     * @param  string|null $response Set to &#x60;v2&#x60; for one response shape whatever the quantity: &#x60;{success, orders, failed, message}&#x60;. Leave out for the legacy shapes. (optional)
     * @param  int|null $software (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['purchaseSms'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function purchaseSmsAsyncWithHttpInfo($service, $idempotency_key = null, $country = null, $pool = null, $max_price = null, $pricing_option = null, $quantity = null, $areacode = null, $exclude = null, $create_token = null, $activation_type = null, $carrier = null, $phonenumber = null, $auto_country = null, $response = null, $software = null, string $contentType = self::contentTypes['purchaseSms'][0])
    {
        $returnType = 'mixed';
        $request = $this->purchaseSmsRequest($service, $idempotency_key, $country, $pool, $max_price, $pricing_option, $quantity, $areacode, $exclude, $create_token, $activation_type, $carrier, $phonenumber, $auto_country, $response, $software, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'purchaseSms'
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string|null $idempotency_key (optional)
     * @param  string|null $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (optional)
     * @param  string|null $pool The pool ID or name retrieved from the &#x60;Pool List&#x60; endpoint (optional). An unknown name answers 400 &#x60;INVALID_POOL&#x60;. (optional)
     * @param  float|null $max_price The max price you are willing to pay per number (optional)
     * @param  int|null $pricing_option Set to 0 if you&#39;d like the cheapest numbers, set to 1 for highest success rate (optional)
     * @param  int|null $quantity Quantity of numbers ordered, 1 to 20. Must be a whole number. (optional)
     * @param  string|null $areacode Areacodes you would like to include or exclude in JSON format (optional)
     * @param  int|null $exclude Set exclude to 1 if you would like to exclude all listed area codes. (optional)
     * @param  int|null $create_token Optional param; set to 1 if you&#39;d like to create a token link that anyone can access. (optional)
     * @param  string|null $activation_type Options: SMS, VOICE, FLASH. SMS will receive regular SMS, VOICE will receive phone calls that mentions the SMS and FLASH is for FLASH calls for verification. (optional)
     * @param  int|null $carrier Options: 1 or 2. Pick a carrier (only works for pool Foxtrot US) (optional)
     * @param  int|null $phonenumber In case you want to select a specific phone number to order. Digits with the country code; a leading +, spaces and dashes are ignored. (optional)
     * @param  int|null $auto_country Set to 1 to let SMSPool pick the country: every country with stock is scored on its expected success rate (estimated from the country&#39;s record across all services when the service has few orders there; weighed down when little stock backs it, minus a little per dollar) with a bonus for a local number, the country your request&#39;s IP resolves to; with pricing_option&#x3D;1 the cheapest country close to the best score wins. Ignored when country is sent. The response then carries auto_country with the chosen country and the reason. (optional)
     * @param  string|null $response Set to &#x60;v2&#x60; for one response shape whatever the quantity: &#x60;{success, orders, failed, message}&#x60;. Leave out for the legacy shapes. (optional)
     * @param  int|null $software (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['purchaseSms'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function purchaseSmsRequest($service, $idempotency_key = null, $country = null, $pool = null, $max_price = null, $pricing_option = null, $quantity = null, $areacode = null, $exclude = null, $create_token = null, $activation_type = null, $carrier = null, $phonenumber = null, $auto_country = null, $response = null, $software = null, string $contentType = self::contentTypes['purchaseSms'][0])
    {

        // verify the required parameter 'service' is set
        if ($service === null || (is_array($service) && count($service) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $service when calling purchaseSms'
            );
        }

















        $resourcePath = '/purchase/sms';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;


        // header params
        if ($idempotency_key !== null) {
            $headerParams['Idempotency-Key'] = ObjectSerializer::toHeaderValue($idempotency_key);
        }


        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'country' => $country,
            'service' => $service,
            'pool' => $pool,
            'max_price' => $max_price,
            'pricing_option' => $pricing_option,
            'quantity' => $quantity,
            'areacode' => $areacode,
            'exclude' => $exclude,
            'create_token' => $create_token,
            'activation_type' => $activation_type,
            'carrier' => $carrier,
            'phonenumber' => $phonenumber,
            'auto_country' => $auto_country,
            'response' => $response,
            'software' => $software,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation requestActive
     *
     * Active orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestActive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function requestActive(string $contentType = self::contentTypes['requestActive'][0])
    {
        list($response) = $this->requestActiveWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation requestActiveWithHttpInfo
     *
     * Active orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestActive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function requestActiveWithHttpInfo(string $contentType = self::contentTypes['requestActive'][0])
    {
        $request = $this->requestActiveRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation requestActiveAsync
     *
     * Active orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestActive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestActiveAsync(string $contentType = self::contentTypes['requestActive'][0])
    {
        return $this->requestActiveAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation requestActiveAsyncWithHttpInfo
     *
     * Active orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestActive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestActiveAsyncWithHttpInfo(string $contentType = self::contentTypes['requestActive'][0])
    {
        $returnType = 'mixed';
        $request = $this->requestActiveRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'requestActive'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestActive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function requestActiveRequest(string $contentType = self::contentTypes['requestActive'][0])
    {


        $resourcePath = '/request/active';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation requestArchive
     *
     * Archive all orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestArchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function requestArchive(string $contentType = self::contentTypes['requestArchive'][0])
    {
        list($response) = $this->requestArchiveWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation requestArchiveWithHttpInfo
     *
     * Archive all orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestArchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function requestArchiveWithHttpInfo(string $contentType = self::contentTypes['requestArchive'][0])
    {
        $request = $this->requestArchiveRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation requestArchiveAsync
     *
     * Archive all orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestArchiveAsync(string $contentType = self::contentTypes['requestArchive'][0])
    {
        return $this->requestArchiveAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation requestArchiveAsyncWithHttpInfo
     *
     * Archive all orders
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestArchiveAsyncWithHttpInfo(string $contentType = self::contentTypes['requestArchive'][0])
    {
        $returnType = 'mixed';
        $request = $this->requestArchiveRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'requestArchive'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function requestArchiveRequest(string $contentType = self::contentTypes['requestArchive'][0])
    {


        $resourcePath = '/request/archive';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation requestAreacodes
     *
     * Request available areacodes
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (required)
     * @param  string $pool The pool or number retrieved from the &#x60;Pool List&#x60; endpoint (optional) (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestAreacodes'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function requestAreacodes($service, $country, $pool, string $contentType = self::contentTypes['requestAreacodes'][0])
    {
        list($response) = $this->requestAreacodesWithHttpInfo($service, $country, $pool, $contentType);
        return $response;
    }

    /**
     * Operation requestAreacodesWithHttpInfo
     *
     * Request available areacodes
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (required)
     * @param  string $pool The pool or number retrieved from the &#x60;Pool List&#x60; endpoint (optional) (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestAreacodes'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function requestAreacodesWithHttpInfo($service, $country, $pool, string $contentType = self::contentTypes['requestAreacodes'][0])
    {
        $request = $this->requestAreacodesRequest($service, $country, $pool, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation requestAreacodesAsync
     *
     * Request available areacodes
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (required)
     * @param  string $pool The pool or number retrieved from the &#x60;Pool List&#x60; endpoint (optional) (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestAreacodes'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestAreacodesAsync($service, $country, $pool, string $contentType = self::contentTypes['requestAreacodes'][0])
    {
        return $this->requestAreacodesAsyncWithHttpInfo($service, $country, $pool, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation requestAreacodesAsyncWithHttpInfo
     *
     * Request available areacodes
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (required)
     * @param  string $pool The pool or number retrieved from the &#x60;Pool List&#x60; endpoint (optional) (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestAreacodes'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestAreacodesAsyncWithHttpInfo($service, $country, $pool, string $contentType = self::contentTypes['requestAreacodes'][0])
    {
        $returnType = 'mixed';
        $request = $this->requestAreacodesRequest($service, $country, $pool, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'requestAreacodes'
     *
     * @param  string $service The service or number retrieved from the &#x60;Service List&#x60; endpoint (required)
     * @param  string $country The country in ISO format or number retrieved from the &#x60;Country List&#x60; endpoint (required)
     * @param  string $pool The pool or number retrieved from the &#x60;Pool List&#x60; endpoint (optional) (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestAreacodes'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function requestAreacodesRequest($service, $country, $pool, string $contentType = self::contentTypes['requestAreacodes'][0])
    {

        // verify the required parameter 'service' is set
        if ($service === null || (is_array($service) && count($service) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $service when calling requestAreacodes'
            );
        }

        // verify the required parameter 'country' is set
        if ($country === null || (is_array($country) && count($country) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $country when calling requestAreacodes'
            );
        }

        // verify the required parameter 'pool' is set
        if ($pool === null || (is_array($pool) && count($pool) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $pool when calling requestAreacodes'
            );
        }


        $resourcePath = '/request/areacodes';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'service' => $service,
            'country' => $country,
            'pool' => $pool,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation requestHistory
     *
     * Order History
     *
     * @param  int|null $start Which row you&#39;d like to start from (optional)
     * @param  int|null $length Max length of all rows (optional)
     * @param  string|null $search Search query for phone number, order_code, service or country (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistory'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function requestHistory($start = null, $length = null, $search = null, string $contentType = self::contentTypes['requestHistory'][0])
    {
        list($response) = $this->requestHistoryWithHttpInfo($start, $length, $search, $contentType);
        return $response;
    }

    /**
     * Operation requestHistoryWithHttpInfo
     *
     * Order History
     *
     * @param  int|null $start Which row you&#39;d like to start from (optional)
     * @param  int|null $length Max length of all rows (optional)
     * @param  string|null $search Search query for phone number, order_code, service or country (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistory'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function requestHistoryWithHttpInfo($start = null, $length = null, $search = null, string $contentType = self::contentTypes['requestHistory'][0])
    {
        $request = $this->requestHistoryRequest($start, $length, $search, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation requestHistoryAsync
     *
     * Order History
     *
     * @param  int|null $start Which row you&#39;d like to start from (optional)
     * @param  int|null $length Max length of all rows (optional)
     * @param  string|null $search Search query for phone number, order_code, service or country (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestHistoryAsync($start = null, $length = null, $search = null, string $contentType = self::contentTypes['requestHistory'][0])
    {
        return $this->requestHistoryAsyncWithHttpInfo($start, $length, $search, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation requestHistoryAsyncWithHttpInfo
     *
     * Order History
     *
     * @param  int|null $start Which row you&#39;d like to start from (optional)
     * @param  int|null $length Max length of all rows (optional)
     * @param  string|null $search Search query for phone number, order_code, service or country (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestHistoryAsyncWithHttpInfo($start = null, $length = null, $search = null, string $contentType = self::contentTypes['requestHistory'][0])
    {
        $returnType = 'mixed';
        $request = $this->requestHistoryRequest($start, $length, $search, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'requestHistory'
     *
     * @param  int|null $start Which row you&#39;d like to start from (optional)
     * @param  int|null $length Max length of all rows (optional)
     * @param  string|null $search Search query for phone number, order_code, service or country (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistory'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function requestHistoryRequest($start = null, $length = null, $search = null, string $contentType = self::contentTypes['requestHistory'][0])
    {





        $resourcePath = '/request/history';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'start' => $start,
            'length' => $length,
            'search' => $search,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation requestHistorySearch
     *
     * Search order history
     *
     * @param  string $search The search term, as typed into the order history&#39;s search box. At most 32 characters. (required)
     * @param  string|null $cursor &#x60;next&#x60; from the previous call. Leave out for the first call. (optional)
     * @param  int|null $limit Matches per call, 1 to 500 (default 100). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistorySearch'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed
     */
    public function requestHistorySearch($search, $cursor = null, $limit = null, string $contentType = self::contentTypes['requestHistorySearch'][0])
    {
        list($response) = $this->requestHistorySearchWithHttpInfo($search, $cursor, $limit, $contentType);
        return $response;
    }

    /**
     * Operation requestHistorySearchWithHttpInfo
     *
     * Search order history
     *
     * @param  string $search The search term, as typed into the order history&#39;s search box. At most 32 characters. (required)
     * @param  string|null $cursor &#x60;next&#x60; from the previous call. Leave out for the first call. (optional)
     * @param  int|null $limit Matches per call, 1 to 500 (default 100). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistorySearch'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function requestHistorySearchWithHttpInfo($search, $cursor = null, $limit = null, string $contentType = self::contentTypes['requestHistorySearch'][0])
    {
        $request = $this->requestHistorySearchRequest($search, $cursor, $limit, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation requestHistorySearchAsync
     *
     * Search order history
     *
     * @param  string $search The search term, as typed into the order history&#39;s search box. At most 32 characters. (required)
     * @param  string|null $cursor &#x60;next&#x60; from the previous call. Leave out for the first call. (optional)
     * @param  int|null $limit Matches per call, 1 to 500 (default 100). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistorySearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestHistorySearchAsync($search, $cursor = null, $limit = null, string $contentType = self::contentTypes['requestHistorySearch'][0])
    {
        return $this->requestHistorySearchAsyncWithHttpInfo($search, $cursor, $limit, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation requestHistorySearchAsyncWithHttpInfo
     *
     * Search order history
     *
     * @param  string $search The search term, as typed into the order history&#39;s search box. At most 32 characters. (required)
     * @param  string|null $cursor &#x60;next&#x60; from the previous call. Leave out for the first call. (optional)
     * @param  int|null $limit Matches per call, 1 to 500 (default 100). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistorySearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function requestHistorySearchAsyncWithHttpInfo($search, $cursor = null, $limit = null, string $contentType = self::contentTypes['requestHistorySearch'][0])
    {
        $returnType = 'mixed';
        $request = $this->requestHistorySearchRequest($search, $cursor, $limit, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'requestHistorySearch'
     *
     * @param  string $search The search term, as typed into the order history&#39;s search box. At most 32 characters. (required)
     * @param  string|null $cursor &#x60;next&#x60; from the previous call. Leave out for the first call. (optional)
     * @param  int|null $limit Matches per call, 1 to 500 (default 100). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['requestHistorySearch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function requestHistorySearchRequest($search, $cursor = null, $limit = null, string $contentType = self::contentTypes['requestHistorySearch'][0])
    {

        // verify the required parameter 'search' is set
        if ($search === null || (is_array($search) && count($search) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $search when calling requestHistorySearch'
            );
        }




        $resourcePath = '/request/history_search';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'search' => $search,
            'cursor' => $cursor,
            'limit' => $limit,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsActivate
     *
     * Activate SMS
     *
     * @param  string $orderid orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsActivate'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed|mixed
     */
    public function smsActivate($orderid, string $contentType = self::contentTypes['smsActivate'][0])
    {
        list($response) = $this->smsActivateWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsActivateWithHttpInfo
     *
     * Activate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsActivate'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsActivateWithHttpInfo($orderid, string $contentType = self::contentTypes['smsActivate'][0])
    {
        $request = $this->smsActivateRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsActivateAsync
     *
     * Activate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsActivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsActivateAsync($orderid, string $contentType = self::contentTypes['smsActivate'][0])
    {
        return $this->smsActivateAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsActivateAsyncWithHttpInfo
     *
     * Activate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsActivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsActivateAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsActivate'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsActivateRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsActivate'
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsActivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsActivateRequest($orderid, string $contentType = self::contentTypes['smsActivate'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsActivate'
            );
        }


        $resourcePath = '/sms/activate';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsAllStock
     *
     * One-time stock for all services
     *
     * @param  string|null $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsAllStock'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed
     */
    public function smsAllStock($country = null, $service = null, $pool = null, string $contentType = self::contentTypes['smsAllStock'][0])
    {
        list($response) = $this->smsAllStockWithHttpInfo($country, $service, $pool, $contentType);
        return $response;
    }

    /**
     * Operation smsAllStockWithHttpInfo
     *
     * One-time stock for all services
     *
     * @param  string|null $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsAllStock'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsAllStockWithHttpInfo($country = null, $service = null, $pool = null, string $contentType = self::contentTypes['smsAllStock'][0])
    {
        $request = $this->smsAllStockRequest($country, $service, $pool, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsAllStockAsync
     *
     * One-time stock for all services
     *
     * @param  string|null $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsAllStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsAllStockAsync($country = null, $service = null, $pool = null, string $contentType = self::contentTypes['smsAllStock'][0])
    {
        return $this->smsAllStockAsyncWithHttpInfo($country, $service, $pool, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsAllStockAsyncWithHttpInfo
     *
     * One-time stock for all services
     *
     * @param  string|null $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsAllStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsAllStockAsyncWithHttpInfo($country = null, $service = null, $pool = null, string $contentType = self::contentTypes['smsAllStock'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsAllStockRequest($country, $service, $pool, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsAllStock'
     *
     * @param  string|null $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (optional) (optional)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional) (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsAllStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsAllStockRequest($country = null, $service = null, $pool = null, string $contentType = self::contentTypes['smsAllStock'][0])
    {





        $resourcePath = '/sms/all_stock';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'country' => $country,
            'service' => $service,
            'pool' => $pool,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsArchive
     *
     * Archive one order
     *
     * @param  string $orderid The order code from the &#x60;Order SMS&#x60; endpoint. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsArchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsArchive($orderid, string $contentType = self::contentTypes['smsArchive'][0])
    {
        list($response) = $this->smsArchiveWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsArchiveWithHttpInfo
     *
     * Archive one order
     *
     * @param  string $orderid The order code from the &#x60;Order SMS&#x60; endpoint. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsArchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsArchiveWithHttpInfo($orderid, string $contentType = self::contentTypes['smsArchive'][0])
    {
        $request = $this->smsArchiveRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsArchiveAsync
     *
     * Archive one order
     *
     * @param  string $orderid The order code from the &#x60;Order SMS&#x60; endpoint. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsArchiveAsync($orderid, string $contentType = self::contentTypes['smsArchive'][0])
    {
        return $this->smsArchiveAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsArchiveAsyncWithHttpInfo
     *
     * Archive one order
     *
     * @param  string $orderid The order code from the &#x60;Order SMS&#x60; endpoint. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsArchiveAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsArchive'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsArchiveRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsArchive'
     *
     * @param  string $orderid The order code from the &#x60;Order SMS&#x60; endpoint. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsArchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsArchiveRequest($orderid, string $contentType = self::contentTypes['smsArchive'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsArchive'
            );
        }


        $resourcePath = '/sms/archive';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsCancel
     *
     * Cancel SMS
     *
     * @param  string|null $orderid orderid (optional)
     * @param  string|null $orderids orderids (optional)
     * @param  int|null $expiry expiry (optional)
     * @param  int|null $ban ban (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancel'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed|mixed
     */
    public function smsCancel($orderid = null, $orderids = null, $expiry = null, $ban = null, string $contentType = self::contentTypes['smsCancel'][0])
    {
        list($response) = $this->smsCancelWithHttpInfo($orderid, $orderids, $expiry, $ban, $contentType);
        return $response;
    }

    /**
     * Operation smsCancelWithHttpInfo
     *
     * Cancel SMS
     *
     * @param  string|null $orderid (optional)
     * @param  string|null $orderids (optional)
     * @param  int|null $expiry (optional)
     * @param  int|null $ban (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancel'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsCancelWithHttpInfo($orderid = null, $orderids = null, $expiry = null, $ban = null, string $contentType = self::contentTypes['smsCancel'][0])
    {
        $request = $this->smsCancelRequest($orderid, $orderids, $expiry, $ban, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsCancelAsync
     *
     * Cancel SMS
     *
     * @param  string|null $orderid (optional)
     * @param  string|null $orderids (optional)
     * @param  int|null $expiry (optional)
     * @param  int|null $ban (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCancelAsync($orderid = null, $orderids = null, $expiry = null, $ban = null, string $contentType = self::contentTypes['smsCancel'][0])
    {
        return $this->smsCancelAsyncWithHttpInfo($orderid, $orderids, $expiry, $ban, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsCancelAsyncWithHttpInfo
     *
     * Cancel SMS
     *
     * @param  string|null $orderid (optional)
     * @param  string|null $orderids (optional)
     * @param  int|null $expiry (optional)
     * @param  int|null $ban (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCancelAsyncWithHttpInfo($orderid = null, $orderids = null, $expiry = null, $ban = null, string $contentType = self::contentTypes['smsCancel'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsCancelRequest($orderid, $orderids, $expiry, $ban, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsCancel'
     *
     * @param  string|null $orderid (optional)
     * @param  string|null $orderids (optional)
     * @param  int|null $expiry (optional)
     * @param  int|null $ban (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancel'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsCancelRequest($orderid = null, $orderids = null, $expiry = null, $ban = null, string $contentType = self::contentTypes['smsCancel'][0])
    {






        $resourcePath = '/sms/cancel';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
            'orderids' => $orderids,
            'expiry' => $expiry,
            'ban' => $ban,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsCancelAll
     *
     * Cancel All SMS
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancelAll'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsCancelAll(string $contentType = self::contentTypes['smsCancelAll'][0])
    {
        list($response) = $this->smsCancelAllWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation smsCancelAllWithHttpInfo
     *
     * Cancel All SMS
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancelAll'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsCancelAllWithHttpInfo(string $contentType = self::contentTypes['smsCancelAll'][0])
    {
        $request = $this->smsCancelAllRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsCancelAllAsync
     *
     * Cancel All SMS
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancelAll'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCancelAllAsync(string $contentType = self::contentTypes['smsCancelAll'][0])
    {
        return $this->smsCancelAllAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsCancelAllAsyncWithHttpInfo
     *
     * Cancel All SMS
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancelAll'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCancelAllAsyncWithHttpInfo(string $contentType = self::contentTypes['smsCancelAll'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsCancelAllRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsCancelAll'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCancelAll'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsCancelAllRequest(string $contentType = self::contentTypes['smsCancelAll'][0])
    {


        $resourcePath = '/sms/cancel_all';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsCheck
     *
     * Check SMS
     *
     * @param  string $orderid orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheck'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsCheck($orderid, string $contentType = self::contentTypes['smsCheck'][0])
    {
        list($response) = $this->smsCheckWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsCheckWithHttpInfo
     *
     * Check SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheck'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsCheckWithHttpInfo($orderid, string $contentType = self::contentTypes['smsCheck'][0])
    {
        $request = $this->smsCheckRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsCheckAsync
     *
     * Check SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheck'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCheckAsync($orderid, string $contentType = self::contentTypes['smsCheck'][0])
    {
        return $this->smsCheckAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsCheckAsyncWithHttpInfo
     *
     * Check SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheck'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCheckAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsCheck'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsCheckRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsCheck'
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheck'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsCheckRequest($orderid, string $contentType = self::contentTypes['smsCheck'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsCheck'
            );
        }


        $resourcePath = '/sms/check';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsCheckResend
     *
     * Check Resend
     *
     * @param  string $orderid orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheckResend'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed|mixed
     */
    public function smsCheckResend($orderid, string $contentType = self::contentTypes['smsCheckResend'][0])
    {
        list($response) = $this->smsCheckResendWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsCheckResendWithHttpInfo
     *
     * Check Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheckResend'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsCheckResendWithHttpInfo($orderid, string $contentType = self::contentTypes['smsCheckResend'][0])
    {
        $request = $this->smsCheckResendRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsCheckResendAsync
     *
     * Check Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheckResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCheckResendAsync($orderid, string $contentType = self::contentTypes['smsCheckResend'][0])
    {
        return $this->smsCheckResendAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsCheckResendAsyncWithHttpInfo
     *
     * Check Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheckResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsCheckResendAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsCheckResend'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsCheckResendRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsCheckResend'
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsCheckResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsCheckResendRequest($orderid, string $contentType = self::contentTypes['smsCheckResend'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsCheckResend'
            );
        }


        $resourcePath = '/sms/check_resend';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsClearCache
     *
     * Clear SMS Cache
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsClearCache'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsClearCache(string $contentType = self::contentTypes['smsClearCache'][0])
    {
        list($response) = $this->smsClearCacheWithHttpInfo($contentType);
        return $response;
    }

    /**
     * Operation smsClearCacheWithHttpInfo
     *
     * Clear SMS Cache
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsClearCache'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsClearCacheWithHttpInfo(string $contentType = self::contentTypes['smsClearCache'][0])
    {
        $request = $this->smsClearCacheRequest($contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsClearCacheAsync
     *
     * Clear SMS Cache
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsClearCache'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsClearCacheAsync(string $contentType = self::contentTypes['smsClearCache'][0])
    {
        return $this->smsClearCacheAsyncWithHttpInfo($contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsClearCacheAsyncWithHttpInfo
     *
     * Clear SMS Cache
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsClearCache'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsClearCacheAsyncWithHttpInfo(string $contentType = self::contentTypes['smsClearCache'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsClearCacheRequest($contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsClearCache'
     *
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsClearCache'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsClearCacheRequest(string $contentType = self::contentTypes['smsClearCache'][0])
    {


        $resourcePath = '/sms/clear_cache';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;





        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsMissed
     *
     * Missed SMS
     *
     * @param  int|null $phonenumber Only return messages for this number, including the country code. Leave it out for all your numbers. (optional)
     * @param  int|null $limit Maximum number of messages. Defaults to 100, at most 500. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsMissed'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsMissed($phonenumber = null, $limit = null, string $contentType = self::contentTypes['smsMissed'][0])
    {
        list($response) = $this->smsMissedWithHttpInfo($phonenumber, $limit, $contentType);
        return $response;
    }

    /**
     * Operation smsMissedWithHttpInfo
     *
     * Missed SMS
     *
     * @param  int|null $phonenumber Only return messages for this number, including the country code. Leave it out for all your numbers. (optional)
     * @param  int|null $limit Maximum number of messages. Defaults to 100, at most 500. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsMissed'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsMissedWithHttpInfo($phonenumber = null, $limit = null, string $contentType = self::contentTypes['smsMissed'][0])
    {
        $request = $this->smsMissedRequest($phonenumber, $limit, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsMissedAsync
     *
     * Missed SMS
     *
     * @param  int|null $phonenumber Only return messages for this number, including the country code. Leave it out for all your numbers. (optional)
     * @param  int|null $limit Maximum number of messages. Defaults to 100, at most 500. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsMissed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsMissedAsync($phonenumber = null, $limit = null, string $contentType = self::contentTypes['smsMissed'][0])
    {
        return $this->smsMissedAsyncWithHttpInfo($phonenumber, $limit, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsMissedAsyncWithHttpInfo
     *
     * Missed SMS
     *
     * @param  int|null $phonenumber Only return messages for this number, including the country code. Leave it out for all your numbers. (optional)
     * @param  int|null $limit Maximum number of messages. Defaults to 100, at most 500. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsMissed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsMissedAsyncWithHttpInfo($phonenumber = null, $limit = null, string $contentType = self::contentTypes['smsMissed'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsMissedRequest($phonenumber, $limit, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsMissed'
     *
     * @param  int|null $phonenumber Only return messages for this number, including the country code. Leave it out for all your numbers. (optional)
     * @param  int|null $limit Maximum number of messages. Defaults to 100, at most 500. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsMissed'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsMissedRequest($phonenumber = null, $limit = null, string $contentType = self::contentTypes['smsMissed'][0])
    {




        $resourcePath = '/sms/missed';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'phonenumber' => $phonenumber,
            'limit' => $limit,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsReactivate
     *
     * Reactivate SMS
     *
     * @param  string $orderid orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsReactivate'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsReactivate($orderid, string $contentType = self::contentTypes['smsReactivate'][0])
    {
        list($response) = $this->smsReactivateWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsReactivateWithHttpInfo
     *
     * Reactivate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsReactivate'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsReactivateWithHttpInfo($orderid, string $contentType = self::contentTypes['smsReactivate'][0])
    {
        $request = $this->smsReactivateRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsReactivateAsync
     *
     * Reactivate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsReactivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsReactivateAsync($orderid, string $contentType = self::contentTypes['smsReactivate'][0])
    {
        return $this->smsReactivateAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsReactivateAsyncWithHttpInfo
     *
     * Reactivate SMS
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsReactivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsReactivateAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsReactivate'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsReactivateRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsReactivate'
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsReactivate'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsReactivateRequest($orderid, string $contentType = self::contentTypes['smsReactivate'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsReactivate'
            );
        }


        $resourcePath = '/sms/reactivate';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsResend
     *
     * Resend
     *
     * @param  string $orderid orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsResend'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed|mixed|mixed
     */
    public function smsResend($orderid, string $contentType = self::contentTypes['smsResend'][0])
    {
        list($response) = $this->smsResendWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsResendWithHttpInfo
     *
     * Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsResend'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsResendWithHttpInfo($orderid, string $contentType = self::contentTypes['smsResend'][0])
    {
        $request = $this->smsResendRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsResendAsync
     *
     * Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsResendAsync($orderid, string $contentType = self::contentTypes['smsResend'][0])
    {
        return $this->smsResendAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsResendAsyncWithHttpInfo
     *
     * Resend
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsResendAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsResend'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsResendRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsResend'
     *
     * @param  string $orderid (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsResend'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsResendRequest($orderid, string $contentType = self::contentTypes['smsResend'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsResend'
            );
        }


        $resourcePath = '/sms/resend';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsStock
     *
     * One-time SMS stock
     *
     * @param  string $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (required)
     * @param  string $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (required)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional)
     * @param  int|null $include_price include_price (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsStock'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed
     */
    public function smsStock($country, $service, $pool = null, $include_price = null, string $contentType = self::contentTypes['smsStock'][0])
    {
        list($response) = $this->smsStockWithHttpInfo($country, $service, $pool, $include_price, $contentType);
        return $response;
    }

    /**
     * Operation smsStockWithHttpInfo
     *
     * One-time SMS stock
     *
     * @param  string $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (required)
     * @param  string $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (required)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional)
     * @param  int|null $include_price (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsStock'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsStockWithHttpInfo($country, $service, $pool = null, $include_price = null, string $contentType = self::contentTypes['smsStock'][0])
    {
        $request = $this->smsStockRequest($country, $service, $pool, $include_price, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsStockAsync
     *
     * One-time SMS stock
     *
     * @param  string $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (required)
     * @param  string $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (required)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional)
     * @param  int|null $include_price (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsStockAsync($country, $service, $pool = null, $include_price = null, string $contentType = self::contentTypes['smsStock'][0])
    {
        return $this->smsStockAsyncWithHttpInfo($country, $service, $pool, $include_price, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsStockAsyncWithHttpInfo
     *
     * One-time SMS stock
     *
     * @param  string $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (required)
     * @param  string $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (required)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional)
     * @param  int|null $include_price (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsStockAsyncWithHttpInfo($country, $service, $pool = null, $include_price = null, string $contentType = self::contentTypes['smsStock'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsStockRequest($country, $service, $pool, $include_price, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsStock'
     *
     * @param  string $country Country retrieved from &#39;&#39;Country list\\\&quot; endpoint (required)
     * @param  string $service Service retrieved from &#39;&#39;Service list\\\&quot; endpoint (required)
     * @param  string|null $pool Pool retrieved from &#39;&#39;Pool list\\\&quot; endpoint (optional)
     * @param  int|null $include_price (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsStock'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsStockRequest($country, $service, $pool = null, $include_price = null, string $contentType = self::contentTypes['smsStock'][0])
    {

        // verify the required parameter 'country' is set
        if ($country === null || (is_array($country) && count($country) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $country when calling smsStock'
            );
        }

        // verify the required parameter 'service' is set
        if ($service === null || (is_array($service) && count($service) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $service when calling smsStock'
            );
        }




        $resourcePath = '/sms/stock';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'country' => $country,
            'service' => $service,
            'pool' => $pool,
            'include_price' => $include_price,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }


        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation smsUnarchive
     *
     * Unarchive order
     *
     * @param  string $orderid The order ID retrieved from /purchase/sms (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsUnarchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return mixed|mixed|mixed
     */
    public function smsUnarchive($orderid, string $contentType = self::contentTypes['smsUnarchive'][0])
    {
        list($response) = $this->smsUnarchiveWithHttpInfo($orderid, $contentType);
        return $response;
    }

    /**
     * Operation smsUnarchiveWithHttpInfo
     *
     * Unarchive order
     *
     * @param  string $orderid The order ID retrieved from /purchase/sms (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsUnarchive'] to see the possible values for this operation
     *
     * @throws \SMSPool\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of mixed|mixed|mixed, HTTP status code, HTTP response headers (array of strings)
     */
    public function smsUnarchiveWithHttpInfo($orderid, string $contentType = self::contentTypes['smsUnarchive'][0])
    {
        $request = $this->smsUnarchiveRequest($orderid, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        'mixed',
                        $request,
                        $response,
                    );
            }

            

            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                'mixed',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        'mixed',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }
        

            throw $e;
        }
    }

    /**
     * Operation smsUnarchiveAsync
     *
     * Unarchive order
     *
     * @param  string $orderid The order ID retrieved from /purchase/sms (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsUnarchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsUnarchiveAsync($orderid, string $contentType = self::contentTypes['smsUnarchive'][0])
    {
        return $this->smsUnarchiveAsyncWithHttpInfo($orderid, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation smsUnarchiveAsyncWithHttpInfo
     *
     * Unarchive order
     *
     * @param  string $orderid The order ID retrieved from /purchase/sms (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsUnarchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function smsUnarchiveAsyncWithHttpInfo($orderid, string $contentType = self::contentTypes['smsUnarchive'][0])
    {
        $returnType = 'mixed';
        $request = $this->smsUnarchiveRequest($orderid, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'smsUnarchive'
     *
     * @param  string $orderid The order ID retrieved from /purchase/sms (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['smsUnarchive'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function smsUnarchiveRequest($orderid, string $contentType = self::contentTypes['smsUnarchive'][0])
    {

        // verify the required parameter 'orderid' is set
        if ($orderid === null || (is_array($orderid) && count($orderid) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $orderid when calling smsUnarchive'
            );
        }


        $resourcePath = '/sms/unarchive';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;




        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'orderid' => $orderid,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                try {
                    $httpBody = json_encode($formParams, JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new \InvalidArgumentException('json_encode error: ' . $e->getMessage(), 0, $e);
                }
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires Bearer authentication (access token)
        if (!empty($this->config->getAccessToken())) {
            $headers['Authorization'] = 'Bearer ' . $this->config->getAccessToken();
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Create http client option
     *
     * @throws \RuntimeException on file opening failure
     * @return array of http client options
     */
    protected function createHttpClientOption()
    {
        $options = [];
        if ($this->config->getDebug()) {
            $options[RequestOptions::DEBUG] = fopen($this->config->getDebugFile(), 'a');
            if (!$options[RequestOptions::DEBUG]) {
                throw new \RuntimeException('Failed to open the debug file: ' . $this->config->getDebugFile());
            }
        }

        if ($this->config->getCertFile()) {
            $options[RequestOptions::CERT] = $this->config->getCertFile();
        }

        if ($this->config->getKeyFile()) {
            $options[RequestOptions::SSL_KEY] = $this->config->getKeyFile();
        }

        return $options;
    }

    private function handleResponseWithDataType(
        string $dataType,
        RequestInterface $request,
        ResponseInterface $response
    ): array {
        if ($dataType === '\SplFileObject') {
            $content = $response->getBody(); //stream goes to serializer
        } else {
            $content = (string) $response->getBody();
            if ($dataType !== 'string') {
                try {
                    $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $exception) {
                    throw new ApiException(
                        sprintf(
                            'Error JSON decoding server response (%s)',
                            $request->getUri()
                        ),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                        $content
                    );
                }
            }
        }

        return [
            ObjectSerializer::deserialize($content, $dataType, []),
            $response->getStatusCode(),
            $response->getHeaders()
        ];
    }

    private function responseWithinRangeCode(
        string $rangeCode,
        int $statusCode
    ): bool {
        $left = (int) ($rangeCode[0].'00');
        $right = (int) ($rangeCode[0].'99');

        return $statusCode >= $left && $statusCode <= $right;
    }
}
