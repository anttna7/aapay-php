<?php
/**
 * @author Mr.zhou
 * 码商帐户订单数据
 * Class ReceivingAccount
 * @package app\member\model
 */
namespace app\common\model;

use traits\model\SoftDelete;

class MerchantsAccountsData extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';
}