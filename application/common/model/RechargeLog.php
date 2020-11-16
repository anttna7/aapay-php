<?php
namespace app\common\model;
use traits\model\SoftDelete;

class RechargeLog extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    /** 模型关联 merchants
     * @author xi 2019/5/16 21:15
     * @Note
     * @return \think\model\relation\BelongsTo
     */
    public function merchants(){
        return $this->hasOne('Merchants','id','merchant_id');
    }

    public function getStatusStrAttr($key, $value)
    {
        $str = '';
        if ($value['status'] == 1) {
            $str = '已处理下发';
        } elseif ($value['status'] == 2) {
            $str = '驳回或者过期未处理';
        } else {
            $str = '未处理';
        }
        return $str;
    }

    public function getUpdateTimeAttr($key, $value)
    {
        return empty($value['update_time']) ? '' : date('Y-m-d H:i:s', $value['update_time']);
    }

    /**
     * 根据平台id统计所有码商预充值总分
     * @author LvGang 2019/5/30 0030 15:25 AA支付 <858887906@qq.com>
     * @param bool $unitId
     * @return float|int
     */
    public function sumBalance($unitId = false)
    {

        $where = ['status' => 0];

        return $this->UnitId($unitId)->where($where)->sum('money');
    }


}
