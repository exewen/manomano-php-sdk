<?php
/**
 * Created by PhpStorm.
 * Update: xiegh 2018/02/26
 * Date: 2016/9/16 0016
 * Time: 17:13
 */

namespace DataCenter\lib\service\order;


use Exewen\ManoMano\ManoManoFacade;
use Lite\Exception\BizException;

/**
 * Class Ebay
 * @package Temtop\service
 */
class ServiceOrderMano{

    public static function getOrderListV2($params, $log = false)
    {
        if (empty($params['api_key']) || empty($params['seller_contract_id'])) {
            $account = $params['account'] ?? '';
            $site    = $params['site'] ?? '';
            throw new BizException("{$account}({$site}) 缺失api_key/seller_contract_id参数，需重新授权");
        }
        ManoManoFacade::setApiKey($params['api_key']);
        $orderList      = [];
        $limit = 50;
        if(!empty($params['platform_order_no'])){
            $params   = [
                'seller_contract_id'        => intval($params['seller_contract_id']),
                'limit'                     => $limit,
                'order_reference'           => $params['platform_order_no'],
            ];

            $page = 0;
            do {
                $page++;
                $params['page'] = $page;
                $result              = ManoManoFacade::getOrders($params);
                if($log){
                    write_log("get:" . count($result['content']) . " limit:" . $params['limit'] . " totalPage:" . $result['pagination']['pages'] . " nowPage:" . $params['page']);
                }
                if (!empty($result['content'])) {
                    $orderList = array_merge($orderList, $result['content']);
                }
            } while ($result['pagination']['pages'] > $params['page']);
        }else{
            $params   = [
                'seller_contract_id'      => intval($params['seller_contract_id']),
                'limit'                   => $limit,
                'status_updated_at_start'   => date(DATE_RFC3339, strtotime($params['start_time']) - 3600 * 12 ),
                'status_updated_at_end'   => date(DATE_RFC3339, strtotime($params['end_time'])),
            ];

            $page = 0;
            do {
                $page++;
                $params['page'] = $page;
                $result              = ManoManoFacade::getOrders($params);
                if($log){
                    write_log("get:" . count($result['content']) . " limit:" . $params['limit'] . " totalPage:" . $result['pagination']['pages'] . " nowPage:" . $params['page']);
                }
                if (!empty($result['content'])) {
                    $orderList = array_merge($orderList, $result['content']);
                }
            } while ($result['pagination']['pages'] >= $params['page']);
        }

        return $orderList;
    }

    /**
	 * @param $manoParam
	 * @return array
	 * @throws \Dompdf\Exception
	 * @throws \Exception
	 */
	public static function getOrderList($manoParam){
		
		\ManoMano\Core\Client::setLogin($manoParam['username']);
		\ManoMano\Core\Client::setPassword($manoParam['password']);
		
		$start_time = date('Y-m-d', strtotime($manoParam['start_time'] ."-24 hours"));
		$end_time = date('Y-m-d', strtotime($manoParam['end_time']));
		
		$method = new \ManoMano\Order\LastOrderList();
		$method->setUpdateTimeStart($start_time);
		$method->setUpdateTimeEnd($end_time);
		$orderArr = \ManoMano\Core\Client::getOrderList($method);
		
		$orderData = array();
		foreach($orderArr ?: [] as $order){
			$orderData[$order['order_ref']] = $order;
		}
		
		return $orderData;
	}
	
	/**
	 * @param $manoParam
	 * @return array
	 * @throws \Dompdf\Exception
	 * @throws \Exception
	 */
	public static function getOneOrder($orderId,$manoParam){
		\ManoMano\Core\Client::setLogin($manoParam['username']);
		\ManoMano\Core\Client::setPassword($manoParam['password']);
		
		$method = new \ManoMano\Order\GetOrder();
		$method->setOrderRef($orderId);
		$orderArr = \ManoMano\Core\Client::getOneOrder($method);
		
		$orderData = array();
		foreach($orderArr ?: [] as $order){
			$orderData[$order['order_ref']] = $order;
		}
		
		return $orderData;
	}

    public static function acceptOrder($opts, $platform_order_no)
    {
        if (empty($opts['api_key']) || empty($opts['seller_contract_id'])) {
            throw new BizException('缺失api_key/seller_contract_id参数，需重新授权');
        }
        ManoManoFacade::setApiKey($opts['api_key']);

        $param = [
            [
                'order_reference'    => $platform_order_no,
                'seller_contract_id' => intval($opts['seller_contract_id']),
            ]
        ];
        return ManoManoFacade::acceptOrders($param);
    }

    public static function refuseOrders($opts, $platform_order_no)
    {
        if (empty($opts['api_key']) || empty($opts['seller_contract_id'])) {
            throw new BizException('缺失api_key/seller_contract_id参数，需重新授权');
        }
        ManoManoFacade::setApiKey($opts['api_key']);

        $param = [
            [
                'order_reference'    => $platform_order_no,
                'seller_contract_id' => intval($opts['seller_contract_id']),
            ]
        ];
        return ManoManoFacade::refuseOrders($param);
    }
    public static function getOrderInvoice($params, $log = false)
    {
        if (empty($params['api_key']) || empty($params['seller_contract_id'])) {
            $account = $params['account'] ?? '';
            $site    = $params['site'] ?? '';
            throw new BizException("{$account}({$site}) 缺失api_key/seller_contract_id参数，需重新授权");
        }
        ManoManoFacade::setApiKey($params['api_key']);
        $params   = [
            'seller_contract_id'      => intval($params['seller_contract_id']),
        ];

        $result  = ManoManoFacade::getInvoiceRequests($params);
        return $result['content'] ?? [];
    }

}

