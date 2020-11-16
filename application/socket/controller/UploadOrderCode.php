<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 更新订单的收款二维码
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class UploadOrderCode extends SocketBase
{
    /**
     *
     * 更新订单上传收款二维码
     * AA支付 <85`8887**906@qq.com>
     *
     * @param $passData  数据
     * @param $client_id ID
     */
    public static function uploadOrderCode($passData, $client_id,$sign=1)
    {
//        print_r($passData);
        $order_id = $passData['mark'];
        //$remark = $passData['mark'];
        //$remark = explode('|', $remark);
        //$orderi_d = $remark[1];
        $amount = isset($passData['money'])?$passData['money']:0;
        $no = isset($passData['orderid'])?$passData['orderid']:0;
        $qrcode = isset($passData['payurl'])?$passData['payurl']:0;
        $groupid = isset($passData['groupid'])?$passData['groupid']:0;

        $type = 'postServerQrCode';

        if ( $sign == 1 ){
            $type = 'postServerQrCode';
        }else if( $sign == 2 ){
            $type = 'uploadQrCodeShishima_1';
        }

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
//        if (empty($amount)) {
//            $resArr = array(
//                'type'        => 'postServerQrCode',
//                'code'        => 404,
//                'messageuuid' => $messageuuid,
//                'msg'         => '金额不能为空'
//            );
//
//            return Gateway::sendToClient($client_id, json_encode($resArr));
//        }
        if (empty($qrcode)) {
            $resArr = array(
                'type'        => 'postServerQrCode',
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '二维码不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        };

        // 获取订单信息
        $orderData = model('PayOrders')->where(['order_no' => $order_id, 'status' => 4])->field('id')->find();

        $channelId= model('PayOrders')->where(['order_no' => $order_id])->value('channel_id');

        if ( $channelId == 18 || $channelId == 23 || $channelId == 86 ){

            // 获取订单支付链接的值
            $strOrder = model('PayOrders')->where(['order_no' => $order_id])->field('DingDingJson')->find();

            if (empty($orderData) || strlen($strOrder) < 5 ) {
                $data['DingDingJson'] = $qrcode;
                $data['status'] = 2;
                $data['clusterId'] = $groupid;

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
        } else {

            if (empty($orderData)) {
                $qrcodeData = model('PayOrders')->where(['order_no' => $order_id, 'status' => 2, 'obtain_dot_worm_result_number' => 0])->value('qrcode');

                $qrcodeBool= model('PayOrders')->where(['order_no' => $order_id])->value('id');

                if ( empty($qrcodeData) && $qrcodeBool ){
                    echo 1;
                    $data['status'] = 2;
                    $data['qrcode'] = $qrcode;
                    $data['pay_trade_no'] = $no;

                    // 更新
                    model('PayOrders')->where(['order_no' => $order_id, 'status' => 1])->update($data);

                    // 支付宝时时码
                    if ( $channelId == 1111111 ){
                        // 通道ID
                        $insertData['account_id'] = model('PayOrders')->where(['order_no' => $order_id])->value('merchant_account_id');
                        // 码的订单号
                        $insertData['qrcode_order_no'] = $order_id;
                        // 金额
                        $insertData['money'] = model('PayOrders')->where(['order_no' => $order_id])->value('money');
                        // 切割
                        $arr = explode('?',$qrcode);
                        // 码的二维码
                        $insertData['pay_url'] = $arr[0];
                        // 使用状态
                        $insertData['status'] = 0;
                        // 使用状态
                        $insertData['is_use'] = 0;
                        // 创建时间
                        $insertData['create_time'] = time();

                        for ($i=0; $i < 9; $i++) {
                            model('QrcodeUrl')->insert($insertData);
                        }
                    }

                    $resArr = array(
                        'type'        => 'postServerQrCode',
                        'code'        => 200,
                        'messageuuid' => $messageuuid,
                        'msg'         => 'success'
                    );
                } else {
                    echo 3;
                    $qrcodeDataTwo = model('PayOrders')->where(['clusterId' => $order_id, 'status' => 2, 'obtain_dot_worm_result_number' => ['>',3]])->value('qrcode');
                    if ( empty($qrcodeDataTwo) ){
                        echo 4;
                        $data['status'] = 2;
                        $data['qrcode'] = $qrcode;
                        $data['pay_trade_no'] = $no;

                        // 更新
                        model('PayOrders')->where(['clusterId' => $order_id, 'status' => 1])->update($data);

                        $resArr = array(
                            'type'        => 'postServerQrCode',
                            'code'        => 200,
                            'messageuuid' => $messageuuid,
                            'msg'         => 'success'
                        );
                    } else {
                        $resArr = array(
                            'type'        => 'postServerQrCode',
                            'code'        => 300,
                            'messageuuid' => $messageuuid,
                            'msg'         => '支付二维码重复'
                        );
                    }
                }

            } else {

                $resArr = array(
                    'type'        => 'postServerQrCode',
                    'code'        => 300,
                    'messageuuid' => $messageuuid,
                    'msg'         => '订单已支付或失效'
                );
            }
        }



        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}