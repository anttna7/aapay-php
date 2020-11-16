<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 微信固码(店员通)回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class WeChatSolidCode extends SocketBase
{
    /**
     *
     * 微信跑分固码回调
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadWechatRunningPoints($passData, $client_id)
    {
        print_r($passData);
        // {"params":{"messageuuid":"736166","dt":"1555400347873",,"money":"1.00","key":"18922299184","nick":"heng","phoneId":"356517454699244","merchant_id":"1"},"type":"notifyurlwechat"}
        // 第一个参数，消息id，第二个，时间错，第三个金额，第四个通道值，第五个昵称，第6个设备id,第七个，码商id

        $type = 'notifyurlwechat';
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $key_id= isset($passData['key'])?$passData['key']:0;
        // 金额
        $money = isset($passData['money'])?$passData['money']:0;
        // 昵称
        $nick = isset($passData['nick'])?$passData['nick']:0;
        $nick = str_replace(" ", '', $nick);
        $nick = str_replace("﻿", '', $nick);
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
        // 手机设备ID
        $phoneId= isset($passData['phoneId'])?$passData['phoneId']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];
        $money = sprintf("%.2f",$money);


        // 拿存登录绑定的Redis设备ID
        $config_id = self::$ReDB->get('solidCode'.$key_id);

        // 判断传参
        if ( $phoneId == 0 || $config_id != $phoneId ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '设备ID不一致';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询通道是否存在
        $accountData = model('ShopAssistant')->where(['merchant_id' => $merchant_id, 'username' => $key_id,'type'=>2])->field('id,active_time,ip,receipt_confirmation')->find();

        // 判断通道
        if ( empty($accountData) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此通道不存在'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此店员的通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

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
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此ip:'.$ip.'不是白名单';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断是否手动确认收款
        if ( $accountData['receipt_confirmation'] != 0 ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '当前通道为手动确认到账！'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此昵称:'.$nick.'的店长通道当前通道为手动确认到账！';

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询绑定店长的
        $shopAssistantList = model('ShopAssistant')->where(['merchant_id' => $merchant_id,'bind_id' => $accountData['id'],'type'=>1,'nick' => $nick])->order('id desc')->field('id')->find();

        // 判断
        if ( empty($shopAssistantList) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此昵称:'.$nick.'的店长通道不存在'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此昵称:'.$nick.'的店长通道不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $aWhere['merchant_id'] = $merchant_id;
        $aWhere['channel_id'] = 15;

        // 查询通道
        $accountDataTwo = model('MerchantsAccounts')->where($aWhere)->where('shop_assistant_id',$shopAssistantList['id'])->field('id,unit_id')->find();

        // 判断店长通道
        if ( empty($accountDataTwo) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此昵称:'.$nick.'的店长通道不存在2'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['mark'] = '此昵称:'.$nick.'的店长通道不存在2';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询订单
        $find_order = model('PayOrders')
            ->where(['merchant_account_id' => $accountDataTwo['id'],'merchant_id'=>$merchant_id, 'status' => 2, 'money' => $money])
            ->order('id desc')
            ->field('deadline_time,order_no,id')->find();

        // 判断订单是否存在
        if (empty($find_order)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此跑分固码订单不存在'
            );

            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = 0;
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['unit_id'] = $accountDataTwo['unit_id'];
            $noOrderData['mark'] = '此跑分固码订单不存在';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断订单超时
        if ( $find_order['deadline_time'] < (time()-1) ){
            // 插入记录
            $noOrderData['channel_id'] = 15;
            $noOrderData['merchant_id'] = $merchant_id;
            $noOrderData['user_id'] = 0;
            $noOrderData['merchant_account_id'] = $accountDataTwo['id'];
            $noOrderData['unit_id'] = $accountDataTwo['unit_id'];
            $noOrderData['money'] = $money;
            $noOrderData['order_no'] = $key_id;
            $noOrderData['callback_ip'] = $ip;
            $noOrderData['create_time'] = time();
            $noOrderData['callback_source'] = 'mobile';
            $noOrderData['mark'] = '此跑分固码订单['.$find_order['order_no'].']已超时';

            // 无匹配订单
            model('PayNomatchOrders')->insert($noOrderData);

            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此跑分固码订单不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $oidData['status'] = 4;
        $oidData['pay_time'] = time();
        $oidData['pay_trade_no'] = '';
        $oidData['callback_ip'] = $ip;
        $oidData['callback_source'] = 'mobile';

        $appCallbackRecords['order_no'] = $find_order['order_no'];
        $appCallbackRecords['title'] = json_encode($passData);
        $appCallbackRecords['create_time'] = time();

        // 记录回调
        model('AppCallbackRecords')->insert($appCallbackRecords);

        // 更新
        model('PayOrders')->where(['id' => $find_order['id']])->update($oidData);

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => '更新成功'
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));

    }

}