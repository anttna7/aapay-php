<?php
/**
 * @User LvGang  2019/1/14 0014 17:14
 * @Note 盘口收入统计表
 */

namespace app\common\model;
use traits\model\SoftDelete;

class UsersAccountsAnalyzes extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';
    /**
     * @author LvGang
     * @Note   统计盘口总收入
     * @return float|int
     */
    public function getTotalMoneyAttr($key, $value)
    {
        return $this->where(['user_id' => $value['user_id']])->sum('today_money');
    }

    /**
     * @author LvGang
     * @Note   统计盘口订单数
     * @return float|int
     */
    public function getTotalOrdersAttr($key, $value)
    {
        return $this->where(['user_id' => $value['user_id']])->sum('today_orders');
    }

}
