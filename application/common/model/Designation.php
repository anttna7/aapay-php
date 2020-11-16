<?php
/**
 * 码商表
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2019/1/3 0003
 * Time: 16:42
 */

namespace app\common\model;

use think\Model;
use lib\GoogleAuth;
use think\Exception;

class Designation extends Model
{

    /**
     * @author xi
     * 模型关联 user_banks
     */
    public function merchant()
    {
        return $this->belongsTo('Merchants', 'merchant_id', 'id');
    }

    /** 随机获取指定码商通道列表
     * @author xi 2019/2/21 14:47
     * @Note
     * @param $userId
     * @param $channelId
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getThisMerchant($userId,$channelId,$amount){
        $time = time()-30;
        $isParentId = 0;

        // 判断是否子商户
        $parentId = model('Users')->where('id',$userId)->value('agent_id');

        $where = ['user_id'=>$userId,'balance'=>['>',$amount]];
        if ($parentId){
            //存在父码商
            $isParentId = 1;
            $where['mb.merchant_id'] = $parentId;
        }

        //查找所有指定的码商
        $merchantList = $this->alias('d')
            ->join('ln_merchants_balance mb','mb.merchant_id = d.merchant_id')
            ->where($where)
            //->fetchSql(true)
            ->select();

        $accountList = [];
        if(!empty($merchantList)) {
            foreach ($merchantList as $k => $v) {

                //查找在线的通道
                $list = model('MerchantsAccounts')
                    ->alias('ma')
                    ->join('ln_merchants_accounts_data mad', 'mad.merchant_account_id = ma.id')
                    ->where(['ma.merchant_id' => $v['merchant_id'],'ma.is_receiving' => 1, 'ma.channel_id' => $channelId, 'mad.active_time' => ['>', $time], 'ma.parent_id' => 0])
                    ->select();

                //通道在线加入通道池
                if (!empty($list)) {
                    foreach ($list as $lk => $lv) {
                        $accountList[] = $lv;
                    }
                }

            }
        }

        if(empty($accountList)){
            return ['code'=>0,'msg'=>'fail','is_parent_id'=>$isParentId];
        }

        //随机获取一条通道 index
        $keys = array_rand($accountList,1);


        //print_r($accountList[$dataK]);die;
        return ['code'=>1,'data'=>$accountList[$keys],'msg'=>'success','is_parent_id'=>$isParentId];
    }


    /** 随机获取指定码商通道列表 v1.0.3
     * @author xi 2019/2/21 14:47
     * @Note
     * @param $userId
     * @param $amount
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function getThisMerchantV($payType,$userId,$amount){
        $time = time()-30;
        $isParentId = 0;

        // 判断是否子商户
        $parentId = model('Users')->where('id',$userId)->value('agent_id');

        $where = ['user_id'=>$userId,'balance'=>['>',$amount]];
        if ($parentId){
            //存在父码商
            $isParentId = 1;
            $where['mb.merchant_id'] = $parentId;
        }

        //查找所有指定的码商
        $merchantList = $this->alias('d')
            ->join('ln_merchants_balance mb','mb.merchant_id = d.merchant_id')
            ->where($where)
            //->fetchSql(true)
            ->select();

        $accountList = [];
        if(!empty($merchantList)) {
            foreach ($merchantList as $k => $v) {

                //查找在线的通道
                $list = model('MerchantsAccounts')
                    ->alias('ma')
                    ->join('ln_merchants_accounts_data mad', 'mad.merchant_account_id = ma.id')
                    ->join('ln_channels c', 'c.id = ma.channel_id')
                    ->where(['ma.merchant_id' => $v['merchant_id'],'ma.is_receiving' => 1,'c.type'=>$payType, 'c.switch' => 1,'c.min_amount'=>['<=',$amount], 'c.max_amount'=>['>=',$amount], 'mad.active_time' => ['>', $time], 'ma.parent_id' => 0])
                    ->select();

                //通道在线加入通道池
                if (!empty($list)) {
                    foreach ($list as $lk => $lv) {
                        $accountList[] = $lv;
                    }
                }

            }
        }

        if(empty($accountList)){
            return ['code'=>0,'msg'=>'fail','is_parent_id'=>$isParentId];
        }

        //随机获取一条通道 index
        $keys = array_rand($accountList,1);


        //print_r($accountList[$dataK]);die;
        return ['code'=>1,'data'=>$accountList[$keys],'msg'=>'success','is_parent_id'=>$isParentId];
    }

}