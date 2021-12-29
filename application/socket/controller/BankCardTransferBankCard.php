<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 银行卡转银行卡回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class BankCardTransferBankCard extends SocketBase
{
    /**
     *
     * 银行卡转银行卡上载订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadBankCardOrder($passData, $client_id)
    {
//        print_r($passData);
        $moneyStr = $passData['money'];

        $bank_cart = $passData['bank_cart']; // 银行卡卡号
        $bank_name = $passData['bank_name']; // 银行名称
        $msgBody = $passData['msg_body'];
        $sign = $passData['sign'];           // 签名
        $merchant_id = $passData['merchant_id'];    // 码商ID
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 银行卡编号
        $banknumber = isset($passData['banknumber'])?$passData['banknumber']:0;
        // 银行卡后四位
        $bankno = isset($passData['bankno'])?$passData['bankno']:0;

        // 更新卡内余额
        $balance = isset($passData['balance'])?$passData['balance']:'--';
        if ($balance) {
            // 更新余额
            model('MerchantsAccounts')->where(['receipt_name' => $bank_cart,'merchant_id' => $merchant_id, 'channel_id' => 51])->update(['balance' => $passData['balance']]);
        }

        $type = 'BankTransferBanknotifyurl';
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
        $money = sprintf("%.2f",$money);  // 金额
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];
        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get('BankCardTransferBankCard'.$bank_cart);

        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $noOrderData['channel_id'] = 42;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '设备ID不一致,银行类型【'.$banknumber.'】';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查找通道
        $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id,'channel_id' => 42, 'receipt_name' => $bank_cart])->field('id,channel_id,bank_name,equipment_id,ip')->find();

        if (empty($bool)) {
            // 插入记录
            $noOrderData['channel_id'] = 42;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '该银行卡转银行卡的通道不存在,银行类型【'.$banknumber.'】';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 404,
                'msg'  => '该银行卡转银行卡的通道不存在'
            )));
        }

        $serverSign = md5($msgBody . $bank_cart . $bank_name . $moneyStr . $config_id);

        // 验证签名
        if ($serverSign != $sign) {
            // 插入记录
            $noOrderData['channel_id'] = 42;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $bank_cart;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '该银行卡转银行卡签名失败'.'app:'.$bank_name.'----'.$phoneId.'服务端:'.$bool['bank_name'].'----'.$config_id.'银行类型【'.$banknumber.'】'.$msgBody;

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 403,
                'msg'  => '签名失败：：'.$msgBody . $bank_cart . $bank_name . $moneyStr . $config_id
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
            $noOrderData['msgBody'] = $msgBody;
            $noOrderData['mark'] = '此ip'.$ip.'不是通道的白名单,银行类型【'.$banknumber.'】';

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
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '银行卡转银行卡手机设备ID不一致,银行类型【'.$banknumber.'】';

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
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '银行卡转银行卡手机设备'.$bool['equipment_id'].'没跟服务端链接中,银行类型【'.$banknumber.'】';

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

        // 查订单
        $find_order = model('PayOrders')
            ->where(['merchant_account_id' => $bool['id'],'merchant_id' => $merchant_id, 'status' => 2, 'money' => $money,'bank_desc'=>$banknumber])
            ->order('id desc')
            ->field('id,deadline_time,order_no,bank_desc')->find();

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
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '此银行卡银行卡订单不存在'.model('PayOrders')->getLastSql().'银行类型【'.$banknumber.'】';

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

        // 查询后四位
        $bankCode = model('MerchantsAccountsSolidCode')->where(['account_id' => $bool['id'],'bank_desc'=>$banknumber])->value('bank_code');

        // 判断
        if ( empty($bankCode) || $bankCode != $bankno ){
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
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '银行卡后四位不对服务端【'.$bankCode.'】apk【'.$bankno.'】银行类型【'.$banknumber.'】';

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
            $noOrderData['msg_body'] = $msgBody;
            $noOrderData['mark'] = '银行卡此订单【'.$find_order['order_no'].'】已超时';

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

        //拼接key
        $redisKey = md5($bool['id'] . $banknumber . $money);

        // 删除通道
        self::$ReDB->del($redisKey);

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