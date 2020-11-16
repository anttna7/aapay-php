<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 主动收款跟个人转账
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class TranerAndCollet extends SocketBase
{
    /**
     *
     * 支付宝个人转账
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadTransfer($passData, $client_id,$type='notifyTraner')
    {
        $channel_id = 5;
        $title = '主动收款';
        $accountType = 'alipay_rec';

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        $no = isset($passData['no'])?$passData['no']:'';  // 官方订单号
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:'';  // 码商ID
        $key = isset($passData['key'])?$passData['key']:'';   // 通道key
        $money = isset($passData['money'])?$passData['money']:'';   // 金额
        $payerUserId = isset($passData['from_u_id'])?$passData['from_u_id']:0;   // 付款方的支付宝用户ID

        $money = str_replace('元','',$money);
        $money = str_replace(' ','',$money);
        $money = sprintf("%.2f",$money);


        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get($accountType.$key);

        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $noOrderData['channel_id'] = $channel_id;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '设备ID不一致';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查找通道
        $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id,'channel_id' => $channel_id, 'receipt_name' => $key])->field('id,channel_id,equipment_id,ip')->find();

        if (empty($bool)) {
            // 插入记录
            $noOrderData['channel_id'] = $channel_id;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '该'.$title.'的通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 404,
                'msg'  => '该'.$title.'的通道不存在'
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
            $noOrderData['order_no'] = $key;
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
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = $title.'手机设备ID不一致';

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
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = $title.'手机设备'.$bool['equipment_id'].'没跟服务端链接中';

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
            ->where(['merchant_account_id' => $bool['id'],'merchant_id' => $merchant_id, 'status' => 2, 'money' => $money])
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
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此'.$title.'的订单不存在';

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

        if( !empty($no) ){
            // 查询订单
            $orderDataTwo = model('PayOrders')
                ->where(['pay_trade_no' => $no,'status'=>4])
                ->field('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id')->find();


            if ( !empty($orderDataTwo) ){

                $resArr = array(
                    'type'        => $type,
                    'code'        => 404,
                    'messageuuid' => $messageuuid,
                    'msg'         => '此官方订单已存在'
                );


                // 插入记录
                $data['channel_id'] = $orderDataTwo['channel_id'];
                $data['merchant_id'] = $orderDataTwo['merchant_id'];
                $data['user_id'] = $orderDataTwo['user_id'];
                $data['merchant_account_id'] = $orderDataTwo['merchant_account_id'];
                $data['money'] = $money;
                $data['order_no'] = $key;
                $data['callback_source'] = 'mobile';
                $data['no'] = $no;
                $data['callback_ip'] = $ip;
                $data['mark'] = '此官方订单已存在';
                $data['create_time'] = time();
                $data['unit_id'] = $orderDataTwo['unit_id'];

                // 无匹配订单
                model('PayNomatchOrders')->insert($data);
                return Gateway::sendToClient($client_id, json_encode($resArr));

            }

        }

        // 获取付款方的用户ID跟静默授权获取的用户ID是否一致
        if ( empty($payerUserId) ){
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = $payerUserId;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['mark'] = '没有上传付款方ID';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '没有上传付款方ID'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

//         获取付款方的用户ID跟静默授权获取的用户ID是否一致
        $alipay_user_id = model('AlipayRec')->where(['order_no' => $find_order['order_no']])->value('alipay_user_id');

        if( !empty($alipay_user_id)  ){
            if ( $alipay_user_id != $payerUserId ){
                // 插入记录
                $noOrderData['channel_id'] = $bool['channel_id'];
                $noOrderData['merchant_id'] = $merchant_id;
                $noOrderData['user_id'] = $payerUserId;
                $noOrderData['merchant_account_id'] = $bool['id'];
                $noOrderData['money'] = $money;
                $noOrderData['order_no'] = $find_order['order_no'];
                $noOrderData['callback_ip'] = $ip;
                $noOrderData['create_time'] = time();
                $noOrderData['callback_source'] = 'mobile';
                $noOrderData['mark'] = '付款方的支付宝ID ['.$payerUserId.'] 不一致';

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
        } else {
            // 插入记录
            $noOrderData['channel_id'] = $bool['channel_id'];
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = $payerUserId;
            $noOrderData['merchant_account_id'] = $bool['id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $find_order['order_no'];
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['mark'] = '付款方的支付宝ID [' . $payerUserId . ']服务端没有获取到';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type' => $type,
                'code' => 404,
                'messageuuid' => $messageuuid,
                'msg' =>  '付款方的支付宝ID [' . $payerUserId . ']服务端没有获取到'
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
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['mark'] = $title.'此订单['.$find_order['order_no'].']已超时';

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
        $oidData['pay_trade_no'] = $no;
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

        //拼接key
        $redisKey = md5($bool['id'] . "_" . $money);

        // 删除通道
        self::$ReDB->del($redisKey);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => '更新成功'
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

    /**
     *
     * 支付宝主动收款
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadCollet($passData, $client_id,$type='notifyCollet')
    {
        $channel_id = 5;
        $title = '主动收款';
        $accountType = 'alipay_rec';

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        $no = isset($passData['no'])?$passData['no']:'';  // 官方订单号
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:'';  // 码商ID
        $key = isset($passData['key'])?$passData['key']:'';   // 通道key
        $money = isset($passData['money'])?$passData['money']:'';   // 金额
        $payerUserId = isset($passData['from_u_id'])?$passData['from_u_id']:0;   // 付款方的支付宝用户ID
        $order = str_replace('=','',$passData['mark']);

        $money = str_replace('元','',$money);
        $money = str_replace(' ','',$money);
        $money = sprintf("%.2f",$money);


        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get($accountType.$key);
// 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $data['channel_id'] = $channel_id;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['callback_ip'] = $ip;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['mark'] = 'app没传设备ID';
            $data['create_time'] = time();

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询订单
        $find_order = model('PayOrders')
            ->where(['order_no' => $order,'merchant_id'=>$merchant_id, 'status' => 2, 'money' => $money])
            ->field('id,merchant_account_id,deadline_time,channel_id')->find();

        if ( empty($find_order) ){
            // 插入记录
            $data['channel_id'] = $channel_id;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['mark'] = '订单不存在';
            $data['create_time'] = time();
            $data['unit_id'] = -1;

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此订单不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询通道是否存在
        $accountData = model('MerchantsAccounts')
            ->where(['id' => $find_order['merchant_account_id'],'receipt_name'=>$key])
            ->field('equipment_id,ip')->find();

        // 判断通道是否存在
        if (empty($accountData)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此通道不存在'
            );

            // 插入记录
            $data['channel_id'] = $find_order['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $find_order['user_id'];
            $data['merchant_account_id'] = $find_order['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此通道的设备ID跟通道绑定不一致';
            $data['create_time'] = time();
            $data['unit_id'] = $find_order['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断IP白名单
        if ( $accountData['ip'] != $ip ) {
            $resArr = array(
                'type'        => $type,
                'code'        => 110,
                'messageuuid' => $messageuuid,
                'msg'         => '你完了'
            );

            // 插入记录
            $data['channel_id'] = $find_order['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $find_order['user_id'];
            $data['merchant_account_id'] = $find_order['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['no'] = $no;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此ip'.$ip.'不是通道的白名单';
            $data['create_time'] = time();
            $data['unit_id'] = $find_order['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断当前的手机设备是否跟服务端保存链接状态
        $clientIdArr= Gateway::getClientIdByUid($accountData['equipment_id']);

        // 判断是否链接中
        if( empty($clientIdArr) ){
            // 插入记录
            $data['channel_id'] = $find_order['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $find_order['user_id'];
            $data['merchant_account_id'] = $find_order['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['mark'] = '手机设备'.$accountData['equipment_id'].'没跟服务端链接中,通道:'.$find_order['merchant_account_id'];
            $data['create_time'] = time();
            $data['unit_id'] = $find_order['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '手机设备'.$accountData['equipment_id'].'没跟服务端链接中',
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $data['channel_id'] = $find_order['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $find_order['user_id'];
            $data['merchant_account_id'] = $find_order['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['callback_source'] = 'mobile';
            $data['mark'] = '订单超时';
            $data['create_time'] = time();
            $data['unit_id'] = $find_order['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此订单超时'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['pay_trade_no'] = $no;
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';

        $appCallbackRecords['order_no'] = $order;
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['order_no' => $order, 'status' => 2])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($find_order['merchant_account_id']);

        //拼接key
        $redisKey = md5($find_order['merchant_account_id'] . "_" . $money);

        // 删除通道
        self::$ReDB->del($redisKey);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => ' [' . date("Y/m/d H:i:s", time()) . ']: 服务ID->' . $order
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }
}