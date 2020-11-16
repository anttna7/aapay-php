<?php
/**
 * @author xi 2019/1/25 10:57
 * @Note
 */
namespace app\common\model;
use app\common\model\BaseModel;
use traits\model\SoftDelete;
use think\Paginator;

class UserWithdrawalRecords extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    /** 插入提现操作记录
     * @author xi 2019/1/25 11:01
     * @Note
     * @return bool
     */
    public function addRecord($data){
        $id = $this->insertGetId($data);
        if($id){
            return true;
        }else{
            return false;
        }

    }

    public function merchant(){
        return $this->belongsTo('Merchants', 'merchant_id', 'id');
    }

    public function user(){
        return $this->belongsTo('Users', 'user_id', 'id');
    }

}
