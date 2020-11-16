<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 农信易扫回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class RuralCredit extends SocketBase
{
    /**
     *
     * 农信上载订单结果通知
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function nongxinUploadOrder($passData, $client_id){
//        print_r($passData);

        $type = 'notifyNx';

        $money = isset($passData['money'])?$passData['money']:0;  // 金额
        $key = isset($passData['key'])?$passData['key']:0;  // 通道id
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;  // 码商ID
        $no = isset($passData['orderid'])?$passData['orderid']:0;
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        // 农信类型
        $ysftype = isset($passData['ysftype'])?$passData['ysftype']:'';
        $money = sprintf("%.2f",$money);


        // 类型
        switch ($ysftype) {
            case '0':
                $channelId = 22;
                $config_id = self::$ReDB->get('RuralCreditWechat'.$key);
                break;
            case '1':
                $channelId = 27;
                $config_id = self::$ReDB->get('RuralCreditAlipay'.$key);
                break;
            case '2':
                $channelId = 28;
                $config_id = self::$ReDB->get('RuralCreditCloudFlashover'.$key);
                break;
            case '3':
                $channelId = 29;
                $config_id = self::$ReDB->get('RuralCreditBank'.$key);
                break;
            default:
                $channelId = 22;
                $config_id = self::$ReDB->get('RuralCreditWechat'.$key);
                break;
        }


        // 判断传参
        if (  $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $noOrderData['channel_id'] = $channelId;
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
        $bool = model('MerchantsAccounts')->where(['merchant_id' => $merchant_id,'channel_id' => $channelId, 'receipt_name' => $key])->field('id,channel_id,equipment_id,ip,unit_id')->find();

        // 判断通道
        if (empty($bool)) {
            // 插入记录
            $noOrderData['channel_id'] = $channelId;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '该农信通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => $type,
                'code' => 404,
                'msg'  => '该农信通道不存在'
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
            $noOrderData['unit_id'] = $bool['unit_id'];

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
            $noOrderData['mark'] = '农信设备ID不一致';
            $noOrderData['unit_id'] = $bool['unit_id'];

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
            $noOrderData['mark'] = '农信手机设备'.$bool['equipment_id'].'没跟服务端链接中';
            $noOrderData['unit_id'] = $bool['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         =>  '农信手机设备'.$bool['equipment_id'].'没跟服务端链接中',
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
            $noOrderData['mark'] = '此农信订单不存在';
            $noOrderData['unit_id'] = $bool['unit_id'];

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
            $noOrderData['mark'] = '农信此订单['.$find_order['order_no'].']已超时';
            $noOrderData['unit_id'] = $bool['unit_id'];

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '农信此订单已超时'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['callback_ip'] = $ip;
        $oidData['pay_trade_no'] = $no;
        $oidData['callback_source'] = 'mobile';

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['id' => $find_order['id']])->update($oidData);

        //拼接key
        $redisKey = md5($bool['id'] . "_" . $money);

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