<?php
/**
 * @author Mr.zhou
 * 码商充值明细模型
 * Class MerchantsRecharge
 * @package app\member\model
 */

namespace app\common\model;

class MerchantsRecharge extends BaseModel{
    public function getPayTimeAttr($value)
    {
        if($value){
            return date('Y-m-d H:i:s',$value);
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
}