<?php

namespace Exewen\ManoMano\Services;

use Exewen\Config\Contract\ConfigInterface;
use Exewen\Http\Constants\HttpEnum;
use Exewen\Http\Contract\HttpClientInterface;

class InvoicesService
{
    private $httpClient;
    private $driver;
    private $invoiceRequestsUrl = '/api/v1/invoice-requests';
    private $orderDocumentsUrl = '/api/v1/orders/documents';
    private $orderDocumentUrl = '/api/v1/orders/{orderReference}/documents';

    public function __construct(HttpClientInterface $httpClient, ConfigInterface $config)
    {
        $this->httpClient = $httpClient;
        $this->driver     = $config->get('manomano.channel_api');
    }

    /**
     * GET invoice-requests (获取需要上传发票的订单列表)
     * @param array $params seller_contract_id、分页等 query 参数
     * @param array $header
     * @return array
     */
    public function getInvoiceRequests(array $params, array $header)
    {
        $response = $this->httpClient->get($this->driver, $this->invoiceRequestsUrl, $params, $header);
        $result = $response->getBody()->getContents();
        return json_decode($result, true);
    }

    /**
     * POST orders/{order.reference}/documents (单订单上传发票, multipart/form-data)
     *
     * 对应接口定义:
     *   HEADERS: x-api-key、x-thirdparty-name(由 AuthMiddleware 注入)
     *   PARAMS : seller_contract_id
     *   BODY(formdata): file、document_type(INVOICE / CREDIT_NOTE)
     *
     * @param string $orderReference 订单号 order.reference
     * @param string|resource $file 发票文件路径 或 可读流
     * @param array $params 表单字段, 如 document_type; seller_contract_id 会自动移到 query
     * @param array $header
     * @return array
     * @throws \Exception
     */
    public function createOrderDocument(string $orderReference, array $params, array $header = [])
    {
        $url   = str_replace('{orderReference}', $orderReference, $this->orderDocumentUrl);
        $url   = $this->appendQuery($url, $params);
        $body  = $params['file'];

        $response = $this->httpClient->post($this->driver, $url, $body, $header, [], HttpEnum::TYPE_MULTIPART);
        $result = $response->getBody()->getContents();
        return json_decode($result, true);
    }

    /**
     * POST orders/documents (批量上传发票, multipart/form-data)
     * @param string|resource $file 发票文件路径 或 可读流
     * @param array $params 表单字段, 如 document_type、order_references; seller_contract_id 会自动移到 query
     * @param array $header
     * @return array
     * @throws \Exception
     */
    public function createOrderDocuments(array $params, array $header = [])
    {
        $url  = $this->appendQuery($this->orderDocumentsUrl, $params);
        $body = $params['file'];

        $response = $this->httpClient->post($this->driver, $url, $body, $header, [], HttpEnum::TYPE_MULTIPART);
        $result = $response->getBody()->getContents();
        return json_decode($result, true);
    }

    /**
     * 把 seller_contract_id 等 query 参数拼到 url 上
     * @param string $url
     * @param array $params
     * @return string
     */
    private function appendQuery(string $url, array $params): string
    {
        $query = [];
        if (!empty($params['seller_contract_id'])) {
            $query['seller_contract_id'] = $params['seller_contract_id'];
        }
        if (empty($query)) {
            return $url;
        }
        return $url.(strpos($url, '?') === false ? '?' : '&').http_build_query($query);
    }
}
