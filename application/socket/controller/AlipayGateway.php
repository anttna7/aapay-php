<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 卡转支付宝回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class AlipayGateway extends SocketBase
{
    /**
     *
     * 支付宝网关订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadAlipayOrder($passData, $client_id,$sign)
    {
        print_r($passData);
        $money = str_replace("￥", '', $passData['money']);
        $money = str_replace("元", '', $passData['money']);
        $money = sprintf("%.2f",$money);
        $no = isset($passData['no'])?$passData['no']:0;
        $key = isset($passData['key'])?$passData['key']:0;
        $order = str_replace('=','',$passData['mark']);

        if ( $sign == 1 ){
            $type = 'notifyurltoAlipay';
        } else {
            $type = 'notifyurltoAlipay1';
        }


        //echo $order;
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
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
            $data['channel_id'] = 26;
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
            ->where(['pay_trade_no' => $no,'merchant_id'=>$merchant_id, 'status' => 2, 'money' => $money])
            ->field('id,merchant_account_id,deadline_time,channel_id,order_no')->find();

        // 查询订单
        $orderData = model('PayOrders')
            ->where(['pay_trade_no' => $no])
            ->field('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id,out_uid,amount')->find();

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
                $data['order_no'] = $no;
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

        if( !empty($no) ){
            // 查询订单
            $orderDataTwo = model('PayOrders')
                ->where(['pay_trade_no' => $no,'status'=>4])
                ->field('id,merchant_account_id,money,channel_id,merchant_id,user_id,unit_id')->find();

            if ( !empty($orderDataTwo) ){

                $resArr = array(
                    'type'        => 'notifyurl',
                    'code'        => 404,
                    'messageuuid' => $messageuuid,
                    'msg'         => '此订单不存在'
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

        // 查询通道是否存在
        $accountData = model('MerchantsAccounts')
            ->where(['id' => $find_order['merchant_account_id']])
            ->field('equipment_id,ip,nail_type')->find();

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
            $data['order_no'] = $no;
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
            $data['order_no'] = $no;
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
            $data['order_no'] = $no;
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
            $data['order_no'] = $no;
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['callback_source'] = 'mobile';
            $data['mark'] = '订单['.$find_order['order_no'].']超时';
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
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);


        // 更新
        model('PayOrders')->where(['pay_trade_no' => $no, 'status' => 2])->update($oidData);

        // 更新关闭通道列表
        model('AccountOffRecord')->reduceNumber($find_order['merchant_account_id']);

        //model('OutUid')->successInfo($orderData['user_id'],$orderData['out_uid'],(float)$orderData['amount']);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => ' [' . date("Y/m/d H:i:s", time()) . ']: 服务ID->' . $order
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }
}
