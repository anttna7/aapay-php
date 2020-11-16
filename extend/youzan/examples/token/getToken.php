<?php

require_once './vendor/autoload.php';

// 未使用 composer 进行包管理的引入方式
// require_once '/path/to/youzanyun-open-sdk/open-sdk/vendor/autoload.php';


$clientId = "3faa4b5a81502316ad";
$clientSecret = "069f7a1f03ae12e8a92dabdb1012d594";
$type = 'silent';
$keys['kdt_id'] = 110;

$accessToken = (new \Youzan\Open\Token($clientId, $clientSecret))->getToken($type, $keys);

var_dump($accessToken);

