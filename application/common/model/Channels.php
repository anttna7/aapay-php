<?php
namespace app\common\model;

class Channels extends BaseModel
{

    /**
     * 状态转中文输出
     * @author LvGang 2019/3/8 0008 12:56 AA支付 <858887906@qq.com>
     * @return string
     */
    public function getSwitchStrAttr($key, $value)
    {
        return $value['switch'] == 1 ? '是' : '否';
    }

    /**  判断类型通道是否被禁止，否则返回通道信息
     * @author xi 2019/3/21 14:16
     * @Note
     * @param $channelId
     * @param $merchantId
     * @return bool|mixed
     */
    public function isMerchantChannel($channelId,$merchantId){
        $thisInfo = false;
        $channelList = $this->select();
        foreach($channelList as $k=>$v){
            if($v['id'] == $channelId){
                if(!($v['switch']==1)){
                    return false;
                }
            }

        }
        $is = model('MerchantsChannels')->where(['channel_id'=>$channelId,'merchant_id'=>$merchantId])->value('switch');
        // p($is.'|');
        if($is=='0'){
            return false;
        }
        return true;
    }

    // id查询
    public function scopeId($query, $id)
    {
        if ($id) {
            return $query->where('id', $id);
        }
        return $query;
    }

}
