<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 获取主动收款信息
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class GetTransferNo extends SocketBase
{
    /**
     *
     * 获取主动收款信息
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function getTransferNo($passData, $client_id)
    {
        $order_id = $passData['mark'];
        //$remark = $passData['mark'];
        //$remark = explode('|', $remark);
        //$orderi_d = $remark[1];
        $amount = $passData['money'] < 0 ? '0' : $passData['money'];
        $alipayNo = $passData['alipayNo'];

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];

        if (empty($order_id)) {
            $resArr = array(
                'type'        => 'postServerQrCode',
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => 'order_id不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }
        if (empty($amount)) {
            $resArr = array(
                'type'        => 'postServerQrCode',
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '金额不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }


        $orderData = model('PayOrders')->where(['order_no' => $order_id, 'status' => 4])->field('id')->find();

        if ( empty($orderData) ) {
            $data['status'] = $passData['order_type'] == 'error' ? 5 : 2;
            $data['alipay_transfer_no'] = $alipayNo;
            if(isset($passData['errMsg']) && !empty($passData['errMsg'])){
                $data['err_msg'] = isset($passData['errMsg']) ? trim($passData['errMsg']) : ' ' ;
            }

            // 更新
            $alipayBool = model('PayOrders')->where(['order_no' => $order_id])->value('alipay_transfer_no');

            if( strlen($alipayBool) < 5 ){
                // 更新
                $update = model('PayOrders')->where(['order_no' => $order_id, 'status' => 2])->update($data);
            }

            $resArr = array(
                'type'        => 'postServerQrCode',
                'code'        => 200,
                'status'      => $data['status'],
                'update'      => $update,
                'messageuuid' => $messageuuid,
                'msg'         => 'success'
            );
        } else {
            $resArr = array(
                'type'        => 'postServerQrCode',
                'code'        => 300,
                'messageuuid' => $messageuuid,
                'msg'         => '订单已支付或失效'
            );
        }

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}