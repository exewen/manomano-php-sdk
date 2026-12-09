<?php
declare(strict_types=1);

namespace Exewen\ManoMano\Contract;


interface ManoManoInterface
{
    public function setApiKey(string $apiKey, string $channel = 'cdiscount_api');

    public function setThirdPartyName(string $thirdPartyName, string $channel = 'cdiscount_api');

    public function getOrders(array $params, array $header = []);

    public function setShipments(array $params, array $header = []);

    public function acceptOrders(array $params, array $header = []);

    public function refuseOrders(array $params, array $header = []);

    public function getOffersInfo(array $params, array $header = []);

    public function createOrUpdateOffers(array $params, array $header = []);

    public function updateOffers(string $offerId, array $params, array $header = []);
    
    public function getInvoiceRequests(array $params, array $header = []);

    public function createOrderDocument(string $orderReference, array $params, array $header = []);

    public function createOrderDocuments(array $params, array $header = []);
}