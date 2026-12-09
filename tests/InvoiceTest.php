<?php
declare(strict_types=1);

namespace ExewenTest\ManoMano;

use Exewen\ManoMano\ManoManoFacade;

/**
 * Manomano Invoices API 测试类
 */
class InvoicesTest extends Base
{
    /**
     * 测试 GET invoice-requests 获取需要上传发票的订单
     * @return void
     */
    public function testGetInvoiceRequests()
    {
        $params = [
            'seller_contract_id' => $this->sellerContractId,
            'page'               => 1,
            'limit'              => 10,
        ];

        $response = ManoManoFacade::getInvoiceRequests($params);
        var_dump($response);
        $this->assertIsArray($response);
    }

    /**
     * 测试 POST orders/{order.reference}/documents 单个订单上传发票
     * @return void
     */
    public function testCreateOrderDocument()
    {
        $orderReference = getenv('MANO_ORDER_REFERENCE');
        $file           = getenv('MANO_INVOICE_FILE');

        $params = [
            'seller_contract_id' => $this->sellerContractId,
            'document_type'      => 'INVOICE',
            'file'               => new \CURLFile($file, 'application/pdf', basename($file)),
        ];

        $response = ManoManoFacade::createOrderDocument($orderReference, $params);
        var_dump($response);
        $this->assertIsArray($response);
    }

    /**
     * 测试 POST orders/documents 批量上传发票
     * @return void
     */
    public function testCreateOrderDocuments()
    {
        $file = getenv('MANO_INVOICE_FILE');

        $params = [
            'seller_contract_id' => $this->sellerContractId,
            'document_type'      => 'INVOICE',
            'file'               => new \CURLFile($file, 'application/pdf', basename($file)),
        ];

        $response = ManoManoFacade::createOrderDocuments($params);
        var_dump($response);
        $this->assertIsArray($response);
    }
}
