<?php
/**
 * @Author Quincy  2019/1/18 下午5:17
 * @Note   获取可用通道的服务接口
 */

namespace app\common\service;

use think\Model;
use lib\Redis;

class Account extends Model
{
    private  $redis = null;
    //自定义初始化
    protected function initialize()
    {
        //需要调用`Model`的`initialize`方法
        parent::initialize();
        $this->redis = RedisService::getInstance();
        if ($this->redis->status !== true) {
            echo (json_encode(['code'=>0,'msg'=>'未连接redis'],JSON_UNESCAPED_UNICODE));die;
        }
        // if(!extension_loaded('Redis')){
        //     echo  json_encode(['code'=>0,'msg'=>'找不到Redis扩展'],JSON_UNESCAPED_UNICODE);die;
        // }

        // //连接 实例redis
        // $this->redis = new Redis([
        //     'host' => config('redis.hostname'),
        //     'port' => config('redis.hostport'),
        //     'pwd' => config('redis.pwd'),
        // ]);
        // //选择数据库
        // if (config('redis.database')) {
        //     $this->redis->select(config('redis.database'));
        // }
        // else {
        //     $this->redis->select(1);
        // }
        
    }


    /**
     * @Author Quincy  2019/1/19 上午10:14
     * @Note   根据算法类型 获取可用的收款账户信息
     *
     * @param $type 算法类型
     *
     * @return array|false|mixed|\PDOStatement|string|Model
     */
    public function getAccount($type, $channelId, $amount )
    {
        $rule = new Rule();

        switch ($type) {
            case 'random':
                $data = $rule->getRandom($channelId);
                break;

            case 'mer_balance':
                $data = $rule->getMerBalance($channelId);
                break;
            case 'mer_weight':
                $data = $rule->getMerWeight($channelId);
                break;
            default:
                $data = $rule->getQueue($channelId, $amount );
                break;
        }

        return $data;
    }


    /**
     * @Author Quincy  2019/1/19 上午10:14
     * @Note   根据算法类型 获取可用的收款账户信息
     *
     * @param $type 算法类型
     *
     * @return array|false|mixed|\PDOStatement|string|Model
     */
    public function getAccountV($type, $amount ,$ctype='',$version='')
    {
        $rule = new Rule();

        switch ($type) {
            case 'random':
                //$data = $rule->getRandom($channelId);
                break;

            case 'mer_balance':
                // $data = $rule->getMerBalance($channelId);
                break;
            case 'mer_weight':
                // $data = $rule->getMerWeight($channelId);
                break;
            default:
                $data = $rule->getQueueV($amount ,$ctype,$version);
                break;
        }

        return $data;
    }


    /** 轮询算法，整合 版本
     * @author xi 2019/3/21 14:51
     * @Note
     * @param $trainingType 轮训算法类型
     * @param $version  下单接口版本
     * @param $userInfo  下单用户信息
     * @param $amount  下单金额
     * @param $channelId  类型通道id
     * @param $channelType  通道类型
     * @return array
     */
    public function getPoolAccount($unitId, $trainingType,$userInfo,$amount,$channelId='0',$channelType='',$training='')
    {
        $unitId = ($unitId=='-1') ? 0 : $unitId;
        $training = empty($training) ? 1 : $training;
        $rule = new Rule();

        switch ($trainingType) {
            case 'random':
                //$data = $rule->getRandom($channelId);
                break;

            case 'mer_balance':
                // $data = $rule->getMerBalance($channelId);
                break;
            case 'mer_weight':
                // $data = $rule->getMerWeight($channelId);
                break;
            default:
                $data = $rule->getQueueAccount($unitId,$userInfo,$amount,$channelId,$channelType,$training);
                break;
        }

        return $data;
    }

    public function solidCodeNotFloat($unitId,$userInfo,$amount,$channelId){
        $unitId = ($unitId=='-1') ? 0 : $unitId;
        $rule = new Rule();
        return $rule->solidCodeNotFloat($unitId,$userInfo,$amount,$channelId);
    }


    /** 更新轮训池
     * @author xi 2019/2/16 14:47
     * @Note
     * @param $unitId 平台ID
     * @param $merchantId 码商ID
     * @param $channelId 通道类型ID
     * @param $accountId 通道ID
     * @param $type 操作类型 on 开启网关 off  关闭网关
     * @param $tariningType common 进入公共池 self 不加入公共池
     */
    public function updataMerchantPool($unitId,$merchantId,$channelId,$accountId,$type,$tariningType='common'){
        $unitId = ($unitId=='-1') ? 0 : $unitId;

        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        $rule = new Rule();

        switch ($type) {
            case 'on'://开启网关
                $rule->merchantPoolOn($unitId,$merchantId,$channelId,$accountId,$tariningType);
                break;
            case 'off'://关闭网关
                $rule->merchantPoolOff($unitId,$merchantId,$channelId,$accountId);
                break;
        }

    }


