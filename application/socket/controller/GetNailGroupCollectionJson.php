<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 钉钉群收款下发个主账号返回的（主通道）
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class GetNailGroupCollectionJson extends SocketBase
{
    /**
     *
     * 获取钉钉群收款支付链接信息(副通道返回)
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData   参数
     * @param $client_id  链接ID
     */
    public static function getNailGroupCollectionJson($passData, $client_id)
    {
        print_r($passData);

        // 支付链接
        $DingDingJosn= isset($passData['payUrl'])?$passData['payUrl']:0;
        // 钉钉订单号（主副匹配）
        $bizId= isset($passData['bizId'])?$passData['bizId']:-1;
        // 钉钉的用户ID
        $uId= isset($passData['id'])?$passData['id']:-1;
        // 码商ID
        $merchant_id= isset($passData['merchant_id'])?$passData['merchant_id']:-1;
        // 设备key
        $key_id= isset($passData['key_id'])?$passData['key_id']:-1;
        // 钉钉群
        $type = 'postUploadQrCodeDingdingqun';
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];

        // 是否主通道
        $nailType = model('MerchantsAccounts')->where([ 'channel_id' => 12, 'receipt_name' => $key_id,'merchant_id'=>$merchant_id])->value('nail_type');

        // 判断
        if ( empty($nailType) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '此通道不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断是否主通道
        if ( $nailType == 1){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '主通道过滤'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        if (empty($bizId)) {
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => 'bizId不能为空'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 获取副通道的ID
        $accountFid = model('MerchantsAccounts')
            ->where('dingdingqun_userid', $uId)
            ->where('merchant_id', $merchant_id)
            ->where('channel_id', 12)
            ->where('receipt_name', $key_id)
            ->value('id');

        if (empty($accountFid)){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '副通道的用户ID不对'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        $nowTime = time()-86400;

        $where['bizId'] = $bizId;
        $where['status'] = 0;
        $where['oid'] = 0;
        $where['create_time'] = ['>',$nowTime];

        // 获取是否存在
        $bool = model('NailPayUrl')->where($where)->field('account_id,money')->find();

        // 判断是否存在
        if (  empty( $bool ) ){
            // 不存在直接插入
            $inData['account_fid'] = $accountFid;
            $inData['bizId'] = $bizId;
            $inData['pay_url'] = $DingDingJosn;
            $inData['uid'] = $uId;
            $inData['create_time'] = time();

            $nid = model('NailPayUrl')->insertGetId($inData);

            $resArr = array(
                'type'        => $type,
                'code'        => 200,
                'messageuuid' => $messageuuid,
                'msg'         => '插入成功：'.$nid
            );
        } else {
            // 存在直接更新
            $inData['account_fid'] = $accountFid;
            $inData['bizId'] = $bizId;
            $inData['pay_url'] = $DingDingJosn;
            $inData['uid'] = $uId;
            $inData['create_time'] = time();
            $inData['account_id'] = $bool['account_id'];
            $inData['money'] = $bool['money'];

            $nid = model('NailPayUrl')->insertGetId($inData);

            $resArr = array(
                'type'        => $type,
                'code'        => 200,
                'messageuuid' => $messageuuid,
                'msg'         => '更新成功：'.$nid
            );
        }

        return Gateway::sendToClient($client_id, json_encode($resArr));
    }

}