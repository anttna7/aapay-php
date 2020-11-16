<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 获取钉钉红包信息
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class GetDingDingJson extends SocketBase
{
    /**
     *
     * 获取钉钉信息
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData   参数
     * @param $client_id  链接ID
     * @param $number    1 钉钉 2 旺信
     */
    public static function getDingDingJson($passData, $client_id,$number=1)
    {
        print_r($passData);
        $order_id = $passData['mark'];

        $amount = $passData['money'] < 0 ? '0' : $passData['money'];

        $message = json_decode($passData['payurl'], true);

        if ( $number == 1 ){
            // 钉钉
            $type = 'postUploadQrCodeDingding';
            // print_r($message['orderStr']);
            $DingDingJosn = $message['orderStr'];
        } else {
            // 旺信
            $type = 'postUploadQrCodeWangxin';
            $DingDingJosn = $passData['payurl'];
        }

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];

        if (empty($order_id)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => 'order_id不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }
        if (empty($amount)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '金额不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 获取订单信息
        $orderData = model('PayOrders')->where(['order_no' => $order_id, 'status' => 4])->field('id')->find();

        // 获取订单支付链接的值
        $strOrder = model('PayOrders')->where(['order_no' => $order_id])->field('DingDingJson')->find();

        if (empty($orderData) || strlen($strOrder) < 5 ) {
            $data['DingDingJson'] = $DingDingJosn;
            $data['status'] = 2;

            // 更新
            $update = model('PayOrders')->where(['order_no' => $order_id, 'status' => 1])->update($data);

            $resArr = array(
                'type'        => $type,
                'code'        => 200,
                'update'      => $update,
                'messageuuid' => $messageuuid,
                'msg'         => 'success'
            );
        } else {
            $resArr = array(
                'type'        => $type,
                'code'        => 300,
                'messageuuid' => $messageuuid,
                'msg'         => '订单已支付或失效'
            );
        }

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}