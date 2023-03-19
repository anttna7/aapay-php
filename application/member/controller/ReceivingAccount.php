<?php
/**
 * @author  Mr.zhou
 * 码商收款账号管理控制器
 * Class ReceivingAccount
 * @package app\member\controller
 */

namespace app\member\controller;

use app\common\model\AdminLog;
use app\socket\controller\Api;
use app\common\service\Account;
use lib\Http;
use app\common\service\Sign;
use think\Db;
use app\common\service\Qiniu;
use app\common\service\AlipayOss;
use think\Log;

class ReceivingAccount extends MemberBase
{

    /**
     * 免签账号管理
     */
    public function index()
    {
        $nowTimeNumber = time();

        // 通道类型类别
        $channelsData = model('Channels')->where(['sign'=>0,'switch'=>1])->select();

        // 银行卡列表
        $bankList = model('Banks')->bankList();

        // 接收参数
        $seach_name = input('seach_name');
        $seach_receiving = intval(input('seach_receiving'));
        $seach_channels = intval(input('seach_channels'));
        $account_id = intval(input('account_id'));
        $seach_sort = intval(input('seach_sort'));

        // 查询码商的所有收款账号 加添加筛选条件
        $merchant_id = session('merchants')['id'];
        $where['a.merchant_id'] = session('merchants')['id'];
        $where['a.parent_id'] = 0;
        $where['c.sign'] = 0;
        $where['a.is_sign'] = 0;
        $where['a.nail_type'] = 1;
        $orWhere['merchant_id'] = session('merchants')['id'];

        if ($seach_receiving == 1 || $seach_receiving == 2) {
            $where['a.is_receiving'] = $seach_receiving;
        }
        if ($seach_channels != 0) {
            $where['a.channel_id'] = $seach_channels;
            $orWhere['channel_id'] = $seach_channels;
        }
        if ($account_id != 0) {
            $where['a.id'] = $account_id;
            $orWhere['id'] = $account_id;
        }

        if ($seach_name != '') {
            $where['a.receipt_name'] = $seach_name;

            $aId = model('MerchantsAccounts')->where(['receipt_name' => $seach_name])->field('id')->find();
            $orWhere['merchant_account_id'] = $aId['id'];
        }

        // 排序条件
        $orderSort = 'a.is_receiving asc, a.is_training desc, a.id desc';

        if ($seach_sort == 1){
            $orderSort = ' a.is_receiving asc, a.is_training desc, d.active_time desc';
        } else if($seach_sort == 2){
            $orderSort = 'a.create_time desc';
        }else if($seach_sort == 3){
            $orderSort = 'a.update_time desc';
        }

        $merchantsAccountsAllData = model('MerchantsAccounts')
            ->alias('a')
            ->field('a.*,d.active_time as active_time,c.sign')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id','LEFT')
            ->join('ln_channels c', 'a.channel_id=c.id')
            ->where($where)
            ->with([
                'MerchantsAccountsData',
            ])
            ->order($orderSort)
            ->paginate(50,false, ['query'=>request()->param()]);
//        p($merchantsAccountsAllData);

        if ( !empty($merchantsAccountsAllData) ){
            foreach ($merchantsAccountsAllData as $k => $v){

                // 今天
                $nowOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(0))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['today_total_money'] = (float)$nowOrderData['total_money'];
                $merchantsAccountsAllData[$k]['today_total_count'] = (float)$nowOrderData['total_count'];

                // 昨天
                $zrOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(1))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['yesterday_total_money'] = (float)$zrOrderData['total_money'];
                $merchantsAccountsAllData[$k]['yesterday_total_count'] = (float)$zrOrderData['total_count'];

                // 一周
                $allOrderData = model('PayOrders')->where(['status'=>'4','merchant_account_id'=>$v['id']])->whereTime('create_time','between',deal_time(6))->field('sum(money) as money')->find();
                $merchantsAccountsAllData[$k]['all_money'] = (float)$allOrderData['money'];

                // 成功订单数
                $totalOrderData = model('PayOrders')->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['success_total_count'] = (float)$totalOrderData['total_count'];
                // 总订单数
                $totalOrderData = model('PayOrders')->where(['merchant_account_id'=>$v['id']])->field('count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['all_total_count'] = (float)$totalOrderData['total_count'];
                // 总成功率
                if ($merchantsAccountsAllData[$k]['all_total_count'] > 0) {
                    $merchantsAccountsAllData[$k]['all_success_rate'] = round($merchantsAccountsAllData[$k]['success_total_count'] * 100 / $merchantsAccountsAllData[$k]['all_total_count'], 2) . '%';
                }
                else {
                    $merchantsAccountsAllData[$k]['all_success_rate'] = '--';
                }
                // 活跃时间
                if( $v['active_time'] == 0 ){
                    $merchantsAccountsAllData[$k]['active_time'] = 50;
                } else {
                    $merchantsAccountsAllData[$k]['active_time'] = $nowTimeNumber - ($v['active_time']-2);
                }

                if ( $v['channel_id'] == 18 && $v['nail_type'] == 2 ){
                    unset($merchantsAccountsAllData[$k]);
                }
                /*
                //60分钟成功率
                $merchantsAccountsAllData[$k]['successRate1'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['>',time()-3600] ],$v['unit_id']);
                //当日分钟成功率
                $merchantsAccountsAllData[$k]['successRate24'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['between',deal_time(1)]],$v['unit_id']);
                */

            }
        }

        $fuWhere['merchant_id'] = $merchant_id;
        $fuWhere['nail_type'] = 2;
        $fuWhere['channel_id'] = 18;

        // 更新
        $fuData = model('MerchantsAccounts')->where($fuWhere)->field('id,receipt_name')->select();

        // 订单信息
        $money = model('PayOrders')->getPlatMoney('',$merchant_id,''); // 统计金额

        $isAmount = isset(getVariable('setting',session('merchants')['unit_id'])['isAmount'])?getVariable('setting',session('merchants')['unit_id'])['isAmount']:0;


        $view_data = [
            'amountSection'            => amountSection(),//金额区间
            'fuData'                   => $fuData,//金额区间
            'name'                     => 'member',
            'channelsData'             => $channelsData,
            'bankList'                 => $bankList,
            'merchantsAccountsAllData' => $merchantsAccountsAllData,
            'stoning'                  => [
                'seach_receiving' => $seach_receiving,
                'seach_name'      => $seach_name,
                'seach_channels'  => $seach_channels,
                'account_id'  => $account_id,
                'seach_sort' =>$seach_sort
            ],
            'money'                    => $money,
            'balance'                  => model('MerchantsBalance')->where('merchant_id', session('merchants.id'))->value('balance'), // 用户余额
            'isAmount'  =>  $isAmount,
        ];

