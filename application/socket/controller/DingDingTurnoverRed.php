<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 钉钉发红包周转
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class DingDingTurnoverRed extends SocketBase
{
    /**
     *
     * 钉钉发红包周转
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function turnoverRed($passData, $client_id)
    {
        // print_r($passData);

        $keyId = $passData['key'];
        // print_r($message['orderStr']);

        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];

        if (empty($keyId)) {
            $resArr = array(
                'type'        => 'forwarding_dingding',
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '参数错误'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 查询
        $bool = model('MerchantsAccounts')->where([ 'channel_id' => 7, 'receipt_name' => $keyId])->field('id,equipment_id')->find();

        if (empty($bool)) {
            return Gateway::sendToClient($client_id, json_encode(array(
                'type' => 'login',
                'code' => 403,
                'msg'  => '该支付宝钉钉收款模式（新）通道不存在'
            )));
        }

        // 获取子账号
        $sonData = model('MerchantsAccounts')->where([ 'channel_id' => 7, 'is_receiving' => 1, 'parent_id' => $bool['id']])->field('receipt_name,equipment_id')->select();

        // 没有子账号  主账号收款
        if (empty($sonData)) {

            $resArr = array(
                'type'        => 'forwarding_dingding',
                'code'        => 404,
                'key'         => $keyId,
                'no'          => $passData['ddno'],
                'ddsenter'    => $passData['ddsenter'],
                'messageuuid' => $messageuuid,
                'msg'         => '没有子账号'
            );

        } else {

            $resArr = array(
                'type'        => 'forwarding_dingding',
                'code'        => 200,
                'key'         => $keyId,
                'no'          => $passData['ddno'],
                'ddsenter'    => $passData['ddsenter'],
                'messageuuid' => $messageuuid,
                'msg'         => '转发拆红包成功'
            );

            //随机获取一条通道 index
            $keys = array_rand($sonData,1);

            // 发送给子账号的
            $sonArr = array(
                'type'        => 'turnoverRed',
                'code'        => 200,
                'key'         => $sonData[$keys]['receipt_name'],
                'no'          => $passData['ddno'],
                'ddsenter'    => $passData['ddsenter'],
                'messageuuid' => $messageuuid,
                'msg'         => '主账号转发红包让子账号拆'
            );

            // 推送给子账号
            Gateway::sendToUid($sonData[$keys]['equipment_id'], json_encode($sonArr));
        }

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}