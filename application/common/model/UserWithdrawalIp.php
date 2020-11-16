<?php
/**
 * 用户提现model
 * Class UserWithdrawal
 * @package app\member\model
 */
namespace app\common\model;
use app\common\model\BaseModel;

class UserWithdrawalIp extends BaseModel
{


   // protected $insert = ['create_time' => time()];
   // protected $update = ['update_time' => time()];

    public function user(){
        return $this->hasOne('Users', 'id', 'user_id');
    }
}
