<?php
/**
 * @Author Quincy  2019/1/7 下午4:11
 * @Note 无匹配订单模型
 */

namespace app\common\model;


class PayNomatchOrders extends BaseModel
{
    public function getChannelIdAttr($value)
    {
        $row = db('channels')->where(['id'=>$value])->field('name')->find();
        return $row['name'];
    }
    public function getMoneyAttr($value)
    {
        return number_format($value,2,'.','');
    }

    public function getCallbackStatusStrAttr($value,$data)
    {
        $arr = $this->config['nomatch_callback_status'];
        if (array_key_exists($data['callback_status'], $arr)){
            return $arr[$data['callback_status']];
        }
        return $data['callback_status'];
    }


    //模型查询范围 系统订单号
    public function scopeNo($query, $orderNo)
    {
        if ($orderNo) {
            $query->where('order_no','=',$orderNo);
        }
        return $query;
    }
    
    public function scopeChannel($query, $channelId)
    {
        if ($channelId) {
            $query->where('channel_id','=',$channelId);
        }
        return $query;
    }
    //实付
    public function scopeMoney($query, $money)
    {
        if ($money) {
            $money = number_format($money,3,'.','');
            $query->where('money','=',$money);
        }
        return $query;
    }

    //订单状态
    public function scopeStatus($query, $callbackStatus)
    {
        if ($callbackStatus) {
            $query->where('callback_status','=',$callbackStatus);
        }
        return $query;
    }

    //创建时间
    public function scopeTime($query,$startTime,$endTime)
    {
        if ($startTime && $endTime) {
            $query->where('create_time','>' ,$startTime)->where('create_time','<' ,$endTime);
        }
        return  $query;
    }

    //盘口用户名
    public function scopeUser($query, $userId)
    {
        if ($userId) {
            $query->where('user_id','=',$userId);
        }
        return $query;
    }

    //码商id
    public function scopeMerchant($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id','=',$merchantId);
        }
        return $query;
    }

    //码商用户账户merchant_account_id
    public function scopeAccount($query, $accountId)
    {
        if ($accountId) {
            $query->where('merchant_account_id','=',$accountId);
        }
        return $query;
    }

    /**
     * @Author Quincy  2019/1/9 上午10:50
     * @Note 一对一 订单对应回调表
     * @return \think\model\relation\HasOne
     */
    public function assists()
    {
        return $this->hasOne('PayNomatchOrderAssists','order_no','order_no');
    }

    public function user()
    {
        return $this->hasOne('Users','id','user_id');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:54
     * @Note    一对一 订单对应码商用户表
     * @return \think\model\relation\HasOne
     */
    public function merchants()
    {
        return $this->hasOne('Merchants','id','merchant_id');
    }

    /**
     * @Author Quincy  2019/1/9 上午10:54
     * @Note    一对一 订单对应码商收款账户表
     * @return \think\model\relation\HasOne
     */
    public function accounts()
    {
        return $this->hasOne('MerchantsAccounts','id','merchant_account_id');
    }

    //处理无匹配订单
    public function suppleNomatchOrder($order)
    {
        try{
            $orderRes = db('pay_nomatch_orders')->where(['id'=>$order['id']])->update(['callback_status'=>2,'update_time'=>time()]);
            if($orderRes === false) exception('更新无匹配订单表失败');

            addAdminLog('补单成功，订单号：' . $order['order_no'], 'action'); // 写日志

            return ['code'=>1, 'msg'=>'success'];
        }catch(\Exception $e){
            return ['code'=>0,'msg'=>$e->getMessage()];
        }

    }

}