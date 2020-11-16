<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 钉钉群收款回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class NailGroupCollection extends SocketBase
{
    /**
     *
     * 上载订单结果通知钉钉群收款
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadOrderDingDing($passData, $client_id)
    {
        $type = 'notifyurlDingding1';

        //        [
        //{"amount":"0.01","payStatus":0,"uid":281618785},
        //{"amount":"0.01","payStatus":0,"uid":376583781},
        //{"amount":"0.01","payStatus":1,"uid":613434082},
        //{"amount":"0.01","payStatus":0,"uid":665045880}]
        // 支付过的json
        $paystatu= isset($passData['paystatu'])?$passData['paystatu']:0;
        // notifyurlDingding1
        $paytype= isset($passData['paytype'])?$passData['paytype']:0;
        // 金额
        $money = isset($passData['money'])?$passData['money']:0;
        // 设备key
        $key= isset($passData['key'])?$passData['key']:0;
        // 钉钉订单号
        $billId = isset($passData['groupBillId'])?$passData['groupBillId']:0;
        // 钉钉群ID
        $cid = isset($passData['cid'])?$passData['cid']:0;
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        $no = '';

        // 判断传参
        if (  $phoneId == 0 ){
            $resArr = array(
                'type'        => 'notifyurl',
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '知道小猪佩奇吗？'
            );

            // 插入记录
            $data['channel_id'] = 12;
            $data['merchant_id'] = 0;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['callback_ip'] = $ip;
            $data['order_no'] = '111';
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['mark'] = 'app没传设备ID';
            $data['create_time'] = time();

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 准备参数
        $cWhere['a.nail_type'] = 1;
        $cWhere['a.receipt_name'] = $key;
        $cWhere['a.merchant_id'] = $merchant_id;
        $cWhere['a.channel_id'] = 12;
//        $aWhere['d.dingdingqun_cid'] = $cid;

        // 查询通道是否存在
        $accountData = model('MerchantsAccounts')
            ->alias('a')
            ->join('ln_merchants_accounts_data d', 'a.id=d.merchant_account_id')
            ->where($cWhere)
//            ->where($aWhere)
            ->field('a.equipment_id,a.ip,a.id,a.unit_id')->find();

        // 判断通道是否存在
        if (empty($accountData)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此通道不存在'
            );

            // 插入记录
            $data['channel_id'] = 12;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['order_no'] = $key;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此钉钉主通道不存在';
            $data['create_time'] = time();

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
            $data['channel_id'] =12;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = 0;
            $data['money'] = $money;
            $data['order_no'] = $key;
            $data['no'] = $no;
            $data['callback_source'] = 'mobile';
            $data['callback_ip'] = $ip;
            $data['mark'] = '此ip'.$ip.'不是通道的白名单';
            $data['create_time'] = time();

            // 无匹配订单
            model('PayNomatchOrders')->insert($data);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断当前的手机设备是否跟服务端保存链接状态
        $clientIdArr= Gateway::getClientIdByUid($accountData['equipment_id']);

        // 判断是否链接中
        if( empty($clientIdArr) ){
            // 插入记录
            $data['channel_id'] = 12;
            $data['merchant_id'] = $merchant_id;
            $data['user_id'] = 0;
            $data['merchant_account_id'] = $accountData['id'];
            $data['money'] = $money;
            $data['order_no'] = $key;
            $data['callback_source'] = 'mobile';
            $data['no'] = $no;
            $data['callback_ip'] = $ip;
            $data['mark'] = '手机设备'.$accountData['equipment_id'].'没跟服务端链接中,通道:'.$accountData['id'];
            $data['create_time'] = time();
            $data['unit_id'] = $accountData['unit_id'];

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

        // 支付的json
        $payData = json_decode($paystatu, true);

        // 遍历
        foreach ($payData as $v){
            if ( $v['payStatus'] == 1 ){
                // 查询订单
                $find_order = model('PayOrders')
                    ->alias('b')
                    ->join('ln_pay_order_assists c', 'b.order_no=c.order_no')
                    ->where(['b.merchant_account_id' => $accountData['id'],'b.channel_id'=>12,'b.merchant_id'=>$merchant_id, 'b.status' => 2, 'b.amount' => $v['amount']])
                    ->where(['c.bizId' => $billId,'c.dingding_uid'=>$v['uid']])
                    ->field('b.id,b.deadline_time,b.channel_id,b.user_id,b.order_no')->find();

                // 判断订单是否存在
                if (empty($find_order)) {
                    $resArr = array(
                        'type'        => $type,
                        'code'        => 404,
                        'messageuuid' => $messageuuid,
                        'msg'         => '此订单不存在'
                    );

                    // 插入记录
                    $data['channel_id'] =12;
                    $data['merchant_id'] = $merchant_id;
                    $data['user_id'] = 0;
                    $data['merchant_account_id'] = $accountData['id'];
                    $data['money'] = $v['amount'];
                    $data['order_no'] = $key;
                    $data['callback_source'] = 'mobile';
                    $data['no'] = $no;
                    $data['callback_ip'] = $ip;
                    $data['mark'] = '无匹配订单';
                    $data['create_time'] = time();
                    $data['unit_id'] = $accountData['unit_id'];

                    if ( $money == $v['amount'] ){
                        // 无匹配订单
                        model('PayNomatchOrders')->insert($data);
                    }

                    Gateway::sendToClient($client_id, json_encode($resArr));
                    continue;
                }

                // 判断订单超时
                if ( $find_order['deadline_time'] < (time()-1) ){
                    // 插入记录
                    $data['channel_id'] = $find_order['channel_id'];
                    $data['merchant_id'] = $merchant_id;
                    $data['user_id'] = $find_order['user_id'];
                    $data['merchant_account_id'] = $accountData['id'];
                    $data['money'] = $v['amount'];
                    $data['order_no'] = $find_order['order_no'];
                    $data['no'] = $no;
                    $data['callback_ip'] = $ip;
                    $data['callback_source'] = 'mobile';
                    $data['mark'] = '订单超时';
                    $data['create_time'] = time();
                    $data['unit_id'] = $accountData['unit_id'];

                    // 无匹配订单
                    model('PayNomatchOrders')->insert($data);

                    $resArr = array(
                        'type'        => $type,
                        'code'        => 404,
                        'messageuuid' => $messageuuid,
                        'msg'         => '此订单超时'
                    );

                    Gateway::sendToClient($client_id, json_encode($resArr));
                    continue;
                } else {

                    $oidData['status'] = 4;
                    $oidData['pay_time'] = time();
                    $oidData['pay_trade_no'] = $no;
                    $oidData['callback_ip'] = $ip;
                    $oidData['callback_source'] = 'mobile';

                    // 更新
                    model('PayOrders')->where(['order_no' => $find_order['order_no'], 'status' => 2])->update($oidData);

                    // 更新关闭通道列表
                    model('AccountOffRecord')->reduceNumber($accountData['id']);

                    $resArr = array(
                        'type'        => $type,
                        'code'        => 200,
                        'messageuuid' => $messageuuid,
                        'msg'         => ' [' . date("Y/m/d H:i:s", time()) . ']: 服务ID->' . $find_order['order_no']
                    );

                    Gateway::sendToClient($client_id, json_encode($resArr));
                }
            }
        }

        $resArr = array(
            'type'        => $type,
            'code'        => 200,
            'messageuuid' => $messageuuid,
            'msg'         => '1111'
        );

        return Gateway::sendToClient($client_id, json_encode($resArr));

    }
}