<?php
/**
 * @Author Quincy  2019/1/5 下午7:54
 * @Note 码商渠道收款统计
 */

namespace app\common\model;
use traits\model\SoftDelete;

class MerchantsAccountsAnalyzes extends BaseModel {

    use SoftDelete;
    protected $deleteTime = 'delete_time';
    public function getChannelIdAttr($value)
    {
        return $this->config['pay_type'][$value];
    }

    //码商id
    public function scopeMerchant($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id','=',$merchantId);
        }
        return $query;
    }



}
