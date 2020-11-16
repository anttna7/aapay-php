<?php
/**
 * @User Mr.zhou  2019/1/16 14:54
 * @Note 码商余额明细表
 */

namespace app\common\model;


class MerchantsBalanceRecords extends BaseModel
{

    /** 插入余额变动记录
     * @author xi 2019/1/25 14:31
     * @Note
     * @param $data
     * @return int|string
     */
    public function userBalance($data){
        return $this->insertGetId($data);
    }

    public function getSceneStrAttr($value, $data)
    {
        $arr = $this->config['user_record_scene'];

        if(array_key_exists($data['scene'],$arr)){
            return $arr[$data['scene']];
        }
        return $value;
    }

    public function getTypeStrAttr($value, $data)
    {
        $arr = $this->config['user_record_type'];
        if(array_key_exists($data['type'], $arr)){
            return $arr[$data['type']];
        }
        return $value;
    }

    public function getCreateTimeAttr($value)
    {

        if($value){
            return date('Y-m-d H:i:s', $value);
        }
        return '';
    }

    //码商用户merchant_id
    public function scopeMerchant($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id','=',$merchantId);
        }
        return $query;
    }

    //兼容盘口的查询
    public function scopeUserId($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id','=',$merchantId);
        }
        return $query;
    }

    public function scopeType($query, $type)
    {
        if ($type) {
            $query->where('type','=',$type);
        }
        return $query;
    }

    public function scopeScene($query, $scene)
    {
        if ($scene) {
            $query->where('scene','=',$scene);
        }
        return $query;
    }

    public function scopeUnitId($query, $unitId)
    {
        if ($unitId) {
            return $query->where('unit_id', $unitId);
        }
        return $query;
    }

    public function scopeTime($query, $startTime, $endTime)
    {
        if ($startTime && $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $query->where('create_time','>=' ,$startTime)->where('create_time','<=' ,$endTime);
        }
        return $query;
    }

    /**
     * 新增数据
     * @author LvGang 2019/2/25 0025 17:19 AA支付 <85***8887906@qq.com>
     * @param $data     录入的数据
     * @return int|string
     */
    public function addData($data)
    {
        $data['create_time'] = time();
        return $this->insertGetId($data);
    }

}