    /**  更新码商余额池 的码商余额
     * @author xi 2019/2/17 14:48
     * @Note
     * @param $merchantId   码商ID
     * @param $money   变更的金额
     * @param $type   操作类型
     */
    public function updataMerchantBalancePool($unitId,$merchantId,$money,$type){
        $unitId = ($unitId=='-1') ? 0 : $unitId;
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        if( $money <= 0 ){
            return;
        }

        $rule = new Rule();

        switch ($type) {
            case 'add'://更新redis池 码商余额 hash  增加
                $rule->MerchantBalancePoolAdd($unitId,$merchantId,$money);
                break;
            case 'reduce'://更新redis池 码商余额 hash  减少
                $rule->MerchantBalancePoolReduce($unitId,$merchantId,$money);
                break;
        }
    }

    /** 更新回调成功订单队列池
     * @author xi 2019/2/19 14:52
     * @Note
     * @param $orderId
     * @param $type
     */
    public function payOrderIsBalance($orderId,$type){
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        $rule = new Rule();

        switch ($type) {
            case 'add'://更新redis结算对接
                $rule->payOrderIsBalanceAdd($orderId);
                break;
            case 'del'://更新redis结算对接
                $rule->payOrderIsBalanceDel($orderId);
                break;
        }
    }

    /** 加入redis日志
     * @author xi 2019/3/19 12:56
     * @Note
     * @param $data
     */
    public function addLog($data){
        $this->redis->lPush('list_account_log',$data);
    }


    /** 通道类型总开关，更新类型通道池
     * @author xi 2019/3/19 14:29
     * @Note
     * @param $channelId
     * @param $type
     * @param $action
     */
    public function channelPool($channelId,$type,$action){
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        $rule = new Rule();

        switch ($action) {
            case 'On':////开启类型通道

                $res = $rule->channelPoolOn($channelId,$type);
                break;
            case 'Off'://关闭类型通道
                $res =  $rule->channelPoolOff($channelId,$type);
                break;
        }
        //p($res);
    }


    /** 更新用户指定码商关系池
     * @author xi 2019/3/21 11:47
     * @Note
     * @param $userId
     * @param $merchantId
     * @param $action
     */
    public function designationPool($unitId,$userId,$merchantId,$action){
        $unitId = ($unitId=='-1') ? 0 : $unitId;
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }
        $rule = new Rule();