        return view('receiving_account/receiving_account', $view_data);
    }


    /** 原生收款账号管理
     * @author xi 2019/3/26 14:47
     * @Note
     * @return \think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function signList()
    {

        // 今天
        $nowTime = date('Y-m-d',time());
        // 昨天
        $zrTime = date('Y-m-d',strtotime("-1 day"));

        // 通道类型类别
        $channelsData = model('Channels')->where(['sign'=>1,'switch'=>1])->select();

        // 银行卡列表
        //$bankList = model('Banks')->bankList();

        // 接收参数
        $seach_name = input('seach_name');
        $seach_receiving = intval(input('seach_receiving'));
        $seach_channels = intval(input('seach_channels'));
        $seach_sort = intval(input('seach_sort'));

        // 查询码商的所有收款账号 加添加筛选条件
        $merchant_id = session('merchants')['id'];
        $where['a.merchant_id'] = session('merchants')['id'];
        $where['a.parent_id'] = 0;
        $where['c.sign'] = 1;
        $where['a.is_sign'] = 1;
        $orWhere['merchant_id'] = session('merchants')['id'];

        if ($seach_receiving == 1 || $seach_receiving == 2) {
            $where['a.is_receiving'] = $seach_receiving;
        }
        if ($seach_channels != 0) {
            $where['a.channel_id'] = $seach_channels;
            $orWhere['channel_id'] = $seach_channels;
        }

        if ($seach_name != '') {
            $where['a.receipt_name'] = $seach_name;

            $aId = model('MerchantsAccounts')->where(['receipt_name' => $seach_name])->field('id')->find();
            $orWhere['merchant_account_id'] = $aId['id'];
        }

        // 排序条件
        $orderSort = 'a.create_time desc,a.is_receiving asc, a.is_training desc, d.active_time desc';

        if ($seach_sort == 1){
            $orderSort = 'a.is_receiving asc, a.is_training desc, d.active_time desc';
        }else if($seach_sort == 2){
            $orderSort = 'a.create_time desc';
        }else if($seach_sort == 3){
            $orderSort = 'a.update_time desc';
        }

        $merchantsAccountsAllData = model('MerchantsAccounts')
            ->alias('a')
            ->field('a.*,d.active_time as active_time,c.sign,c.name as channel_name')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id','LEFT')
            ->join('ln_channels c', 'a.channel_id=c.id')
            ->where($where)
            ->order($orderSort)
            ->paginate(10,false, ['query'=>request()->param()]);
        // p($merchantsAccountsAllData);
        if ( empty($merchantsAccountsAllData) ){
            foreach ($merchantsAccountsAllData as $k => $v){

                // 今天
                $nowOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(0))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['today_total_money'] = (float)$nowOrderData['total_money'];
                $merchantsAccountsAllData[$k]['today_total_count'] = (float)$nowOrderData['total_count'];

                // 昨天
                $zrOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(1))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['yesterday_total_money'] = (float)$zrOrderData['total_money'];
                $merchantsAccountsAllData[$k]['yesterday_total_count'] = (float)$zrOrderData['total_count'];

                // 全部
                $allOrderData = model('PayOrders')->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as money')->find();
                $merchantsAccountsAllData[$k]['all_money'] = (float)$allOrderData['money'];

                //60分钟成功率
                $merchantsAccountsAllData[$k]['successRate1'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['>',time()-3600] ],$v['unit_id']);
                //当日分钟成功率
                $merchantsAccountsAllData[$k]['successRate24'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['between',deal_time(1)]],$v['unit_id']);


            }
        }

        // 订单信息
        //$orderData = model('PayOrders')->orderData($orWhere);


        // 订单信息
        $money = model('PayOrders')->getPlatMoney('',$merchant_id,''); // 统计金额

        $isAmount = isset(getVariable('setting',session('merchants')['unit_id'])['isAmount'])?getVariable('setting',session('merchants')['unit_id'])['isAmount']:0;

        $view_data = [
            'name'                     => 'member',
            'channelsData'             => $channelsData,
            //'bankList'                 => $bankList,
            'merchantsAccountsAllData' => $merchantsAccountsAllData,
            'stoning'                  => [
                'seach_receiving' => $seach_receiving,
                'seach_name'      => $seach_name,
                'seach_channels'  => $seach_channels,
                'seach_sort' =>$seach_sort
            ],
            'money'                    => $money,
            'balance'                  => model('MerchantsBalance')->where('merchant_id', session('merchants.id'))->value('balance'), // 用户余额
            'amountSection'            => amountSection(),//金额区间
            'isAmount'  =>  $isAmount,
            //'orderSuccessOne'=>$orderSuccessOne,
            //'orderSuccessTwo'=>$orderSuccessTwo,
        ];

        return view('receiving_account/sign_account', $view_data);
    }


    /** 跑分固码收款账号管理
     * @author xi 2019/3/26 14:47
     * @Note
     * @return \think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function solidCode()
    {
        $nowTimeNumber = time();

        // 今天
        $nowTime = date('Y-m-d',time());
        // 昨天
        $zrTime = date('Y-m-d',strtotime("-1 day"));

        // 通道类型类别
        $channelsData = channlesListSign(2);
        //p($channelsData);
        // 银行卡列表
        //$bankList = model('Banks')->bankList();

        // 接收参数
        $seach_name = input('seach_name');
        $seach_receiving = intval(input('seach_receiving'));
        $seach_channels = intval(input('seach_channels'));
        $seach_sort = intval(input('seach_sort'));

        // 查询码商的所有收款账号 加添加筛选条件
        $merchant_id = session('merchants')['id'];
        $where['a.merchant_id'] = session('merchants')['id'];
        $where['a.parent_id'] = 0;
        $where['c.sign'] = 2;
        $where['a.is_sign'] = 2;
        $orWhere['merchant_id'] = session('merchants')['id'];

        if ($seach_receiving == 1 || $seach_receiving == 2) {
            $where['a.is_receiving'] = $seach_receiving;
        }
        if ($seach_channels != 0) {
            $where['a.channel_id'] = $seach_channels;
            $orWhere['channel_id'] = $seach_channels;
        }

        if ($seach_name != '') {
            $where['a.receipt_name'] = $seach_name;

            $aId = model('MerchantsAccounts')->where(['receipt_name' => $seach_name])->field('id')->find();
            $orWhere['merchant_account_id'] = $aId['id'];
        }

        // 排序条件
        $orderSort = 'a.create_time desc,a.is_receiving asc, a.is_training desc, d.active_time desc';

        if ($seach_sort == 1){
            $orderSort = 'a.is_receiving asc, a.is_training desc, d.active_time desc';
        } else if($seach_sort == 2){
            $orderSort = 'a.create_time desc';
        }else if($seach_sort == 3){
            $orderSort = 'a.update_time desc';
        }

        $merchantsAccountsAllData = model('MerchantsAccounts')
            ->alias('a')
            ->field('a.*,d.active_time as active_time,c.sign as sign,c.name as channel_name')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id','LEFT')
            ->join('ln_channels c', 'a.channel_id=c.id')
            ->where($where)
            ->order($orderSort)
            ->paginate(10,false, ['query'=>request()->param()]);

        // p(collection($merchantsAccountsAllData)->toArray());
        if ( !empty($merchantsAccountsAllData) ){
            foreach ($merchantsAccountsAllData as $k => $v){
                /*
                // 今天
                $nowOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(0))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['today_total_money'] = (float)$nowOrderData['total_money'];
                $merchantsAccountsAllData[$k]['today_total_count'] = (float)$nowOrderData['total_count'];

                // 昨天
                $zrOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(1))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['yesterday_total_money'] = (float)$zrOrderData['total_money'];
                $merchantsAccountsAllData[$k]['yesterday_total_count'] = (float)$zrOrderData['total_count'];

                // 全部
                $allOrderData = model('PayOrders')->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as money')->find();
                $merchantsAccountsAllData[$k]['all_money'] = (float)$allOrderData['money'];
                */

                // 今天
                $nowOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(0))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['today_total_money'] = (float)$nowOrderData['total_money'];
                $merchantsAccountsAllData[$k]['today_total_count'] = (float)$nowOrderData['total_count'];

                // 昨天
                $zrOrderData = model('PayOrders')->whereTime('create_time','between',deal_time(1))->where(['status'=>'4','merchant_account_id'=>$v['id']])->field('sum(money) as total_money,count(id) as total_count')->find();
                $merchantsAccountsAllData[$k]['yesterday_total_money'] = (float)$zrOrderData['total_money'];
                $merchantsAccountsAllData[$k]['yesterday_total_count'] = (float)$zrOrderData['total_count'];

                // 一周
                $allOrderData = model('PayOrders')->where(['status'=>'4','merchant_account_id'=>$v['id']])->whereTime('create_time','between',deal_time(6))->field('sum(money) as money')->find();
                $merchantsAccountsAllData[$k]['all_money'] = (float)$allOrderData['money'];


                // 活跃时间
                if( $v['active_time'] == 0 ){
                    $merchantsAccountsAllData[$k]['active_time'] = 50;
                } else {
                    $merchantsAccountsAllData[$k]['active_time'] = $nowTimeNumber - ($v['active_time']-2);
                }

                if ( empty($v['shop_assistant_id']) ){
                    $merchantsAccountsAllData[$k]['nick'] = '小猪佩奇';
                } else {
                    $merchantsAccountsAllData[$k]['nick'] = model('ShopAssistant')->where('id',$v['shop_assistant_id'])->value('nick');
                }
/*
                //60分钟成功率
                $merchantsAccountsAllData[$k]['successRate1'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['>',time()-3600] ],$v['unit_id']);
                //当日分钟成功率
                $merchantsAccountsAllData[$k]['successRate24'] = model('PayOrders')->getOrderSuccessRate(['merchant_account_id'=>$v['id']],['create_time'=>['between',deal_time(1)]],$v['unit_id']);*/

            }
        }

        // 订单信息
        // $orderData = model('PayOrders')->orderData($orWhere);

        // 订单信息
        $money = model('PayOrders')->getPlatMoney('',$merchant_id,''); // 统计金额


