<?php
namespace app\common\model;
use traits\model\SoftDelete;

class RechargeAccounts extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    public function banks()
    {
        return $this->hasOne('Banks', 'id', 'bank_id')->field('id, name, bank_id');
    }


}
