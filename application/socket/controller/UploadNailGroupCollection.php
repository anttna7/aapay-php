<?php
/**
 * @User    Mr.zhou  2019/1/14 14:46
 * @Note    socket 钉钉群收款下发个主账号返回的（主通道）
 * Class Worker
 * @package app\socket\controller
 */

namespace app\socket\controller;

use GatewayWorker\Lib\Gateway;

class UploadNailGroupCollection extends SocketBase
{
    /**
     *
     * 钉钉群收款下发个主账号返回的（主通道）
     * AA支付 <858`887**906@qq.com>
     *
     * @param $passData
     * @param $client_id
     */
    public static function uploadNailGroupCollection($passData, $client_id)
    {
        print_r($passData);
        $type = 'nailgroupcollectionpaytype_upload';
        // 客户端发过来的消息id  唯一的
        $messageuuid = $passData['messageuuid'];
        // 设备的ID
        $key_id= isset($passData['key_id'])?$passData['key_id']:0;
        $bizId = isset($passData['bizId'])?$passData['bizId']:0;
        $order = isset($passData['mark'])?$passData['mark']:0;
        $money = isset($passData['amount'])?$passData['amount']:0;
        // 码商ID
        $merchant_id = isset($passData['merchant_id'])?$passData['merchant_id']:0;
        // 错误状态
        $orderType = isset($passData['order_type'])?$passData['order_type']:'success';
        // 错误信息
        $errMsg = isset($passData['msg'])?$passData['msg']:'ok';

        $orderType = trim($orderType);
        $money = sprintf("%.2f",$money);


        // 判断金额
        if ( empty($money) ){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '金额不存在'
            );

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 判断错误信息
        if ( $orderType != 'success'){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '订单创建错误:'.$errMsg
            );

            $order = transferredMeaningChineseLibrary($order);
            $err['status'] = 5;
            $err['err_msg'] = $errMsg;

            // 错误信息
            $errArr = json_decode($errMsg, true);

            if ( isset($errArr['code']) && $errArr['code'] == 2014 ){

                $accountData = model('PayOrders')->where(['order_no' => $order])->field('merchant_id,channel_id,unit_id,merchant_account_id')->find();

                $accountsUpdatedata['last_off_desc'] = '收款笔数上限';
                $accountsUpdatedata['is_receiving'] = '2';
                $accountsUpdatedata['confirm_ip_status'] = '0';
                $accountsUpdatedata['is_training'] = 0;
                model('MerchantsAccounts')->where(['id' => $accountData['merchant_account_id']])->update($accountsUpdatedata);

                // 删除池子
                (new Account())->updataMerchantPool($accountData['unit_id'],$accountData['merchant_id'], $accountData['channel_id'], $accountData['merchant_account_id'], 'off');
            }

            // 更新
            model('PayOrders')->where(['order_no' => $order, 'status' => 1])->update($err);

            return Gateway::sendToClient($client_id, json_encode($resArr));
        }

        // 是否主通道
        $nailType = model('MerchantsAccounts')->where([ 'channel_id' => 12, 'receipt_name' => $key_id,'merchant_id'=>$merchant_id])->field('id,nail_type')->find();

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
        if ( $nailType['nail_type'] == 2){
            $resArr = array(
                'type'        => $type,
                'code'        => 404,
                'messageuuid' => $messageuuid,
                'msg'         => '副通道过滤'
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
            $inData['account_id'] = $nailType['id'];
            $inData['bizId'] = $bizId;
            $inData['money'] = $money;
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
            $uData['account_id'] = $nailType['id'];
            $uData['money'] = $money;

            $nid = model('NailPayUrl')->where($where)->update($uData);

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