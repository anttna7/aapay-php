<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 搜索码回调
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class SearchCode extends SocketBase
{
    /** 搜索码回调
     * @author xi 2019/4/26 15:46
     * @Note
     */
    public static function postUploadCodeUrl($passData, $client_id){

        print_r($passData);
        $type = 'postUploadCodeUrl';
        // 搜索码
        $searchCode= isset($passData['searchCode'])?$passData['searchCode']:0;
        // 设备key
        $key= isset($passData['key_id'])?$passData['key_id']:0;
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $phoneId = isset($passData['phoneId'])?$passData['phoneId']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
        // 订单号
        $order_no = isset($passData['mark'])?$passData['mark']:0;
        // 当前回话的IP
        $ip = $_SERVER['REMOTE_ADDR'];

        $where['merchant_id'] = $merchant_id;
        $where['receipt_name'] = $key;
        $where['nail_type'] = 2;
        $where['channel_id'] = 88888888;

        // 重新
        $aId = model('MerchantsAccounts')->where($where)->field('id,ip')->find();

        if ( empty($aId) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 403,
                'messageuuid' => $messageuuid,
                'msg'         => '上传失败'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        if ( $aId['ip'] != $ip ){
            $resArr = array(
                'type'        => $type,
                'code'        => 403,
                'messageuuid' => $messageuuid,
                'msg'         => 'ip不对'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 订单
        $order = model('PayOrders')->where(['order_no' => $order_no])->value('id');

        if ( empty($order) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 403,
                'messageuuid' => $messageuuid,
                'msg'         => '订单不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 搜索码
        $code = model('PayOrderAssists')->where(['order_no' => $order_no])->value('search_code');

        if ( empty($code) ){
            // 更新
            model('PayOrderAssists')->where(['order_no' => $order_no])->update(['search_code'=>$searchCode]);

            $resArr = array(
                'type'        => $type,
                'code'        => 200,
                'messageuuid' => $messageuuid,
                'msg'         => '更新成功'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $resArr = array(
            'type'        => $type,
            'code'        => 403,
            'messageuuid' => $messageuuid,
            'msg'         => '已有搜索码'
        );
        return Gateway::sendToClient($client_id, json_encode($resArr));

    }

}