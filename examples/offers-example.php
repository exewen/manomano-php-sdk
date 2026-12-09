<?php
/**
 * Manomano Offers API 使用示例
 */

require_once __DIR__ . '/vendor/autoload.php';

use Exewen\ManoMano\ManoManoFacade;

// ============================================
// 1. 设置授权信息
// ============================================
ManoManoFacade::setApiKey('YOUR_API_KEY');
ManoManoFacade::setThirdPartyName('YOUR_THIRD_PARTY_NAME');

// ============================================
// 2. 获取报价列表
// ============================================
echo "=== 获取报价列表 ===\n";

$params = [
    'seller_contract_id' => 'YOUR_SELLER_CONTRACT_ID',
    'page'               => 1,
    'limit'              => 20,
    // 可选参数:
    // 'product_ean'      => '3660123456789',  // EAN 码
    // 'product_id'       => 'PRODUCT_ID',     // 产品 ID
];

$response = ManoManoFacade::getOffers($params);
print_r($response);

// ============================================
// 3. 获取单个报价详情
// ============================================
echo "\n=== 获取单个报价详情 ===\n";

$offerId = 'OFFER_ID_HERE'; // 替换为实际的 Offer ID
$response = ManoManoFacade::getOffer($offerId);
print_r($response);

// ============================================
// 4. 更新报价 (价格和库存)
// ============================================
echo "\n=== 更新报价 ===\n";

$offerId = 'OFFER_ID_HERE'; // 替换为实际的 Offer ID

$data = [
    'price' => [
        'amount'   => 19.99,      // 价格 (欧元)
        'currency' => 'EUR',       // 货币 (固定为 EUR)
    ],
    'stock' => 50,                // 库存数量
];

$response = ManoManoFacade::updateOffer($offerId, $data);
print_r($response);

// ============================================
// 5. 批量更新报价
// ============================================
echo "\n=== 批量更新报价 ===\n";

$data = [
    'offers' => [
        [
            'offer_id' => 'OFFER_ID_1',
            'price'    => [
                'amount'   => 29.99,
                'currency' => 'EUR',
            ],
            'stock'    => 100,
        ],
        [
            'offer_id' => 'OFFER_ID_2',
            'price'    => [
                'amount'   => 39.99,
                'currency' => 'EUR',
            ],
            'stock'    => 75,
        ],
        [
            'offer_id' => 'OFFER_ID_3',
            'price'    => [
                'amount'   => 49.99,
                'currency' => 'EUR',
            ],
            'stock'    => 30,
        ],
    ]
];

$response = ManoManoFacade::batchUpdateOffers($data);
print_r($response);

// ============================================
// 6. 处理分页
// ============================================
echo "\n=== 处理分页 ===\n";

$page = 1;
$allOffers = [];

do {
    $result = ManoManoFacade::getOffers([
        'seller_contract_id' => 'YOUR_SELLER_CONTRACT_ID',
        'page'               => $page,
        'limit'              => 50,
    ]);
    
    if (isset($result['offers']) && is_array($result['offers'])) {
        $allOffers = array_merge($allOffers, $result['offers']);
        echo "已获取第 {$page} 页，共 " . count($result['offers']) . " 条\n";
    }
    
    $page++;
    
    // 检查是否还有下一页
    $hasNext = isset($result['pagination']['current_page']) && 
               isset($result['pagination']['total_pages']) &&
               $result['pagination']['current_page'] < $result['pagination']['total_pages'];
    
} while ($hasNext);

echo "总共获取 " . count($allOffers) . " 条报价\n";

// ============================================
// 7. 错误处理示例
// ============================================
echo "\n=== 错误处理 ===\n";

try {
    $params = [
        'seller_contract_id' => 'YOUR_SELLER_CONTRACT_ID',
        'page'               => 1,
        'limit'              => 10,
    ];
    
    $response = ManoManoFacade::getOffers($params);
    
    // 检查响应是否包含错误
    if (isset($response['errors'])) {
        echo "API 返回错误:\n";
        print_r($response['errors']);
    } else {
        echo "请求成功!\n";
        print_r($response);
    }
    
} catch (\Exception $e) {
    echo "发生异常：" . $e->getMessage() . "\n";
}

// ============================================
// 8. 通过EAN搜索产品
// ============================================
echo "\n=== 通过EAN搜索产品 ===\n";

$ean = '3660123456789'; // 替换为实际的EAN码
$response = ManoManoFacade::searchProductByEan($ean);
print_r($response);
