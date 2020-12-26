<?php
/**
 * @User LvGang  2019/1/15 0015 16:28
 * @Note 费率设置表
 */

namespace app\common\model;

class Rates extends BaseModel
{

    protected $_type = [
        1   => 'merchant_id',
        2   => 'user_id',
        3   => 'agent_id'
    ];

    public function scopeType($query, $type)
    {
        if ($type) {
            $query->where('type','=',$type);
        }
        return $query;
    }

    public function scopeMerchantId($query, $merchantId)
    {
        if ($merchantId) {
            $query->where('merchant_id',$merchantId);
        }

        return $query;
    }

    /**
     * 获取码商、盘口的费率
     * @author LvGang 2019/3/11 0011 21:28 AA支付 <858887906@qq.com>
     * @param int $id       用户id
     * @param int $type     1码商 2盘口 3代理
     * @return array
     */
    public function getUsersRates($id = 0, $type = 1)
    {

        $param = $this->_type[$type];
        $rates = $this->where(['type' => $type, $param => $id])->select();
        $channels = model('Channels')->where('switch', 1)->column('name, rate, is_float', 'id');

        if (!empty($channels) && !empty($rates)) {
            $channels = collection($channels)->toArray();
            foreach ($channels as $k => $v) {
                foreach ($rates as $kk => $vv) {
                    if ($k == $vv['channel_id']) {
                        $channels[$k]['rate'] = $vv['rate'];
                        $channels[$k]['is_float'] = $vv['is_float'];
                    }
                }
            }
        }

        return $channels;
    }

}