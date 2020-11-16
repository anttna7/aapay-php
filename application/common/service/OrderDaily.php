<?php
/**
 * @Author Quincy  2019/1/29 下午4:03
 * @Note
 */

namespace app\common\service;

use app\common\service\Account;
use app\socket\controller\Api;

class OrderDaily
{

    public static function optDaily($orderNo)
    {
        $date = date('Y-m-d');
        // 已支付的正常订单才统计
        $order = model('PayOrders')->where(['order_no' => $orderNo, 'status' => 4, 'order_status' => 2])->find();
        if (!empty($order)) {
            $merchantId = $order['merchant_id'];
            $channelId = $order['channel_id'];
            $accountId = $order['merchant_account_id'];
            $userId = $order['user_id'];
            $money = $order['money'];
            $fee = $order['fees'];
            $unitId = $order['unit_id'];

            self::addData('plat',0,$date,$money,$fee,$channelId,$accountId, $unitId);

            if($merchantId){
                self::addData('merchant',$merchantId,$date,$money,$fee,$channelId,$accountId, $unitId);
            }

            if($userId){
                self::addData('user',$userId,$date,$money,$fee,$channelId,$accountId, $unitId);
            }
        }

    }

    /**
     * 录入/更新
     * AA支付 <858887906@qq.com>
     * @param $type
     * @param $dataId
     * @param $date
     * @param $money
     * @param $fee
     * @param $channelId
     * @param $accountId
     * @param $unitId
     */
    public static function addData($type,$dataId,$date,$money,$fee,$channelId,$accountId, $unitId)
    {

        $orderDailyMdl = model('OrderDaily');
        $where = ['user_type'=>$type,'date'=>$date];

        $row = $orderDailyMdl->where($where)->where(['money_type'=>'all'])->find();
        if(!$row){
            $addData = [
                'date'=>$date,
                'user_type'=>$type,
                'data_id'=>$dataId,
                'money_type'=>'all',
                'total_money'=>$money,
                'total_count'=>1,
                'total_fee'=>$fee,
                'create_time'=>time(),
                'unit_id' => $unitId
            ];
            $orderDailyMdl->insert($addData);

        }else{
            $money1 = (1000*$money + 1000*$row['total_money'])/1000;
            $fee1 = (1000*$fee + 1000*$row['total_fee'])/1000;
            $updateData = [
                'total_money'=>$money1,
                'total_count'=>(1+$row['total_count']),
                'total_fee'=>$fee1,
                'update_time'=>time()
            ];
            $orderDailyMdl->where($where)->where(['money_type'=>'all'])->update($updateData);
        }

        $chanRow = $orderDailyMdl->where($where)->where(['money_type'=>'channel','money_data_id'=>$channelId])->find();
        if(!$chanRow){
            $addData = [
                'date'=>$date,
                'user_type'=>$type,
                'data_id'=>$dataId,
                'money_type'=>'channel',
                'money_data_id'=>$channelId,
                'total_money'=>$money,
                'total_count'=>1,
                'total_fee'=>$fee,
                'create_time'=>time(),
                'unit_id' => $unitId
            ];
            $orderDailyMdl->insert($addData);

        }else{
            $money2 = (1000*$money + 1000*$chanRow['total_money'])/1000;
            $fee2 = (1000*$fee + 1000*$chanRow['total_fee'])/1000;
            $updateData = [
                'total_money'=>$money2,
                'total_count'=>(1+$chanRow['total_count']),
                'total_fee'=>$fee2,
                'update_time'=>time()
            ];
            $orderDailyMdl->where($where)->where(['money_type'=>'channel','money_data_id'=>$channelId])->update($updateData);
        }


        $accRow = $orderDailyMdl->where($where)->where(['money_type'=>'account','money_data_id'=>$accountId])->find();
        if(!$accRow){
            $addData = [
                'date'=>$date,
                'user_type'=>$type,
                'data_id'=>$dataId,
                'money_type'=>'account',
                'money_data_id'=>$accountId,
                'total_money'=>$money,
                'total_count'=>1,
                'total_fee'=>$fee,
                'create_time'=>time(),
                'unit_id' => $unitId
            ];
            $orderDailyMdl->insert($addData);

        }else{
            $money3 = (1000*$money + 1000*$accRow['total_money'])/1000;
            $fee3 = (1000*$fee + 1000*$accRow['total_fee'])/1000;
            $updateData = [
                'total_money'=>$money3,
                'total_count'=>(1+$accRow['total_count']),
                'total_fee'=>$fee3,
                'update_time'=>time()
            ];

            $orderDailyMdl->where($where)->where(['money_type'=>'account','money_data_id'=>$accountId])->update($updateData);

            // 收款账号详情
            $accountData = model('MerchantsAccounts')->where([ 'id'=>$accountId ])->field('receipt_name,max_money,channel_id,id,merchant_id,unit_id')->find();

            // 判断是否上限
            if ( $money3 > $accountData['max_money'] ){
                $accountsUpdatedata['last_off_desc'] = '回调检测通道收款达到上限';
                $accountsUpdatedata['is_receiving'] = '2';
                $accountsUpdatedata['confirm_ip_status'] = '0';
                $accountsUpdatedata['is_training'] = '0';
                model('MerchantsAccounts')->where([ 'id'=>$accountId ])->update($accountsUpdatedata);

                // 删除池子
                (new Account())->updataMerchantPool($accountData['unit_id'],$accountData['merchant_id'], $accountData['channel_id'], $accountData['id'], 'off');

                // 推送关闭网关到客户端
                (new Api())->lowerHairGatewayStatus($accountData['receipt_name']);
            }
        }

    }
}