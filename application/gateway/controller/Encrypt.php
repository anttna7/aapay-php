<?php

namespace app\gateway\controller;

use app\common\service\RedisService;
use app\gateway\controller\GatewayBase;
use lib\Http;
use \think\Request;
use \think\Log;
use app\common\service\SSLEncrypt;
use app\common\service\Sign;
use lib\Redis;

/**
 * Class Index
 * @package app\gateway\controller
 */
class Encrypt extends GatewayBase
{

    /**
     * 尊享加密算法
     * 
     */
    public function zxEncrypt() {
        
        $data = [];

        foreach ($_REQUEST as $k => $v) {
            $data[$k] = $v;
        }
        
        // 随机数
        $randamKey = $data['k'];
        // 秘钥
        $secretKey = $data['secretKey'];

        foreach ($data as $k => $v) {
            if ($v === '' || $v === null || $k === 'sign' || $k === 'k' || $k === 'secretKey') {
                unset($data[$k]);
            }
        }

        ksort($data);
        $dataStr = '';

        foreach ($data as $k => $v) {
            $dataStr .= $k . '=' . $v . "&";
        }

        $sign = md5(trim($dataStr, "&") . $secretKey);

        $data["sign"] = $sign;

        //对参数加密，函数Encrypt见附录
        $m = SSLEncrypt::getInstance()->Encrypt(json_encode($data), $secretKey . md5($randamKey));

        $data['m'] = $m;

        return json(['code' => 200, 'msg' => '签名成功','data'=>$data]);
    }

}
