<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 支付宝转银行卡回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class AlipayToBank extends SocketBase
{
    /**
     *
     * 银行卡上载订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadBankOrder($passData, $client_id,$signType)
    {

//        print_r($passData);
        $moneyStr = isset($passData['money'])?$passData['money']:'';
        $bank_cart = $passData['bank_cart']; // 银行卡卡号
        $bank_name = $passData['bank_name']; // 银行名称
        $bank_desc = $passData['bank_desc'];    // 银行代号
        $pay_time = $passData['pay_time'];   // 支付时间
        if (array_key_exists('msg_body', $passData)) {
            $msg_body = $passData['msg_body'];
        }
        else {
            $msg_body = '';
        }
        $sign = $passData['sign'];           // 签名
        $merchant_id = $passData['merchant_id'];    // 码商ID
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        $merchant =  model('Merchants')->where(['id' => $merchant_id])->field('*')->find();

        if ( $signType == 1 ){
            $type = 'banknotifyurl';
            $channelId = 4;
            // 拿存登录绑定的Redis设备ID
            $config_id = self::$ReDB->get('bank'.$bank_cart);
        } else {
            $channelId = 51;
            $type = 'banknotifyurl_2';
            // 拿存登录绑定的Redis设备ID
            $config_id = self::$ReDB->get('CopyToBank'.$bank_cart);
        }

//        // 判断传参
//        if (  $phoneId == 0 || $config_id != $phoneId ){
//            $resArr = array(
//                'type'        => $type,
//                'code'        => 40004,
//                'messageuuid' => $messageuuid,
//                'msg'         => '知道小猪佩奇吗？'
//            );
//
//            // 插入记录
//            $noOrderData['channel_id'] = $channelId;
//            $noOrderData['merchant_id'] = $merchant_id;
//            $noOrderData['unit_id'] = $merchant['unit_id'];
//            $noOrderData['user_id'] = 0;
//            $noOrderData['merchant_account_id'] = 0;
//            $noOrderData['money'] = $moneyStr;
//            $noOrderData['order_no'] = $bank_cart;
//            $noOrderData['callback_source'] = 'mobile';
//            $noOrderData['callback_ip'] = $ip;
//            $noOrderData['create_time'] = time();
//            $noOrderData['msg_body'] = json_encode($passData);
//            $noOrderData['mark'] = '设备ID不一致.'.$config_id . ' != ' . $phoneId;
//
//            // 无匹配订单
//            model('PayNomatchOrders')->insert($noOrderData);
//
//            return Gateway::sendToClient($client_id, json_encode($resArr));
//        }

        // 查找通道
        $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id,'channel_id' => $channelId, 'receipt_name' => $bank_cart])->field('id,channel_id,bank_name,equipment_id,ip, bank_desc')->find();

        if (empty($bool)) {
            // 插入记录
            $noOrderData['channel_id'] = $channelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $moneyStr;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '该银行卡的通道不存在:【'.$bank_cart.'】';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 40005,
                'msg'  => '该银行卡的通道不存在['.$bank_cart.']'
            )));
        }

        // 更新卡内余额
        $balance = isset($passData['balance'])?$passData['balance']:'';
        if (!empty($balance)) {
            model('MerchantsAccounts')->where(['receipt_name' => $bank_cart,'merchant_id' => $merchant_id, 'channel_id' => $channelId])->update(['balance' => $balance, 'update_time' => time()]);
        }

        if (empty($moneyStr)) {
            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 200,
                'messageuuid' => $messageuuid,
                'msg'  => '更新卡内余额：' . $balance
            )));
        }
        $money = str_replace(",", '', $moneyStr);
        // $money = str_replace("￥", '', $passData['money']);
        // $money = sprintf("%.2f",$money);  // 金额
        $money = sprintf("%.2f",$money);
        if (round($money, 2) === 0) {
            return;
        }

        if( empty($money) || ($money*100) == 0 ){
            return;
        }
        if ($bool['bank_desc'] != $bank_desc) {
            // 插入记录
            $noOrderData['channel_id'] = $channelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '该银行卡开户行配置错误:'.$bank_desc;

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 40011,
                'msg'  => '该银行卡开户行配置错误['.$bank_desc.']'
            )));
        }

        $serverSign = md5($msg_body . $bank_cart . $bank_name . $moneyStr . $phoneId);

        // 验证签名
        if ($serverSign != $sign) {
            // 插入记录
            $noOrderData['channel_id'] = $channelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool["id"];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '该银行卡签名失败';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 40006,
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
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '此ip'.$ip.'不是通道的白名单';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断设备ID是否一致
        if (  $bool['equipment_id'] != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 40007,
                'messageuuid' => $messageuuid,
                'msg'         => '设备ID不一致'
            );

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '设备ID不一致';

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
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '设备离线线'.$bool['equipment_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 40008,
                'messageuuid' => $messageuuid,
                'msg'         =>  '设备离线'.$bool['equipment_id'],
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));

        }

        // 查订单
        $find_order = model('PayOrders')
            ->where(['merchant_account_id' => $bool['id'],'merchant_id' => $merchant_id, 'status' => 2, 'money' => $money])
            ->order('id desc')
            ->field('id,deadline_time,order_no,amount,user_id,out_uid')->find();

        // 判断是否有此订单
        if (empty($find_order)) {

            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = '';
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '订单不存在。';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 40009,
                'messageuuid' => $messageuuid,
                'msg'         => '订单不存在。'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }



        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['unit_id'] = $merchant['unit_id'];
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['msg_body'] = json_encode($passData);
            $noOrderData['mark'] = '订单超时【'.$find_order['order_no'].'】';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 40010,
                'messageuuid' => $messageuuid,
                'msg'         => '订单超时：'.$find_order['order_no']
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';


        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['msg_body'] = $msg_body;
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['id' => $find_order['id']])->update($oidData);

        //拼接key
//        $redisKey = md5($bool['id'] . "_" . $money);
//
//        // 删除通道
//        self::$ReDB->del($redisKey);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($bool['id']);

        //model('OutUid')->successInfo($find_order['user_id'],$find_order['out_uid'],(float)$find_order['amount']);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => '更新成功'.$find_order['id']
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}