//        $bingShopAssistantIdArr = model('MerchantsAccounts')->where('shop_assistant_id','>',0)->field('shop_assistant_id')->select();
//
//        $bingShopAssistantIdArrStr = [];
//        foreach ($bingShopAssistantIdArr as $k=>$v){
//            $bingShopAssistantIdArrStr[$k] = $v['shop_assistant_id'];
//        }

        // 查询未绑定的店员通
        $shopAssistantData = model('ShopAssistant')->where(['merchant_id'=>$merchant_id])->where('type',2)->order('id order')->field('id,type,nick,username')->select();

        $isAmount = isset(getVariable('setting',session('merchants')['unit_id'])['isAmount'])?getVariable('setting',session('merchants')['unit_id'])['isAmount']:0;


        $view_data = [
            'name'                     => 'member',
            'channelsData'             => $channelsData,
            //'bankList'                 => $bankList,
            'merchantsAccountsAllData' => $merchantsAccountsAllData,
            'stoning'                  => [
                'seach_receiving' => $seach_receiving,
                'seach_name'      => $seach_name,
                'seach_channels'  => $seach_channels,
                'seach_sort' =>$seach_sort
            ],
            'money'                    => $money,
            'shopAssistantData'        =>$shopAssistantData,
            'balance'                  => model('MerchantsBalance')->where('merchant_id', session('merchants.id'))->value('balance'), // 用户余额
            'amountSection'            => amountSection(),//金额区间
            'isAmount'  =>  $isAmount,
        ];

        return view('receiving_account/solid_code_account', $view_data);
    }



    /**
     * @author Mr.zhou  2019/1/5 17:17 AA支付 <85·8*88`7906@qq.com>
     * @Note   添加收款账号
     */
    public function add()
    {
        if (request()->isPost()) {
            $data = input('post.');
            $data['merchant_id'] = session('merchants')['id'];
            $data['unit_id'] = session('merchants')['unit_id'];
            $data['receipt_name'] = str_replace(' ','',$data['receipt_name']);

            if ( !isset($data['shop_assistant_id']) ){
                $data['shop_assistant_id'] = 0;
            }
            //p($data);
            // 查询通道类型
            //$channelsData = model('Channels')->where('id=' . $data['channel_id'])->find();

            //判断是否禁止类型通道
            if(!(model('Channels')->isMerchantChannel($data['channel_id'],$data['merchant_id']))){
                return json(['status' => 0, 'msg' => '该通道类型被禁止']);
            }

            //获取通道信息
            $channelInfo = model('Channels')->where(['id'=>$data['channel_id']])->find();

            // 支付宝转银行卡的通道
            if ( $data['channel_id'] == 4 || $data['channel_id'] == 51){

                if ( empty($data['bank_user']) || empty($data['bank_id']) || empty($data['bank_cardNo']) || empty($data['bank_cardid']) ){
                    return json(['status' => -1, 'msg' => '参数出错！']);
                }

                $remark = explode('|', $data['bank_id']);
                $data['bank_name'] = $remark[0];
                $data['bank_desc'] = $remark[1];
                $data['card_id'] = $data['bank_cardid'];
                $data['account_no'] = $data['bank_cardNo'];
            }

            // 支付宝可变转账的通道
            if ( $data['channel_id'] == 13  || $data['channel_id'] == 31 ){

                if ( empty($data['surname']) ){
                    return json(['status' => -1, 'msg' => '参数出错！']);
                }

                // 正则验证中文
                if ( !preg_match_all("/([\x{4e00}-\x{9fa5}])/u", $data['surname'], $match) ){
                    return json(['status' => -1, 'msg' => '姓氏只能是中文！']);
                }
            }

            // 微信店员通
            if ( $data['channel_id'] == 15 ){

                if (  empty($data['nick']) || empty($data['user']) ){
                    return json(['status' => -1, 'msg' => '参数出错！']);
                }

                $findBool = model('ShopAssistant')->where(['username'=>$data['user']])->find();
                if ( $findBool ){
                    return json(['status' => -1, 'msg' => '此手动确认收款的登录账号已存在']);
                }

                $data['nick'] = str_replace(" ", '', $data['nick']);
                $data['nick'] = str_replace("﻿", '', $data['nick']);

                $shopAssistantData['create_time'] = time();
                $shopAssistantData['type'] = 1;
                $shopAssistantData['password'] = -1;
                $shopAssistantData['nick'] = $data['nick'];
                $shopAssistantData['bind_id'] = $data['shop_assistant_id'];
                $shopAssistantData['merchant_id'] = $data['merchant_id'];
                $shopAssistantData['username'] = -1;

                $shop_assistant_id = model('ShopAssistant')->insertGetId($shopAssistantData);

                $data['shop_assistant_id'] = $shop_assistant_id;
            } else {
                $data['shop_assistant_id'] = 0;
            }

            // 支付宝吱口令
            if ( $data['channel_id'] == 17 ){

                if ( empty($data['surname'])  || empty($data['squeak']) || strlen($data['squeak']) < 3 ){
                    return json(['status' => -1, 'msg' => '参数出错！']);
                }

                // 正则验证中文
                if ( !preg_match_all("/([\x{4e00}-\x{9fa5}])/u", $data['surname'], $match) ){
                    return json(['status' => -1, 'msg' => '姓氏只能是中文！']);
                }
            }

            // 支付宝主动收款
//            if( $data['channel_id'] == 5 ){
//                if (  empty($data['squeak']) || strlen($data['squeak']) < 3 ){
//                    return json(['status' => -1, 'msg' => '参数出错3！']);
//                }
//            }

            // 微聊红包
            if ( $data['channel_id'] == 18 ){
                $data['in_amount'] = 1;
            } else {
                $data['micro_chat_id'] = 0;
            }

            if( $data['channel_id'] == 10 ){
                $data['max_money'] = 1000;
            }

            unset($data['bank_cardNo']);
            unset($data['bank_cardid']);
            unset($data['bank_id']);
            unset($data['nick']);
            unset($data['user']);
            unset($data['password']);

            $result = $this->validate($data, 'app\member\validate\AddReceivingAccountValidate.add');

            if ($result != 1) {
                return json(['status' => -1, 'msg' => $result]);
            }

            // 钉钉群收款的通道
            if ( $data['channel_id'] == 12 ){

                if ( empty($data['nail_type']) ){
                    return json(['status' => -1, 'msg' => '参数出错！']);
                }

            } else {
                if ( $data['channel_id'] != 18 ){
                    $data['nail_type'] = 1;
                }
            }

            if ( $data['channel_id'] == 88888888 ){
                $data['nail_type'] = 2;
            }

            // 先查询当前通道是否有了这个账号
            $nameBool = model('MerchantsAccounts')->where(['merchant_id'=>$data['merchant_id'],'receipt_name'=>$data['receipt_name'],'channel_id'=>$data['channel_id']])->count('id');

            if( $nameBool > 0 ){
                return json(['status' => -1, 'msg' => '当前账号已存在！']);
            }

            $data['training_type'] = model('Merchants')->where(['id'=>$data['merchant_id']])->value('merchant_status');

            $data['create_time'] = time();

            if($channelInfo['sign'] == 1){
                $bool = model('MerchantsAccountsSignData')->addChannelData($data);
            }elseif($channelInfo['sign'] == 2){
                $data['is_sign'] = 2;
                $bool = model('MerchantsAccounts')->scopeAddMerchantsAccounts($data);
            }else{
                // 写人
                $bool = model('MerchantsAccounts')->scopeAddMerchantsAccounts($data);
            }

            if ($bool) {
                return json(['status' => 1, 'msg' => '添加成功']);
            } else {
//                return json(['status' => -1, 'msg' => '此收款账号其他地方已存在']);
                return json(['status' => -1, 'msg' => model('MerchantsAccounts')->getError()]);
            }
        }
        return json(['status' => -1, 'msg' => '添加失败']);
    }

    /**
     * @author Mr.zhou  2019/1/5 17:17 AA支付 <85·8*88790`6@qq.com>
     * @Note   修改收款账号
     */
    public function edit()
    {
        if (request()->isPost()) {
            $data = input('post.');

            //p($data);
            if (!$data['id']) {
                return json(['status' => -1, 'msg' => '异常操作']);
            }

            // 验证
            if ($data['passwd'] == '') {
                unset($data['passwd']);
                $result = $this->validate($data, 'app\member\validate\AddReceivingAccountValidate.editNoPass');
            } else {
                $result = $this->validate($data, 'app\member\validate\AddReceivingAccountValidate.editYesPass');
            }

            if ($result != 1) {
                return json(['status' => -1, 'msg' => $result]);
            }

            $where['merchant_id'] = session('merchants')['id'];
            $where['id'] = $data['id'];

            // 查询t通道
            $accountData = model('MerchantsAccounts')->where(['id' => $data['id']])->field('channel_id,merchant_id,shop_assistant_id,receipt_name')->find();

            //判断是否禁止类型通道
            if (!(model('Channels')->isMerchantChannel($accountData['channel_id'], $accountData['merchant_id']))) {
                return json(['status' => 0, 'msg' => '该通道类型被禁止']);
            }

            if ( $accountData['channel_id'] == 15 ){
                $nick = $data['nick'];
            }

            if ( $accountData['channel_id'] == 18 ){
                $data['in_amount'] = 1;
                $data['min_amount'] = 0.010;
                $data['max_amount'] = 200.000;
            } else {
                $data['micro_chat_id'] = 0;
            }

            unset($data['nick']);

            $shopData = model('ShopAssistant')->where('id',$accountData['shop_assistant_id'])->field('nick')->find();

            if ( $shopData && isset($nick) && $nick != '' ){

                if ( $shopData['nick'] != $nick ){
                    $shopTwoData = model('ShopAssistant')->where('merchant_id',$where['merchant_id'])->where('nick',$nick)->field('nick')->find();

                    if ( $shopTwoData ){
                        return json(['status' => 0, 'msg' => '改['.$nick.']已存在！']);
                    }
                    model('ShopAssistant')->where('id',$accountData['shop_assistant_id'])->update(['nick'=>$nick]);
                }
            }

            $channelInfo = model('Channels')->where(['id'=>$accountData['channel_id']])->find();

            // 修改
            if($channelInfo['sign'] == 1){
                $bool = model('MerchantsAccountsSignData')->updateSign($data,$accountData['channel_id']);
            }else{
                if(in_array($accountData['channel_id'],[20,35,36])){
                    $username = $accountData['receipt_name'];
                    $merchnatId = $accountData['merchant_id'];
                    //修改登录账号密码
                    model('ShopAssistant')->editCodeName($data,$username,$merchnatId);
                }
                //unset($data['id']);
                $updateData = [
                    'name'=>$data['name'],
                    'max_money'=>$data['max_money'],
                    'in_amount'=>$data['in_amount'],
                    'min_amount' => $data['min_amount'],
                    'max_amount' => $data['max_amount'],
                    'rest_time'=>$data['rest_time'],
                    'micro_chat_id'=>$data['micro_chat_id'],
                    'need_name' => $data['need_name'],
                    'notify_type' => $data['notify_type']
                ];
//                if(isset($data['in_amount']) && $data['in_amount']){
//                    $updateData['in_amount'] = $data['in_amount'];
//                }
                if(isset($data['bank_rate']) && $data['bank_rate']){
                    $updateData['bank_rate'] = $data['bank_rate'];
                }
                if(isset($data['is_alipay_account']) && $data['is_alipay_account']){
                    $updateData['is_alipay_account'] = $data['is_alipay_account'];
                }
                if(isset($data['passwd']) && $data['passwd']){
                    $updateData['passwd'] = $data['passwd'];
                }

                if ( $data['channel_id'] == "4" || $data['channel_id'] == "51"){

                    if ( empty($data['bank_user']) || empty($data['bank_id']) || empty($data['bank_cardNo']) || empty($data['bank_cardid']) ){
                        return json(['status' => -1, 'msg' => '参数出错！']);
                    }

                    $remark = explode('|', $data['bank_id']);
                    $updateData['bank_name'] = $remark[0];
                    $updateData['bank_desc'] = $remark[1];
                    $updateData['bank_user'] = $data['bank_user'];
                    $updateData['card_id'] = $data['bank_cardid'];
                    $updateData['account_no'] = $data['bank_cardNo'];
                }

                $updateData['comment'] = $data['comment'];
                $updateData['receipt_name'] = $data['receipt_name'];
                $bool = model('MerchantsAccounts')->where($where)->update($updateData);
            }

            if ($bool !== false) {
                return json(['status' => 1, 'msg' => '修改成功']);
            }

            return json(['status' => 0, 'msg' => '修改失败']);
        }
    }

    /**  修改网关 原生通道版本
     * @author xi 2019/3/26 17:16
     * @Note
     * @param $id
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function editReceivingSign($id, $is_receiving = null){

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->find();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        if ($is_receiving) {
            $data['is_receiving'] = $is_receiving;
        }
        else {
            if($accountInfo['is_receiving'] == 1){
                $data['is_receiving'] = 2;
            }
            else {
                $data['is_receiving'] = 1;
            }        
        }

        if($data['is_receiving'] == 2){
            $data['is_training'] = 0;
            $data['last_off_desc'] = 'pc手动关闭';
        }else{
            $data['last_off_desc'] = 'pc手动打开';
        }

        $updateSonRes = model('MerchantsAccounts')->update( $data,[ 'id' => $id ] );

        if ( $updateSonRes ) {
            if($data['is_receiving'] == 2){
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');

            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }

    /**  修改网关 跑分固码
     * @author xi 2019/3/26 17:16
     * @Note
     * @param $id
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function editReceivingSignCode($id, $is_receiving = null){

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->find();
        if(!$accountInfo){
            return ['code'=>0,'msg'=>'找不到通道信息'];
        }

        if ( $accountInfo['channel_id']==15 && $accountInfo['shop_assistant_id'] < 1 ){
            return ['status' => -1, 'msg' => '请先绑定店员'];
        }

        if ( $accountInfo['channel_id']==15 && $accountInfo['shop_assistant_type'] == 0  ) {
            return ['status' => -1, 'msg' => '确认微信手动绑定了店员通,如果已绑定！请点击通道的确认绑定关系按钮'];
        }
        if ($is_receiving) {
            $data['is_receiving'] = $is_receiving;
        }
        else {
            if($accountInfo['is_receiving'] == 1){
                $data['is_receiving'] = 2;
            }
            else {
                $data['is_receiving'] = 1;
            }        
        }
        if($data['is_receiving'] == 2){
            // $data['is_receiving'] = 2;
            $data['is_training'] = 0;
            $data['last_off_desc'] = 'pc手动关闭';
        }else{

            if ( $accountInfo['channel_id']==15 ) {
                $bindId = model('ShopAssistant')->where('id', $accountInfo['shop_assistant_id'])->value('bind_id');

                if ($accountInfo['channel_id'] == 15 && empty($bindId)){
                    return ['status' => -1, 'msg' => '请先绑定店员'];
                }

                // 绑定店员信息
                $clerk = model('ShopAssistant')->where('id', $bindId)->field('active_time,receipt_confirmation,nick')->find();

                // 软件回调
                if($accountInfo['channel_id'] == 15 && $clerk['receipt_confirmation'] == 0 ){
                    // 不在线
                    if ( (time() - $clerk['active_time']) > 30 ){
                        return ['status' => -1, 'msg' => '当前店员:['.$clerk['nick'].']为软件确认回调！并且不在线！请挂通道'];
                    }
                }
            }

            if ( in_array($accountInfo['channel_id'],[15,20,25,42,35,36,47,50,55,57,61,62,85])) {

                $wh['account_id'] = $id;
                $wh['is_default'] = 1;
                $wh['switch'] = 1;

                if ( $accountInfo['channel_id'] == 85 ){
                    $wh['is_default'] = 0;
                }

                //判断是否有可用的二位码
                $defaultCode = model('MerchantsAccountsSolidCode')->field('id,qrcode')->where($wh)->find();
                if(!$defaultCode || empty($defaultCode['qrcode'])){
                    return ['status' => 0, 'msg' => '没有上传无固定金额的二维码'];
                }
            }

            // $data['is_receiving'] = 1;
            $data['last_off_desc'] = 'pc手动打开';
        }

        $updateSonRes = model('MerchantsAccounts')->update( $data,[ 'id' => $id ] );

        if ( $updateSonRes ) {

            if($data['is_receiving'] == 2){
                  // 关闭
                    $str = 'off';
                    // 更新池子
                    (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');

            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }




    /**
     * @author Mr.zhou  2019/1/5 17:17 AA支付 <85·8*88`7906@qq.com>
     * @Note   修改网关
     */
    public function editReceiving()
    {
        $id = intval(input('id'));

        if (!$id) {
            return json(['status' => -1, 'msg' => '开启失败']);
        }

        return json($this->changeReceiving($id));
    }
    /**
     * 修改网关状态
     */
    public function changeReceiving($id, $is_receiving = null) {
        
        // 查询活跃时间
        $data = model('MerchantsAccounts')::with('merchantsAccountsData')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->find()->toArray();

        //判断是否禁止类型通道
        if(!(model('Channels')->isMerchantChannel($data['channel_id'],$data['merchant_id']))){
            return ['status' => 0, 'msg' => '该通道类型被禁止'];
        }

        //判断是否禁止类型通道
//        if( $data['nail_type'] == 2 && $data['channel_id'] == 12 ){
//            return json(['status' => 0, 'msg' => '该通道禁止开启网关']);
//        }

        $channelInfo = model('Channels')->where([ 'id' => $data['channel_id' ]])->find();
        if($channelInfo['sign'] == 1){
            return $this->editReceivingSign($id, $is_receiving);
        }

        if($channelInfo['sign'] == 2){
            return $this->editReceivingSignCode($id, $is_receiving);
        }

        $nowTime = time();
        if ($data['merchants_accounts_data']['active_time'] == 0 || $nowTime - $data['merchants_accounts_data']['active_time'] > 30) {
            return ['status' => -1, 'msg' => '通道在线才能开启网关哦!'];
        }

        // 判断钉钉群收款
        if ( $data['channel_id' ] == 12 && $data['nail_type' ] == 1 ){
            if ( date('Ymd',time()) == $data['merchants_accounts_data']['now_data'] ){
                $num = 30 - $data['merchants_accounts_data']['dingding_number'];
                if ( $num < 1 ){
                    return ['status' => -1, 'msg' => '当天拉取码的次数已经达到上限！请切换其他主通道继续收款'];
                }
            }
        }

        // 拼接数据
        $accountsdata['confirm_ip_status'] = 1;

        if ($is_receiving != null) {
             $accountsdata['is_receiving'] = $is_receiving;
        }
        else {
            $accountsdata['is_receiving'] = 1;
            if ($data['is_receiving'] == 1) {
                $accountsdata['is_receiving'] = 2;
            }
        }

        if ($accountsdata['is_receiving'] == 2) {
            $accountsdata['last_off_desc'] = 'pc手动关闭';
            $accountsdata['confirm_ip_status'] = 0;
            // 0 关闭轮训 1 开启
            $accountsdata['is_training'] = 0;
        }

        // 判断是否是子账号开启网关  子账号不加Redis
        if ( $data['parent_id'] > 0 ){
            // 更新
            $updateSonRes = model('MerchantsAccounts')->where(['id' => $id])->update($accountsdata);

            if ( $accountsdata['is_receiving'] == 1 ){

                $accountCallbackIPData['account_id'] = $id;
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'pc';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);

                // 推送白名单ip
                (new Api())->lowerHairGatewayIp($data['equipment_id'],$data['receipt_name'],$data['ip']);
            }

            if ($updateSonRes !== false) {

                return ['status' => 1, 'msg' => '修改成功'];
            }

            return ['status' => 0, 'msg' => '修改失败'];
        }

        $nowTime = date('Y-m-d', time());

        // 查询今日收了多少款
        $nowOrderData = model('OrderDaily')
            ->where(['date' => $nowTime, 'user_type' => 'merchant', 'money_data_id' => $data['id']])
            ->field('total_money')->find();

        // 收款上限
        if (empty($nowOrderData) && $nowOrderData['total_money'] > $data['max_money']) {
            $accountsdata['is_receiving'] = 2;
            $accountsdata['last_off_desc'] = 'pc检测收款达到上限关闭';
            $sign = 1;
            // 0 关闭轮训 1 开启
            $accountsdata['is_training'] = 0;
        }

        // 判断微聊
        if ( $accountsdata['is_receiving'] == 1 && $data['channel_id'] == 18 && $data['nail_type'] == 1 ){
            $time = time() - 30;
            $activeTime = model('MerchantsAccounts')
                ->alias('a')
                ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
                ->where('a.id','eq',$data['micro_chat_id'])
                ->where('d.active_time', '>', $time)
                ->value('d.active_time');
            if ( empty($activeTime) ){
                return ['status' => -1, 'msg' => '当前微聊绑定的副通道不在线！'];
            }
        }

        // 更新
        $updateRes = model('MerchantsAccounts')->where(['id' => $id])->update($accountsdata);

        if ($updateRes !== false) {

            $str = 'on';
            if ($accountsdata['is_receiving'] == 2) {
                // 关闭
                $str = 'off';
                // 更新池子
                (new Account())->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'],$data['id'],'off');
            }

            if( $str == 'on' ){
                $accountCallbackIPData['account_id'] = $id;
                $accountCallbackIPData['callback_ip'] = $data['ip'];
                $accountCallbackIPData['operation_ip'] = request()->ip();
                $accountCallbackIPData['operation_type'] = 'pc';
                $accountCallbackIPData['create_time'] = time();

                // 记录绑定回调IP的记录
                model('AccountCallbackIpRecord')->insert($accountCallbackIPData);

                // 推送白名单ip
                //(new Api())->lowerHairGatewayIp($data['equipment_id'],$data['receipt_name'],$data['ip']);
            }

            // 更新池子
           // (new Account())->updataMerchantPool($data['merchant_id'], $data['channel_id'],$data['id'],$str);


            // 推送网关状态
            (new Api())->lowerHairGatewayStatus($data['equipment_id'],$accountsdata['is_receiving']);

            if (isset($sign)) {
                return ['status' => -1, 'msg' => '当前通道收款达到上限'];
            }

            return ['status' => 1, 'msg' => '修改成功'];
        }

        return ['status' => 0, 'msg' => '修改失败'];
    }

    /**
     * @author Mr.zhou  2019/1/5 17:17 AA支付 <85·8*88`7906@qq.com>
     * @Note   删除收款账号
     */
    public function del()
    {
        $id = input('post.id');
       // echo 11;die;

        if (!$id) {
            return json(['status' => -1, 'msg' => '删除失败']);
        }

        // 查询是否有下级
        $printData = model('MerchantsAccounts')->where('parent_id', $id)->count('id');

        if ($printData > 0) {
            return json(['status' => -1, 'msg' => '请把下级删除干净']);
        }

        // 查询活跃时间
        $data = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->field('merchant_id,channel_id,id,unit_id')->find();
        if(!$data){
            return json(['status' => -1, 'msg' => '删除失败']);
        }

        $channelInfo = model('Channels')->where(['id'=>$data['channel_id']])->find();

        // 删除
        if($channelInfo['sign'] == 1){
            $delModel = model('MerchantsAccountsSignData');
            $bool = $delModel->delChannelData($id);
        }else{
            $delModel = model('MerchantsAccounts');
            $bool = $delModel->scopeDelMerchantsAccounts($id);
        }


        if ($bool !== false) {

            // 关闭
            (new Account())->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'],$data['id'],'off');

            // 操作日志
            addAdminLog('删除收款账号，编号：' . $id);

            return json(['status' => 1, 'msg' => '删除成功']);
        }

        return json(['status' => 0, 'msg' => $delModel->getError()]);
    }

        /**
     * @author Mr.zhou  2019/1/5 17:17 AA支付 <85·8*88`7906@qq.com>
     * @Note   禁用收款账号
     */
    public function autoOn()
    {
        $id = input('post.id');
        $auto_on = input('post.autoOn');
        $prompt = $auto_on == 0 ? "禁用收款账号" : "启用收款账号";

        if (!$id) {
            return json(['status' => -1, 'msg' => '启停失败！']);
        }

        // 查询是否有下级auto
        $printData = model('MerchantsAccounts')->where('parent_id', $id)->count('id');

        if ($printData > 0 && $auto_on) {
            return json(['status' => -1, 'msg' => '请把下级禁用干净']);
        }

        // 查询活跃时间
        $data = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->field('merchant_id,channel_id,id,unit_id')->find();
        if(!$data){
            return json(['status' => -1, 'msg' => $prompt .'失败']);
        }

        $accountsdata['auto_on'] = $auto_on;
        
        $bool = model('MerchantsAccounts')->where(['id'=>$id])->update( $accountsdata);

        // 禁用成功
        if ($bool !== false) {
            if ($auto_on == 0) {
                // 关闭网关
                $closeGateway = $this->changeReceiving($id, 2);
                if ($closeGateway['status'] != 1) {
                    return json(['status' => 0, 'msg' => $closeGateway['msg']]);
                }
                // 删除池子
                (new Account())->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'], $id, 'off');
                addAdminLog($prompt.'，编号：' . $id . ', 网关关闭: '. json_encode($closeGateway)); 
            }
            else {                
                 // 开启网关
                 $closeGateway = $this->changeReceiving($id, 1);
                 if ($closeGateway['status'] != 1) {
                     return json(['status' => 0, 'msg' => $closeGateway['msg']]);
                 }    
                // 加入池子
                (new Account())->updataMerchantPool($data['unit_id'],$data['merchant_id'], $data['channel_id'], $id, 'on');
                addAdminLog($prompt.'，编号：' . $id . ', 网关开启: '. json_encode($closeGateway)); 
            }
            // 操作日志
            return json(['status' => 1, 'msg' => $prompt .'成功']);
        }

        return json(['status' => 0, 'msg' => $delModel->getError()]);
    }

    /**
     * @author Mr.zhou  2019/1/5 18:41 AA支付 <85·8*8`87906@qq.com>
     * @Note   收款账号的成功率
     */
    public function accountSuccessRate()
    {
        $id = intval(input('id'));

        if (!$id) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        $arr['id'] = $id;
        $arr['merchant_id'] = session('merchants')['id'];

        $data = model('PayOrders')->accountSuccessRate($arr);

        return json(['status' => 1, 'msg' => $data]);
    }


    /**
     * @author Mr.zhou  2019/1/22 15:41 AA支付 <85·8*88`7906@qq.com>
     * @Note   检测收款账号（单通道测试）
     */
    public function singleChannelTestSian()
    {
        $id = intval(input('id'));

        $type = intval(input('type'));

        $money = floatval(input('money'));

        if (!$id && !$type) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        $merchantId = session('merchants')['id'];

        // 查询数据
        $data = model('MerchantsAccounts')::with('merchantsAccountsData')->where(['merchant_id' => $merchantId, 'id' => $id])->find()->toArray();

        if (empty($data)) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

 
        // 查询商户ID
        //$appid = config('base.api_demo');
        $setting = getVariable('setting',-1);
        if(isset($setting['mUser'])){
            $setting = $setting['mUser'];
        }else{
            return json(['code'=>0,'msg'=>'请指定默认测试商户（盘口）']);
        }
        //p($appid);

        $gatewayDomain = request()->domain();
        $gatewayDomain = str_replace("opms", "opgw", $gatewayDomain);
        // 类型
        $postData['pay_type'] = get_channels_type($data['channel_id']);
        $postData['appid'] = $setting['appid'];
        $postData['callback_url'] = url('gateway/index/ok');
        $postData['success_url'] = url('gateway/index/paySuccess');
        $postData['error_url'] = url('gateway/index/ok');
        $postData['out_trade_no'] = date("YmdHis") . mt_rand(10000, 99999);
        $postData['amount'] = sprintf("%.2f", $money);
        $postData['out_uid'] = '';
        $postData['version'] = 'v1.0';

        if ($type == 2) {
            $postData['amount'] = sprintf("%.2f", $money);
        }
        $sign = (new Sign())->getSign($setting['key'], $postData);

        $postData['sign'] = $sign;
        $postData['order_status'] = 3;//原生单通道测试
        $postData['receipt_name'] = $data['receipt_name'];
        $postData['merchant_id'] = $merchantId;
    
        $url = url('gateway/index/unifiedorder') . '?format=json';

        $bool = Http::sendRequest($url, $postData);
        // zhuang
        $bool = json_decode($bool['msg'], true);

        if ($bool['code'] == 200) {

            return json(['status' => 1, 'msg' => '创建成功', 'url' => $bool['url']]);
        }

        return json(['status' => -1, 'msg' => $bool['msg'].",".json_encode($postData)]);
    }


    /**
     * @author Mr.zhou  2019/1/22 15:41 AA支付 <85·8*88`7906@qq.com>
     * @Note   检测收款账号（单通道测试）
     */
    public function singleChannelTest()
    {
        $id = intval(input('id'));

        $type = intval(input('type'));

        $money = floatval(input('money'));

        if (!$id && !$type) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        $merchantId = session('merchants')['id'];

        // 查询数据
        $data = model('MerchantsAccounts')::with('merchantsAccountsData')->where(['merchant_id' => $merchantId, 'id' => $id])->find()->toArray();

        if (empty($data)) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        $nowTime = time();

        // 限制条件
        if ($data['is_receiving'] == 2 || $data['merchants_accounts_data']['active_time'] == 0 || $nowTime - $data['merchants_accounts_data']['active_time'] > 30) {
            return json(['status' => -1, 'msg' => '请开启网关']);
        }

        // 查询商户ID
        $appid = model('Merchants')->where(['id' => $data['merchant_id']])->field('mch_id,mch_key')->find();

        // 类型
        $postData['pay_type'] = get_channels_type($data['channel_id']);
        $postData['appid'] = $appid['mch_id'];
        $postData['callback_url'] = url('gateway/index/ok');
        $postData['success_url'] = url('gateway/index/ok');
        $postData['error_url'] = url('gateway/index/ok');
        $postData['out_trade_no'] = date("YmdHis") . mt_rand(10000, 99999);
        $postData['amount'] = sprintf("%.2f", $money);
        $postData['out_uid'] = '';
        $postData['version'] = 'v2.0';

        if ($type == 2) {
            $postData['amount'] = sprintf("%.2f", $money);
        }
        $sign = (new Sign())->getSign($appid['mch_key'], $postData);

        $postData['sign'] = $sign;
        $postData['order_status'] = 1;
        $postData['receipt_name'] = $data['receipt_name'];

        $url = url('gateway/index/unifiedorder') . '?format=json';

        $bool = Http::sendRequest($url, $postData);

        // zhuang
//        $bool = json_decode($bool, true);

        if ($bool['code'] == 200) {
            return json(['status' => 1, 'msg' => '创建成功', 'url' => $bool['url'],'key'=>123]);
        }

        return json(['status' => -1, 'msg' => $bool['msg'].",".json_encode($postData)]);
    }

    /**
     * @author Mr.zhou  2019/1/22 15:41 AA支付 <85·8*88`7906@qq.com>
     * @Note   子账号列表
     */
    public function sonList()
    {
        $parent_id = intval(input('parent_id'));

        // 查询数据
        $receiveRed = model('MerchantsAccounts')->where(['id' => $parent_id,'merchant_id'=>$this->merchants['id']])->value('receive_red');
        if(!$receiveRed){
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        // 查询数据
        $data = model('MerchantsAccounts')->where(['parent_id' => $parent_id])->order('id', 'desc')->paginate(10,false, ['query'=>request()->param()]);

        $view_data = [
            'data'       => $data,
            'parent_id'  => $parent_id,
            'receiveRed' => $receiveRed
        ];

        return view('receiving_account/son_list', $view_data);
    }

    /**
     * @author Mr.zhou  2019/1/22 15:41 AA支付 <85·8*88`7906@qq.com>
     * @Note   修改主账号是否领取红包 钉钉有用
     */
    public function editReceiveRed()
    {
        $parent_id = intval(input('id'));

        if (!$parent_id) {
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        // 查询数据
        $receiveRed = model('MerchantsAccounts')->where(['id' => $parent_id,'merchant_id'=>$this->merchants['id']])->value('receive_red');
        if(!$receiveRed){
            return json(['status' => -1, 'msg' => '异常操作']);
        }

        $data['receive_red'] = 1;

        if ( $receiveRed == 1 ){
            $data['receive_red'] = 2;
        }

        // 更新
        $updateRes = model('MerchantsAccounts')->where(['id' => $parent_id])->update($data);

        if ($updateRes !== false) {

            return json(['status' => 1, 'msg' => '修改成功']);
        }

        return json(['status' => 0, 'msg' => '修改失败']);
    }

    /**
     * @author Mr.zhou  2019/1/22 15:41 AA支付 <85·8*88`7906@qq.com>
     * @Note   回调ip记录
     */
    public function ipList()
    {
        $id = intval(input('id'));

        // 查询数据
        $data = model('AccountCallbackIpRecord')->where(['account_id' => $id])->order('id desc')->paginate(10,false, ['query'=>request()->param()]);

        $view_data = [
            'data'       => $data,
        ];

        return view('receiving_account/ip_list', $view_data);
    }


    /** 修改轮训状态
     * @author xi 2019/3/22 19:44
     * @Note
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function training(){
        $postData = input('post.');
        if(empty($postData)){
            return json(['code'=>0,'msg'=>'参数错误']);
        }

        $type = isset($postData['type']) ? $postData['type'] : 'common';//common公共轮训池 self 码商个人池

        //查找通道信息
        $accountInfo = model('MerchantsAccounts')->where(['id'=>$postData['account_id'],'merchant_id'=>$this->merchants['id']])->find();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'没有找到通道信息']);
        }

        $is_training = $accountInfo['is_training'] == 1 ? 0 : 1;

        $msg = $accountInfo['is_training'] == 1 ? '关闭轮训成功' : '开启轮训成功';

        if($is_training == 1){
            if( !($accountInfo['is_receiving'] == 1) ){
                return json(['code'=>0,'msg'=>'请先开启网关']);
            }
        }

        //修改轮训状态
        $res = model('MerchantsAccounts')->where(['id'=>$postData['account_id']])->update(['is_training'=>$is_training]);
        if($res){
            Log::write("updateMerchantPool...".json_encode($accountInfo), "alert");
	        if($is_training==1){
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'on',$type);
            }else{
                // 更新池子
                (new Account())->updataMerchantPool($accountInfo['unit_id'],$accountInfo['merchant_id'], $accountInfo['channel_id'],$accountInfo['id'],'off');
            }
            return json(['code'=>1,'msg'=>$msg]);
        }
        return json(['code'=>0,'msg'=>'fail']);

    }

    /** 上传二维码
     * @author xi 2019/4/18 17:14
     * @Note
     */
    public function uploadCode(){
        // 获取表单上传文件
        $files = request()->file('image');
        $accountId = input('account_id');
        $return = [];

        $setting = getVariable('setting',$this->merchants['unit_id']);

        $is = model('MerchantsAccounts')->where(['id'=>$accountId,'merchant_id'=>$this->merchants['id']])->count();
        if(!$is){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        if(isset($setting['uploadTpye']) && $setting['uploadTpye'] == 1){
            //获取模块名称
            $model = strtolower(request()->module());
            //获取登录id
            $userId = $this->merchants;
            $model = $model.'_'.$accountId;
            foreach ($files as $k => $file) {

                //获取本地上传文件路径
                $filePath = $file->getInfo()['tmp_name'];

                //七牛云上传
                $result = (new Qiniu())->qiniuUpload($filePath,$model,$userId);
                $filePath = '';
                if($result['code'] == 1){
                    //上传成功
                    $thisname = substr($file->getInfo()['name'], 0, -4);
                    //p($thisname);
                    //$info->getInfo()['name']  上传的图片名称
                    $idata['account_id'] = $accountId;
                    $idata['img'] = $result['data'];
                    // 成功上传后 获取上传信息
                    $returnData[$k]['id'] = model('MerchantsAccountsSolidCode')->insertGetId($idata);
                    $returnData[$k]['money'] = is_numeric($thisname) ? (float)$thisname : 0;//返回上传的图片的 名称 （去掉后缀）
                    $returnData[$k]['img'] = $result['data'];

                    // 输出 42a79759f284b767dfcb2a0197904287.jpg
                    //echo $info->getFilename();
                    $idata = [];
                    $thisname = '';
                    $thisId = '';
                    $return = ['code' => 1, 'data' => $returnData];
                }else{
                    // 上传失败获取错误信息
                    $return = ['code' => 0, 'msg' => $result['data']];
                }
            }
        } else if( isset($setting['uploadTpye']) && $setting['uploadTpye'] == 2 ){
            //获取模块名称
            $model = strtolower(request()->module());
            //获取登录id
            $userId = $this->merchants;
            $model = $model.'_'.$accountId;
            foreach ($files as $k => $file) {

                //获取本地上传文件路径
                $filePath = $file->getInfo();

                //阿里云上传
                $result = (new AlipayOss())->oss_uploadImage($filePath,$model,$userId);
                $filePath = '';
                if($result['code'] == 1){
                    //上传成功
                    $thisname = substr($file->getInfo()['name'], 0, -4);
                    //p($thisname);
                    //$info->getInfo()['name']  上传的图片名称
                    $idata['account_id'] = $accountId;
                    $idata['img'] = $result['data'];
                    // 成功上传后 获取上传信息
                    $returnData[$k]['id'] = model('MerchantsAccountsSolidCode')->insertGetId($idata);
                    $returnData[$k]['money'] = is_numeric($thisname) ? (float)$thisname : 0;//返回上传的图片的 名称 （去掉后缀）
                    $returnData[$k]['img'] = $result['data'];

                    // 输出 42a79759f284b767dfcb2a0197904287.jpg
                    //echo $info->getFilename();
                    $idata = [];
                    $thisname = '';
                    $thisId = '';
                    $return = ['code' => 1, 'data' => $returnData];
                }else{
                    // 上传失败获取错误信息
                    $return = ['code' => 0, 'msg' => $result['data']];
                }
            }
        } else {
            $path = 'account_qrcode/' . $accountId . '/';
            foreach ($files as $k => $file) {
                // p($file->info->name);
                // 移动到框架应用根目录/public/uploads/ 目录下
                $info = $file->validate(['size' => 500000, 'ext' => 'jpg,png'])->move(ROOT_PATH . 'public' . DS . 'uploads' . DS . $path);
                if ($info) {

                    $thisname = substr($info->getInfo()['name'], 0, -4);
                    //p($thisname);
                    //$info->getInfo()['name']  上传的图片名称
                    $idata['account_id'] = $accountId;
                    $idata['img'] = '/uploads/'.$path . $info->getSaveName();
                    // 成功上传后 获取上传信息
                    $returnData[$k]['id'] = model('MerchantsAccountsSolidCode')->insertGetId($idata);
                    $returnData[$k]['money'] = is_numeric($thisname) ? (float)$thisname : 0;//返回上传的图片的 名称 （去掉后缀）
                    $returnData[$k]['img'] = '/uploads/'.$path . $info->getSaveName();

                    // 输出 42a79759f284b767dfcb2a0197904287.jpg
                    //echo $info->getFilename();
                    $idata = [];
                    $thisname = '';
                    $thisId = '';
                    $return = ['code' => 1, 'data' => $returnData];
                } else {
                    // 上传失败获取错误信息
                    $return = ['code' => 0, 'msg' => $file->getError()];
                }
            }
        }
        // 识别二维码
        if ($return['code'] == 1) {
            $url = request()->domain().$return['data'][0]['img'];
            $decodeData = [
                'data' => $url
            ];
            ini_set('memory_limit', '640m');
            include_once(ROOT_PATH.'extend/lib/qr-code-reader/lib/QrReader.php');
            $qrcode = new \Zxing\QrReader(ROOT_PATH.'public'.$return['data'][0]['img']);
            $return['data'][0]['rawData'] = $qrcode->text();
            // // 调用草料二维码识别二维码信息
            // $decodeReturn = Http::sendRequest("https://cli.im/Api/Browser/deqr", $decodeData);
            // if ($decodeReturn['ret']) {
            //     $respMsg = json_decode($decodeReturn['msg'], true);
            //     $return['data'][0]['rawData'] = $respMsg['data']['RawData'];
            // }
            // else {
            //     $return['code'] = 0;
            //     $return['data'][0]['msg'] = "Error QR Code.";
            // }
            $return['data'][0]['fullUrl'] = $url;
        }
        return json($return);
    }

    /** 二维码列表
     * @author xi 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function addCode(){
        $postData = input('get.');

        if(empty($postData)){
            return json(['code'=>0,'msg'=>'参数错误']);
        }

        $is = model('MerchantsAccounts')->where(['id'=>$postData['id'],'merchant_id'=>$this->merchants['id']])->count();
        if(!$is){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $is_true = model('MerchantsAccountsSolidCode')->where(['account_id' => $postData['id'], 'is_default' => 1])->find();

        if ($is_true) {
            $is_true = 1;
        }

        $bankData = model('MerchantsAccountsSolidCode')->where(['account_id' => $postData['id']])->field('bank_desc')->select();

        $bank = bankCardTreasure();

        if ( !empty($bankData) ){
            foreach ($bank as $key => $value){
                foreach ($bankData as  $val){
                    if ( $value ==  $val['bank_desc']){
                        unset($bank[$key]);
                    }
                }
            }

            if ( count($bank) < 1 ){
                $bank['中国银行'] = 'BOC';
            }
        }

        $view_data = [
            'is_default' => $is_true ? 1 : 0,
            'bankData' => $bank,
        ];

        if ( $postData['channel_id'] == 42 ){
            return view('receiving_account/addCodeTwo', $view_data);
        } else {
            return view('receiving_account/addCode', $view_data);
        }
    }

    /** 修改二维码金额，以及解析url
     * @author xi 2019/4/19 18:38
     * @Note
     * @return bool|\think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function updateCodeUrl() {
        $postData = input('post.');

        if(empty($postData) || empty($postData['code_url'])){
            return json(['code'=>0,'msg'=>'参数错误']);
        }
        $accountInfo = model('MerchantsAccounts')->where(['id'=>$postData['account_id'],'merchant_id'=>$this->merchants['id']])->find();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $issetdata = ['switch'=>1,'qrcode'=>$postData['code_url'],'money'=>$postData['money'], 'channel_id'=>$postData['exchannel']];
        //查找是否存在主二维码
        if($postData['money']=='NO'){
            if ( $accountInfo['channel_id'] == 85 ){
                return json(['code'=>0,'msg'=>'改模式不存在通用码！']);
            }
            if ($accountInfo['channel_id'] == 78){
                $issetdata['is_default'] = 1;
                $issetdata['money'] = 0;
            } else {
                $is_de = model('MerchantsAccountsSolidCode')->where(['account_id'=>$postData['account_id'],'is_default'=>1])->find();
                if($is_de && $accountInfo['channel_id'] != 42 ){
                    return json(['code'=>0,'msg'=>'无金额二维码只能上传一个']);
                }
                $issetdata['is_default'] = 1;
                $issetdata['money'] = 0;
            }
        }else{
            if ($accountInfo['channel_id'] == 78){
                $issetdata['is_default'] = 1;
                $issetdata['money'] = 0;
            } else {
                if($postData['money']<=0 || $accountInfo['channel_id']==16 || $accountInfo['channel_id']==13) return false;
            }
        }

        // 过期时间 15天有效
        if ( $accountInfo['channel_id'] == 85 ){
            $issetdata['expiration_date'] = strtotime("+15 day");
        }

        //查找是否存在相同金额的二维码
        if(!is_numeric($postData['money']) && $postData['money'] !='NO' && $accountInfo['channel_id'] != 85) {
            $is_true = model('MerchantsAccountsSolidCode')->where(['account_id' => $postData['account_id'], 'money' => $postData['money']])->find();
            if ($is_true) {
                return false;
            }

        }

        // 区分银行卡转银行卡
        if( isset($postData['channel_id']) && $postData['channel_id'] == 42  ){
            $issetdata['surname'] = $postData['surname'];
            $issetdata['bank_code'] = $postData['bank_number'];
            $issetdata['bank_desc'] = $postData['bank_desc'];

            if ( strlen($issetdata['bank_code']) != 4 ){
                return false;
            }

            // 一个银卡只能有一张
            $is_xxxx =  model('MerchantsAccountsSolidCode')->where(['account_id'=>$postData['account_id'],'bank_desc'=>$issetdata['bank_desc']])->find();
            if ( $is_xxxx ){
                return json(['code'=>0,'msg'=>'银行卡二维码只能有一张']);
            }
        }

        if (empty($postData['code_id'])) {
            $issetdata['account_id'] = $postData['account_id'];
            model('MerchantsAccountsSolidCode')->insert($issetdata);
        }
        else {
            //修改二维码参数
            model('MerchantsAccountsSolidCode')->update($issetdata,['id'=> $postData['code_id'],'account_id' => $postData['account_id']]);
        }

        return json([
            'code' => 1,
            'msg' => 'success'
        ]);
    }


    /**
     * @author xi
     * @Note   管理账号二维码列表
     */
    public function codeList()
    {
        $accountId = intval(input('id'));
        $channelId = intval(input('channel_id'));

        $is = model('MerchantsAccounts')->where(['id'=>$accountId,'merchant_id'=>$this->merchants['id']])->count();
        if(!$is){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        //删除未正确设置的二维码信息
        $delData = model('MerchantsAccountsSolidCode')->where(['money'=>0,'is_default'=>0])->whereOr(['switch'=>0])->whereOr(['qrcode'=>NULL])->select();
        //p($delData);
        if(!empty($delData)) {
            foreach ($delData as $k => $v) {
                model('MerchantsAccountsSolidCode')->delChannelData($v['id']);
                @unlink(ROOT_PATH.'public/uploads/'.$v['img']);
            }
        }

        // 查询数据
        $data = model('MerchantsAccountsSolidCode')->where(['account_id' => $accountId,'switch'=>1])->order('is_default', 'desc')->paginate(10,false, ['query'=>request()->param()]);

        foreach($data as $k=>$v){
            if(strpos($v['img'],'uploads/') === false){
                if( strpos($v['img'],'http://') === false ){
                    $data[$k]['img'] = '/uploads/'.$v['img'];
                }
            }
        }

        $where['merchant_id'] = session('merchants')['id'];
        $where['id'] = $accountId;

        $alipayUserId = model('MerchantsAccounts')->where($where)->value('alipay_user_id');

        $view_data = [
            'data'       => $data,
            'channelId'  =>$channelId,
            'alipayUserId' =>$alipayUserId
        ];

        if ( $channelId == 42 ){
            return view('receiving_account/codeListTwo', $view_data);
        } else {
            return view('receiving_account/codeList', $view_data);
        }

    }

    /** 删除二维码
     * @author xi 2019/4/19 19:08
     * @Note
     * @return \think\response\Json
     */
    public function delCode(){
        $id = intval(input('id'));
        //查找二维码信息
        $accountId = model('MerchantsAccountsSolidCode')->where(['id'=>$id])->value('account_id');
        $is = model('MerchantsAccounts')->where(['id'=>$accountId,'merchant_id'=>$this->merchants['id']])->count();
        if(!$is){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }
        $res = model('MerchantsAccountsSolidCode')->delChannelData($id);
        if($res){
            return json(['code'=>1,'msg'=>'success']);
        }
        return json(['code'=>1,'msg'=>'fail']);
    }

    /** 店员通列表
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function shopAssistantList(){
        $merchant_id = session('merchants')['id'];
        // 接收参数
        $seach_name = input('seach_name');

        $where['merchant_id'] = $merchant_id;
        $where['type'] = 2;
        // 添加筛选条件
        if ($seach_name != '') {
            $where['nick'] = $seach_name;
        }

        $data = model('ShopAssistant')->where($where)->order('id desc')->paginate(10,false, ['query'=>request()->param()]);

        return view('receiving_account/shop_assistant', ['data'=>$data]);
    }

    /** 添加店员通
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function addShopAssistant(){
        if (request()->isPost()) {
            $data = input('post.');

            if (!$data['nick'] || !$data['type'] || !isset($data['receipt_confirmation']) || !$data['username'] || !$data['password'] ){
                return json(['status' => -1, 'msg' => '异常操作1']);
            }

            $data['password'] = trim($data['password']);
            $data['username'] = trim($data['username']);

            if ( empty($data['password']) ){
                return json(['status' => -1, 'msg' => '密码不能为空！']);
            }

            if ( empty($data['username']) ){
                return json(['status' => -1, 'msg' => '手机设备keyID不能为空！']);
            }

            $data['merchant_id'] = session('merchants')['id'];

            $findBool = model('ShopAssistant')->where(['username'=>$data['username']])->find();
            if ( $findBool ){
                return json(['status' => -1, 'msg' => '此手机设备keyID已存在']);
            }

            $data['create_time'] = time();
            $data['type'] = 2;

            $bool = model('ShopAssistant')->insert($data);

            if ( $bool ){
                return json(['status' => 1, 'msg' => '添加成功']);
            }

            return json(['status' => -1, 'msg' => '添加失败']);
        }
        return json(['status' => -1, 'msg' => '异常操作']);
    }

    /** 删除店员通
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function delShopAssistant(){
        $id = input('post.id');

        if (!$id) {
            return json(['status' => -1, 'msg' => '删除失败']);
        }

        $data = model('ShopAssistant')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->field('type')->find();

        if ( $data['type'] == 1 ){
            // 店长
            $accountData = model('MerchantsAccounts')->where('shop_assistant_id',$id)->field('merchant_id,id,channel_id')->find();

            if ( !empty($accountData) ){
                // 更新池子
                (new Account())->updataMerchantPool($accountData['unit_id'],$accountData['merchant_id'], $accountData['channel_id'],$accountData['id'],'off');
            }

        } else {
            // 店员
            $shopData = model('ShopAssistant')->where(['bind_id'=>$id])->field('id')->select();

            $shopDataStr = [];
            foreach ($shopData as $k=>$v){
                $shopDataStr[$k] = $v['id'];
            }

            // 判断
            if ( !empty($shopDataStr) ){
                $accountData = model('MerchantsAccounts')->where('shop_assistant_id','in',$shopDataStr)->field('merchant_id,id,channel_id,unit_id')->select();

                if ( !empty($accountData) ){
                    foreach ( $accountData as $v ){
                        // 更新池子
                        (new Account())->updataMerchantPool($v['unit_id'],$v['merchant_id'], $v['channel_id'],$v['id'],'off');
                    }

                }
            }
        }

        // 删除
        $bool = model('ShopAssistant')::destroy($id);

        if ( $bool < 1  ){
            return json(['status' => 0, 'msg' => '删除失败']);
        }
        return json(['status' => 1, 'msg' => '删除成功']);
    }

    /** 修改店员通
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function editShopAssistant(){
        $data = input('post.');

        if ( !isset($data['id']) || !isset($data['nick']) || !isset($data['password']) ){
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $merchant_id= session('merchants')['id'];

        $password = trim($data['password']);

        $nick = model('ShopAssistant')->where('id',$data['id'])->where('merchant_id',$merchant_id)->value('nick');

        if ( $nick != $data['nick'] ){
            $findBool = model('ShopAssistant')->where('nick',$data['nick'])->where('merchant_id',$merchant_id)->find();

            if ( $findBool ){
                return json(['status' => -1, 'msg' => '此昵称已存在']);
            }
        }

        $upData['nick'] = $data['nick'];

        if ( !empty($password) ){
            $upData['password'] = $password;
        }

        $bool = model('ShopAssistant')->where('id',$data['id'])->where('merchant_id',$merchant_id)->update($upData);

        if ( $bool ){
            return json(['status' => 1, 'msg' => '修改成功']);
        }
        return json(['status' => 1, 'msg' => '修改失败']);
    }

    /** 店员通绑定通道列表
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function bindAccountList(){
        $id = intval(input('get.id'));

        if ( !$id  ){
            return json(['status' => -1, 'msg' => '操作异常']);
        }
        $merchant_id= session('merchants')['id'];
        $where['merchant_id'] = $merchant_id;
        $where['channel_id'] = 15;

        $data = model('MerchantsAccounts')->where($where)->where('shop_assistant_id',0)->whereOr('shop_assistant_id',$id)->paginate(10,false, ['query'=>request()->param()]);

        return view('receiving_account/accountList', ['data'=>$data,'id'=>$id]);
    }

    /** 店员绑定店长列表
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function bindShopManagerList(){
        $id = intval(input('get.id'));

        if ( !$id  ){
            return json(['status' => -1, 'msg' => '操作异常']);
        }
        $merchant_id= session('merchants')['id'];
        // $where['bind_id'] = 0;
        $where['type'] = 1;
        $where['merchant_id'] = $merchant_id;
        $data = model('ShopAssistant')->where($where)->where('bind_id',0)->whereOr('bind_id',$id)->paginate(10,false, ['query'=>request()->param()]);

        return view('receiving_account/shopownerList', ['data'=>$data,'id'=>$id]);
    }

    /** 店员绑定店长
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function bindShopManager(){
        $data = input('post.');

        if ( !isset($data['z_id']) || !isset($data['y_id'])  && empty($data['y_id']) ){
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $merchant_id= session('merchants')['id'];
        $where['merchant_id'] = $merchant_id;
        $where['id'] = $data['z_id'];

        $bool = model('ShopAssistant')->where($where)->value('bind_id');

        if ( $bool ){
            return json(['status' => -1, 'msg' => '已绑定，不需要重新绑定']);
        }

        $res = model('ShopAssistant')->where($where)->update(['bind_id'=>$data['y_id']]);

        if ( $res ){
            return json(['status' => 1, 'msg' => '绑定成功']);
        }
        return json(['status' => -1, 'msg' => '绑定失败']);
    }

    /** 店员解除绑定店长
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function relieveShopManager(){
        $data = input('post.');

        if ( !isset($data['z_id']) || !isset($data['y_id'])  && empty($data['y_id']) ){
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $merchant_id= session('merchants')['id'];
        $where['merchant_id'] = $merchant_id;
        $where['id'] = $data['z_id'];

        $bool = model('ShopAssistant')->where($where)->value('bind_id');

        if ( $bool != $data['y_id'] ){
            return json(['status' => -1, 'msg' => '非法操作']);
        }

        $res = model('ShopAssistant')->where($where)->update(['bind_id'=>0]);

        if ( $res ){
            return json(['status' => 1, 'msg' => '绑定成功']);
        }
        return json(['status' => -1, 'msg' => '绑定失败']);
    }

    /** 是否软件收款开关
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function editSoftware(){
        $id = intval(input('id'));

        if (!$id) {
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $merchant_id= session('merchants')['id'];

        $where['id'] = $id;
        $where['merchant_id'] = $merchant_id;
        $where['type'] = 2;

        // 查询活跃时间
        $data = model('ShopAssistant')->where($where)->field('receipt_confirmation')->find();

        if ( empty($data) ) {
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $str = 0;
        if ( $data['receipt_confirmation'] == 0 ){
            $str = 1;
        }

        $res = model('ShopAssistant')->where($where)->update(['receipt_confirmation'=>$str]);

        if ( $res ){
            return json(['status' => 1, 'msg' => '操作成功']);
        }
        return json(['status' => -1, 'msg' => '操作失败']);
    }

    /** 获取订单列表URL
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function getOrderListUrl(){
        $type = input('get.type',0);

        $url = url("member/ShopAssistant/index",['type'=>$type]);

        return view('receiving_account/qrcode', ['url'=>$url,'type'=>$type]);
    }

    /** 绑定关系确认
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function bindingRelationship(){

        $id = intval(input('id'));

        if (!$id) {
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $merchant_id= session('merchants')['id'];

        $where['id'] = $id;
        $where['merchant_id'] = $merchant_id;

        $upData['shop_assistant_type'] = 1;

        // 更新
        $res = model('MerchantsAccounts')->where($where)->update($upData);

        if ( $res ){
            return json(['status' => 1, 'msg' => '确认绑定成功']);
        }
        return json(['status' => -1, 'msg' => '操作失败']);
    }

    /**
     * 副通道列表
     */
    public function subchannelList(){
        $merchant_id= session('merchants')['id'];

        $channel_id= intval(input('channel_id'));

        if ($channel_id != 12 && $channel_id != 18) {
            return json(['status' => -1, 'msg' => '操作异常']);
        }

        $where['merchant_id'] = $merchant_id;

        $where['nail_type'] = 2;
        $where['channel_id'] = $channel_id;

        // 更新
        $data = model('MerchantsAccounts')->where($where)->paginate(10,false, ['query'=>request()->param()]);

        if ( !empty($data) ){
            foreach ($data as $k => $v){
                // 活跃时间
                if( $v['merchants_accounts_data']['active_time'] == 0 ){
                    $data[$k]['active_time'] = 50;
                } else {
                    $data[$k]['active_time'] = time() - $v['merchants_accounts_data']['active_time'];
                }
            }
        }

        return view('receiving_account/subchannelList', ['data'=>$data,'channel_id'=>$channel_id]);
    }

    /**
     * 支付宝搜索码通道列表
     */
    public function searchList(){
        $merchant_id= session('merchants')['id'];

        $where['merchant_id'] = $merchant_id;

        $where['nail_type'] = 2;
        $where['channel_id'] = 88888888;

        // 更新
        $data = model('MerchantsAccounts')->where($where)->paginate(10,false, ['query'=>request()->param()]);

        if ( !empty($data) ){
            foreach ($data as $k => $v){
                // 活跃时间
                if( $v['merchants_accounts_data']['active_time'] == 0 ){
                    $data[$k]['active_time'] = 50;
                } else {
                    $data[$k]['active_time'] = time() - $v['merchants_accounts_data']['active_time'];
                }
            }
        }

        return view('receiving_account/searchList', ['data'=>$data]);
    }

    /**
     * post 请求的落地页
     */
    function receive(){
        $data['url'] = input('url');
        $data['key'] = input('key');

        return view('receiving_account/receive', ['data'=>$data]);
    }

    /**
     * 搜索码
     */
    function authorization(){
        $id = intval(input('id'));

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->count();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $authorization = model('MerchantsAccountsData')->where('merchant_account_id',$id)->field('authorization,status')->find();

        $data['id'] = $id;
        $data['authorization'] = $authorization['authorization'];
        $data['status'] = $authorization['status'];

        return view('receiving_account/authorization', ['data'=>$data]);
    }

    /**
     * 切换搜索码
     */
    function editAuthorization(){
        $id = intval(input('id'));

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->count();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $orderSn = make_authorization();

        $bool = model('MerchantsAccountsData')->where('merchant_account_id',$id)->update(['authorization'=>$orderSn,'status'=>1,'create_ime'=>time()]);
        if ( $bool !== false ){
            return json(['status' => 1, 'msg' => '切换成功']);
        }
        return json(['status' => -1, 'msg' => '操作失败']);
    }

    /**
     * 禁用搜索码
     */
    function delAuthorization(){
        $id = intval(input('id'));

        $accountInfo = model('MerchantsAccounts')->where(['id'=>$id,'merchant_id'=>$this->merchants['id']])->count();
        if(!$accountInfo){
            return json(['code'=>0,'msg'=>'找不到通道信息']);
        }

        $number = model('MerchantsAccountsData')->where('merchant_account_id',$id)->value('status');

        $status = 1;

        if ( $number == 1 ){
            $status = 2;
        }

        $bool = model('MerchantsAccountsData')->where('merchant_account_id',$id)->update(['status'=>$status,]);

        if ( $bool !== false ){
            return json(['status' => 1, 'msg' => '修改成功']);
        }
        return json(['status' => -1, 'msg' => '操作失败']);
    }


    /** 修改浮动状态
     * @author xi 2019/6/12 15:57
     * @Note
     * @return \think\response\Json
     */
    public function floatStatus(){
        exit;
        $id = intval(input('id'));
        $status = input('status');
        $status = $status==0?1:0;

        //p($status);

        $res = model('Channels')->where(['id'=>$id])->cache('sqlChannelsList')->update(['is_float'=>$status]);
        if($res){
            return json(['code' => 1, 'msg' => '修改成功']);
        }
        return json(['code' => 0, 'msg' => '修改失败']);
    }

    /** pid
     * @author zhou 2019/6/12 15:57
     * @Note
     * @return \think\response\Json
     */
    public function pid(){
        $id = intval(input('id'));

        $where['merchant_id'] = session('merchants')['id'];
        $where['id'] = $id;

        $alipayUserId = model('MerchantsAccounts')->where($where)->value('alipay_user_id');

        $data['status'] = 1;
        $data['id'] = $id;
        $data['alipay_user_id'] = $alipayUserId;

        if ( empty($alipayUserId) ){
            $data['status'] = 0;
        }

        $url = url("gateway/pay/pid");

        return view('receiving_account/pid', ['data'=>$data,'url'=>$url]);
    }

    /** 绑定pid
     * @author zhou 2019/6/12 15:57
     * @Note
     * @return \think\response\Json
     */
    public function addPid(){
        $id = intval(input('id'));
        $alipayUserId = intval(input('alipay_user_id'));

//        if ( empty($alipayUserId) ){
//            return json(['code' => 0, 'msg' => '修改失败']);
//        }

        $where['merchant_id'] = session('merchants')['id'];
        $where['id'] = $id;

        if ( empty($alipayUserId) ){
            $alipayUserId = '';
        }

        $bool = model('MerchantsAccounts')->where($where)->update(['alipay_user_id'=>$alipayUserId]);

        if ( $bool === false ){
            return json(['code' => 0, 'msg' => '修改失败']);
        }

        return json(['code' => 1, 'msg' => '修改成功']);
    }

}
