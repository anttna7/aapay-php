<?php

namespace app\index\controller;

use lib\Http;
use lib\Redis;

class Index extends IndexBase
{

    private $redis = null;

    public function index()
    {

        //return json(['status' => -1, 'msg' => '访问404，请联系客服获取正确的访问地址，客服QQ：' . config('base.contact')['qq'] ]);

        $arr = [
            'http://www.qq.com',
            'http://www.baidu.com',
            'https://www.sina.com.cn',
            'https://www.tmall.com',
            'https://www.taobao.com',
        ];

        $this->assign('url', $arr[mt_rand(0, 4)]);
        return view();
    }

    public function test()
    {

        /*$url = 'http://api.hocan.cn/index/unifiedorder?format=json';

        $data = [
            'callback_url'  => 'http://localhost:8085/GateWayNotify/TangTangCallback',
            'error_url' => 'http://localhost:8085/payerror.jsp',
            'amount' => '100.00',
            'out_trade_no' => '20190807124045848274',
            'out_uid' => 'yiyoufu47',
            'appid' => '88888888',
            'pay_type' => 'alipay',
            'version' => 'v1.1',
            'success_url' => 'http://localhost:8085/paysuccess.jsp',
        ];

        $data['sign'] = model('Sign', 'service')->getSign('zgCvIWftkN8jxxtxBrohWKSf3xS3C4wo', $data);

        //p($data['sign']);

        dump(json_encode($data));

        $result = https_request($url, 'POST', $data);

        p($result);*/




    }


}
