<?php
namespace app\common\model;
use app\common\model\BaseModel;
use think\Paginator;

/**
 * 用户体现model
 * Class UserWithdrawal
 * @package app\member\model
 */
class Banks extends BaseModel
{

    /** 获取所有银行列表
     * @author xi 2019/1/15 13:43
     * @Note
     * @return list
     */
    public function bankList(){
        return $this->where(['switch'=>1])
            -> orderRaw('convert(name using gbk)')
            -> select();
    }

}
?>
