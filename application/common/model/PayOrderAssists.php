<?php
/**
 * User: Quincy  2019/1/4 上午10:38
 * Note: 支付订单回调类
 */

namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;

class PayOrderAssists extends Model
{

    //use SoftDelete;
   // protected $deleteTime = 'delete_time';

    public function getCallbackTimeAttr($value)
    {
        if($value){
            return date('Y-m-d H:i:s',$value);
        }
        return '';
    }

}
