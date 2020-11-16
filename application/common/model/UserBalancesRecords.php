<?php
/**
 * @User LvGang  2019/1/16 0016 17:17
 * @Note    用户余额明细表
 */

namespace app\common\model;


class UserBalancesRecords extends BaseModel
{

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

    /** 插入余额变动记录
     * @author xi 2019/1/25 14:31
     * @Note
     * @param $data
     * @return int|string
     */
    public function userBalance($data){
        return $this->insertGetId($data);
    }


    public function getMoneyAttr($value)
    {
        return number_format($value,2,'.','');
    }

    public function getBeforeMoneyAttr($value)
    {
        return number_format($value,2,'.','');
    }

    public function getAfterMoneyAttr($value)
    {
        return number_format($value,2,'.','');
    }

    public function scopeUserId($query, $userId)
    {
        if ($userId) {
            $query->where('user_id','=',$userId);
        }
        return $query;
    }

    public function scopeScene($query, $scene)
    {
        if ($scene) {
            $query->where('scene', '=', $scene);
        }
        return $query;
    }

    public function scopeType($query, $type)
    {
        if ($type) {
            $query->where('type', '=', $type);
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
     * 新增数据     新增数据统一用这个 上面的 userBalance 弃用
     * @author LvGang 2019/2/26 0026 18:57 AA支付 <8588***87906@qq.com>
     * @param $data
     * @return int|string
     */
    public function addData($data){
        $data['create_time'] = time();
        return $this->insertGetId($data);
    }


}