        switch ($action) {
            case 'On':////开启类型通道
                $res = $rule->designationPoolOn($unitId,$userId,$merchantId);
                break;
            case 'Off'://关闭类型通道
                $res =  $rule->designationPoolOff($unitId,$userId,$merchantId);
                break;
        }
    }

    /** 更新未结算金额
     * @author xi 2019/4/12 14:59
     * @Note
     * @param $merchantId
     * @param $money
     * @param $action
     */
    public function orderBalance($unitId,$merchantId,$money,$action){
        if(!$unitId) return false;
        $unitId = ($unitId=='-1') ? 0 : $unitId;
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }
        $rule = new Rule();

        switch ($action) {
            case 'On':////增加
                $res = $rule->merchantOrderBalanceOn($unitId,$merchantId,$money);
                break;
            case 'Off'://减少
                $res =  $rule->merchantOrderBalanceOff($unitId,$merchantId,$money);
                break;
        }
    }


    /** 记录订单金额
     * @author xi 2019/4/12 14:59
     * @Note
     * @param $orderId
     * @param $money
     * @param $action
     */
    public function orderAmount($orderId,$action){

        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }
        $res = false;
        $rule = new Rule();

        switch ($action) {
            case 'Add':////增加
                $res = $rule->OrderAmountOn($orderId);
                break;
            case 'Reduce'://减少
                $res =  $rule->OrderAmountOff($orderId);
                break;
        }
        return $res;
    }


    /** 清楚redis 所有key
     * @author xi 2019/3/27 11:05
     * @Note
     */
    public function claerAllKeys($unitId=''){
        if(!$unitId) return false;
        $unitId = ($unitId=='-1') ? 0 : $unitId;

        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        // 查找所有runoob开头的key  KEYS runoob*
        $keyArray = $this->redis->keys('u'.$unitId);
        foreach($keyArray as $k=>$v){
            //执行删除
            $this->redis->del($v);
        }

        //清除所有的key
        //$this->redis->flushdb();
    }

    /**  银行卡转银行卡，轮训算法
     * @author xi 2019/7/15 20:39
     * @Note
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $training
     * @return bool
     */
    public function getPoolAccount42($bankDesc,$unitId,$userInfo,$amount,$training){
        if(!$unitId) return false;
        $unitId = ($unitId=='-1') ? 0 : $unitId;

        $rule = new Rule();

        $return = $rule->getQueueAccount42($bankDesc,$unitId,$userInfo,$amount,$training);

        return $return;
    }

    /** 银行卡转银行卡-单通道测试
     * @author xi 2019/7/17 12:54
     * @Note
     * @param $bankDesc
     * @param $unitId
     * @param $userInfo
     * @param $amount
     * @param $accountId
     * @param $merchantId
     * @return bool
     */
    public function getPoolAccountTest42($bankDesc,$unitId,$userInfo, $amount, $accountId,$merchantId){
        if(!$unitId) return false;
        $unitId = ($unitId=='-1') ? 0 : $unitId;

        $rule = new Rule();

        $return = $rule->getQueueAccountTest42($bankDesc,$unitId,$userInfo, $amount, $accountId,$merchantId);

        return $return;
    }

    /** 根据unitId清除所有的key
     * @param $unitId
     * @return bool
     */
    public function flushdb($unitId){
        if(!$unitId) return false;
        $unitId = ($unitId=='-1') ? 0 : $unitId;

        $rule = new Rule();
        $rule->flushdb($unitId);
        return true;
    }


    /** 手动补单没有返回 success，加入回调队列，强制回调三次
     * @author xi 2019/9/10 11:42
     * @Note
     * @param $orderId
     * @param $action
     * @return mixed
     */
    public function makeUpOrderCallback($orderId,$action){
        $rule = new Rule();

        switch ($action) {
            case 'Add':////增加
                $res = $rule->makeUpOrderCallbackAdd($orderId);
                break;
            case 'Reduce'://减少
                $res =  $rule->makeUpOrderCallbackReduce($orderId);
                break;
        }
        return $res;

    }

    /** api 提现key，用来限制提现的申请时间限制
     * @author xi 2019/9/18 11:41
     * @Note
     */
    public function withdrawalTimeKey($userId){
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }

        $rule = new Rule();
        $return = $rule->withdrawalTimeKey($userId);
        return $return;
    }

    /**
     * @Note: 支付宝实时码和支付宝跑分固码每天只能收10笔，成功10笔就下线
     * @User: LvGang <920078259@qq.com>
     * @Data: 2019/10/7 18:35
     * @param $accountId    账号id
     * @param $channelId    通道id
     * @return bool
     */
    public function autoOffline($accountId, $channelId)
    {

        if (in_array($channelId, [1, 16])) {
            $key = date('Ymd') . '_account_' . $accountId;
            $exists = $this->redis->exists($key);

            // 如果存在，逻辑处理。否则设置值为1
            if ($exists) {
                $times = $this->redis->get($key);
                if ($times < 9) {
                    $second = $times + 1;
                    $this->redis->set($key, $second, 86400);
                } else {
                    // 下线处理
                    $accounts = model('MerchantsAccounts')
                        ->where(['id' => $accountId])
                        ->field('id,merchant_id,channel_id,unit_id')
                        ->find();

                    model('MerchantsAccounts')
                        ->where(['id' => $accountId])
                        ->update([
                            'is_receiving' => 2,
                            'is_training' => 0
                        ]);

                    $this->updataMerchantPool($accounts['unit_id'], $accounts['merchant_id'], $accounts['channel_id'], $accounts['id'], 'off');

                }
            } else {

                $this->redis->set($key, 1, 86400);
            }
        }

        return true;
    }


    /** 提现抢单池
     * @author xi 2019/9/19 17:19
     * @Note
     * @param $id
     * @param $money
     * @param $type
     * @param $amount
     * @return bool|void
     */
    public function withdrawalId($id,$money,$type,$amount=0){
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }
        $res = false;
        $rule = new Rule();

        switch ($type) {
            case 'Insert':////插入新数据
                $res = $rule->withdrawalIdPoolInsert((int)$id,(float)$money,$amount);
                break;
            case 'Add':////增加
                $res = $rule->withdrawalIdPoolAdd((int)$id,(float)$money,(float)$amount);
                break;
            case 'Reduce'://减少
                $res =  $rule->withdrawalIdPoolReduce((int)$id,(float)$money);
                break;
            case 'Del'://删除
                $res =  $rule->withdrawalIdPoolDel((int)$id,(float)$money);
                break;
        }
        return $res;
    }

    /** 判断 是否刷新
     * @author xi 2019/9/26 14:14
     * @Note
     * @return bool|void
     */
    public function noDealOrder(){
        if($this->redis->status!==true){
            //redis 异常
            //todo 通知管理员
            return;
        }
        $rule = new Rule();
        $return = $rule->noDealOrderKey();
        return $return;
    }

    /** 获取钙通道池数量
     * @author xi 2019/11/28 15:15
     * @Note
     * @param $unitId
     * @param $channelId
     * @param $merchantId
     * @return mixed
     */
    public function merchantAccountCount($unitId,$channelId,$merchantId){
        return $this->redis->lLen('u'.$unitId.'_'.'list_account_pool_'.$merchantId.'_'.$channelId);
    }


}
