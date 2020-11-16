<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 支付宝数字口令红包回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class DigitalPasswordRed extends SocketBase
{

    /**
     *
     * 数字红包回调
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadAlipayWord($passData, $client_id){
//        {"params":{"messageuuid":"976910","dt":"1568107921809","no":"201909100206302100000000470045388046","money":"0.01","key":"123","mark":"恭喜发财，万事如意！","word_no":"28781647","phoneId":"357414606429947","merchant_id":"1"},"type":"alipay_word"}
//        print_r($passData);
        $money = str_replace("￥", '', $passData['money']);
        $money = str_replace("元", '', $passData['money']);
        $money = sprintf("%.2f",$money);
        $order = isset($passData['word_no'])?$passData['word_no']:0;
        $key = isset($passData['key'])?$passData['key']:0;
        $no = isset($passData['no'])?$passData['no']:0;

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;

        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        $type = 'alipay_word';

        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get('digitalPasswordRed'.$key);

        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $data['channel_id'] = 65;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['callback_ip'] = $ip;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $order;
            $data['mark'] = 'app没传设备ID';
            $data['create_time'] = time();

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询订单
        $find_order = model('PayOrders')
            ->where(['clusterId' => $order,'merchant_id'=>$merchant_id, 'status' => 2, 'amount' => $money])
            ->field('id,merchant_account_id,deadline_time,channel_id,order_no,unit_id')->find();

        if ( empty($find_order) ){
            // 插入记录
            $data['channel_id'] = 65;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['order_no'] = $order;
            $data['callback_source'] = 'mobile';
            $data['no'] = $order;
            $data['callback_ip'] = $ip;
            $data['mark'] = '此订单不存在 口令【'.$order.'】';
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
            ->where(['id' => $find_order['merchant_account_id'],'channel_id'=>$find_order['channel_id'],'receipt_name'=>$key])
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
            $data['mark'] = '此订单的通道不存在['.$find_order['order_no'].']key:'.$key;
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
            $data['no'] = $order;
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
            $data['order_no'] = $find_order['order_no'];
            $data['callback_source'] = 'mobile';
            $data['no'] = $order;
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
                $data['mark'] = '此官方订单【'.$no.'】已存在';
                $data['create_time'] = time();
                $data['unit_id'] = $orderDataTwo['unit_id'];

                // 无匹配订单
                model('PayNomatchOrders')->insert($data);

                return Gateway::sendToClient($client_id, json_encode($resArr));

            }
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $data['channel_id'] = $find_order['channel_id'];
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = $find_order['user_id'];
            $data['merchant_account_id'] = $find_order['merchant_account_id'];
            $data['money'] = $money;
            $data['order_no'] = $find_order['order_no'];
            $data['no'] = $find_order['order_no'];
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
        $oidData['pay_trade_no'] = $no;
        $oidData['pay_time'] = time();
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['order_no' => $find_order['order_no'], 'status' => 2])->update($oidData);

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