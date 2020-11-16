<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 上传通用固码根据短信（三方固码）回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class SolidCodeSMS extends SocketBase
{
    /**
     *
     * 固码短信上载订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadZjBankOrder($passData, $client_id,$signxx)
    {
        print_r($passData);
        $moneyStr = $passData['money'];
        $money = str_replace(",", '', $moneyStr);
        // $money = str_replace("￥", '', $passData['money']);
         $money = sprintf("%.2f",$money);  // 金额
        $bank_cart = $passData['bank_cart']; // 银行卡卡号
        $bank_name = $passData['bank_name']; // 银行名称
        $pay_time = $passData['pay_time'];   // 支付时间
        $sign = $passData['sign'];           // 签名
        $merchant_id = $passData['merchant_id'];    // 码商ID
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 农信类型
        $bankSmsType = isset($passData['bankSmsType'])?$passData['bankSmsType']:'';

        // 类型
        switch ($bankSmsType) {
            case '0':
                $bankSmsChannelId = 25;
                $bankSmsChannelSign = 'ZheJiangNongxin';
                break;
            case '1':
                $bankSmsChannelId = 33;
                $bankSmsChannelSign = 'bankCodeAlipay';
                break;
            case '2':
                $bankSmsChannelId = 34;
                $bankSmsChannelSign = 'bankCodeWechat';
                break;
            case '10':
                $bankSmsChannelId = 47;
                $bankSmsChannelSign = 'FeiCode';
                break;
            default:
                $bankSmsChannelId = 37;
                $bankSmsChannelSign = 'NuomiAlipay';
                break;
        }

        $type = 'ZJbanknotifyurl';

        // 类型
        switch ($signxx) {
            case '1':
                $type = 'ZJbanknotifyurl';
                break;
            case '2':
                $type = 'nuomiIdnotifyurl';
                break;
            case '3':
                $type = 'sm_notifyurl1';
                break;
        }



        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get($bankSmsChannelSign.$bank_cart);

        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $noOrderData['channel_id'] = $bankSmsChannelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '设备ID不一致';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查找通道
        $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id,'channel_id' => $bankSmsChannelId, 'receipt_name' => $bank_cart])->field('id,channel_id,equipment_id,ip,bank_rate')->find();

        if (empty($bool)) {
            // 插入记录
            $noOrderData['channel_id'] = $bankSmsChannelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '该浙江农信的通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 404,
                'msg'  => '该浙江农信的通道不存在'
            )));
        }

        $serverSign = md5($bank_cart . $bank_name . $moneyStr . $config_id);

        // 验证签名
        if ($serverSign != $sign) {
            // 插入记录
            $noOrderData['channel_id'] = $bankSmsChannelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '签名失败'.'app:'.$bank_name.'----'.$phoneId.'服务端:'.$bool['bank_name'].'----'.$config_id;

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 403,
                'msg'  => '签名失败'
            )));
        }

        // 判断IP白名单
        if ( $bool['ip'] != $ip ) {
            $resArr = array(
                'type'        => $type,
                'code'        => 110,
                'messageuuid' => $messageuuid,
                'msg'         => '你完了'
            );

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此ip'.$ip.'不是通道的白名单';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断设备ID是否一致
        if (  $bool['equipment_id'] != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '设备ID不一致'
            );

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '浙江农信手机设备ID不一致';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断当前的手机设备是否跟服务端保存链接状态
        $clientIdArr= Gateway::getClientIdByUid($bool['equipment_id']);

        // 判断是否链接中
        if( empty($clientIdArr) ){

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '浙江农信手机设备'.$bool['equipment_id'].'没跟服务端链接中';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         =>  '手机设备'.$bool['equipment_id'].'没跟服务端链接中',
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));

        }

        $xmoney = $money;
        if(isset($bool['bank_rate']) && $bool['bank_rate']>0){
            $xmoney = $money/(1-floatval($bool['bank_rate'])/100);
            $xmoney = round($xmoney,2);
        }


        // 查订单
        $find_order = model('PayOrders')
            ->where(['merchant_account_id' => $bool['id'],'merchant_id' => $merchant_id, 'status' => 2, 'money' => $xmoney])
            ->order('id desc')
            ->field('id,deadline_time,order_no')->find();

        // 判断是否有此订单
        if (empty($find_order)) {

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此浙江农信订单不存在'.model('PayOrders')->getLastSql();

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此订单不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['mark'] = '浙江农信此订单['.$find_order['order_no'].']已超时';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此订单不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }


        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';


        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['id' => $find_order['id']])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($bool['id']);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => '更新成功'
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}