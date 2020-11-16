<?php
/**
 * @User Mr.zhou  2019/2/19 0009 17:26
 * @Note    记录通道次数 到达10关闭
 */

namespace app\common\model;

class AccountOffRecord extends BaseModel
{
    /**
     *
     * 记录加次数
     *
     * @param $accountId  通道ID
     */
    public function plusNumber($accountId){
        $bool = $this->where(['account_id'=>$accountId])->find();

        if ( empty($bool) ){
            // 准备插入数据
            $data['account_id'] = $accountId;
            $data['number'] = 1;

            $this->insert($data);

            return 1;
        }

        $data['number'] = $bool['number']+1;
        $data['channel_id'] = model('MerchantsAccounts')->where(['id' => $accountId])->value('channel_id');

        $this->where(['account_id'=>$accountId])->update($data);
    }

    /**
     *
     * 记录减次数
     *
     * @param $accountId  通道ID
     */
    public function reduceNumber($accountId){

        $data['number'] = 0;

        $this->where(['account_id'=>$accountId])->update($data);
    }
}