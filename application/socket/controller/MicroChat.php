<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 微聊红包回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class MicroChat extends SocketBase
{
    /**
     *
     * 微聊上载订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function weiliaoUploadOrder($passData, $client_id)
    {
        $type = 'notifyurlweiliao';
        print_r($passData);
        $money = str_replace("￥", '', $passData['money']);
        $money = sprintf("%.2f",$money);
        $no = '';
        $order = str_replace('=','',$passData['mark']);

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
        // 码商ID
        $key = isset($passData['key'])?$passData['key']:0;

        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 判断传参
        if (  $phoneId == 0 ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $data['channel_id'] = 18;
            $data['merchant_id'] = 0;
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
            ->where(['order_no' => $order,'merchant_id'=>$merchant_id, 'status' => 2, 'amount' => $money])
            ->field('id,merchant_account_id,deadline_time,channel_id')->find();

        // 查询订单
        $orderData = model('PayOrders')
            ->where(['order_no' => $order])
            ->field('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id')->find();

        // 判断订单是否存在
        if (empty($find_order)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此订单不存在'
            );

            if ( !empty($orderData) ){

                // 插入记录
                $data['channel_id'] = $orderData['channel_id'];
                $data['merchant_id'] = $orderData['merchant_id'];
                $data['user_id'] = $orderData['user_id'];
                $data['merchant_account_id'] = $orderData['merchant_account_id'];
                $data['money'] = $money;
                $data['order_no'] = $order;
                $data['callback_source'] = 'mobile';
                $data['no'] = $no;
                $data['callback_ip'] = $ip;
                $data['mark'] = '无匹配订单';
                $data['create_time'] = time();
                $data['unit_id'] = $orderData['unit_id'];

                // 无匹配订单
                model('PayNomatchOrders')->insert($data);
            }

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询通道是否存在
        $accountOneData = model('MerchantsAccounts')
            ->where(['id' => $find_order['merchant_account_id']])
            ->value('micro_chat_id');

        // 查询通道是否存在
        $accountData = model('MerchantsAccounts')
            ->where(['id' => $accountOneData,'receipt_name'=>$key,'merchant_id'=>$merchant_id])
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
            $data['channel_id'] = $orderData['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $orderData['user_id'];
            $data['merchant_account_id'] = $orderData['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此通道的设备ID跟通道绑定不一致';
            $data['create_time'] = time();
            $data['unit_id'] = $orderData['unit_id'];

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
            $data['channel_id'] = $orderData['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $orderData['user_id'];
            $data['merchant_account_id'] = $orderData['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['no'] = $no;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此ip'.$ip.'不是通道的白名单';
            $data['create_time'] = time();
            $data['unit_id'] = $orderData['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断当前的手机设备是否跟服务端保存链接状态
        $clientIdArr= Gateway::getClientIdByUid($accountData['equipment_id']);

        // 判断是否链接中
        if( empty($clientIdArr) ){
            // 插入记录
            $data['channel_id'] = $orderData['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $orderData['user_id'];
            $data['merchant_account_id'] = $orderData['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['mark'] = '手机设备'.$accountData['equipment_id'].'没跟服务端链接中,通道:'.$orderData['merchant_account_id'];
            $data['create_time'] = time();
            $data['unit_id'] = $orderData['unit_id'];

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
            $data['channel_id'] = $orderData['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $orderData['user_id'];
            $data['merchant_account_id'] = $orderData['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['callback_source'] = 'mobile';
            $data['mark'] = '订单超时';
            $data['create_time'] = time();
            $data['unit_id'] = $orderData['unit_id'];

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

        // 微聊用户ID
//        $weiliaoAccountUserId = model('PayOrders')
//            ->where(['id' => $find_order['merchant_account_id']])
//            ->value('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id')->find();

        // 更新
        model('PayOrders')->where(['order_no' => $order, 'status' => 2])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($find_order['merchant_account_id']);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => ' [' . date("Y/m/d H:i:s", time()) . ']: 服务ID->' . $order
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}