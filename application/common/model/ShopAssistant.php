<?php
namespace app\common\model;

use think\Model;
use traits\model\SoftDelete;

/**
 * 店员通
 * Class ShopAssistant
 * @package app\member\model
 */
class ShopAssistant extends Model
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';


    /** 三方固码-添加登录账号
     * @author xi 2019/7/31 10:56
     * @Note
     * @param $data
     * @return bool
     */
    public function addCodeName($data,$accountId){
        if(isset($data['passwd']) && isset($data['receipt_name']) && $data['receipt_name'] && $data['passwd']){
            $addData = [
                'merchant_id'=>$data['merchant_id'],
                'nick' => $data['name'],
                'type' => 0,
                'bind_id' => $accountId,
                'username'=>$data['receipt_name'],
                'password'=>$data['passwd'],
                'receipt_confirmation'=>1,
                'is_bind'=>0,
            ];
            $iid = $this->insertGetId($addData);
            if($iid){
                return true;
            }
        }
        return false;
    }

    /** 三方固码-修改登录账号
     * @author xi 2019/7/31 11:09
     * @Note
     * @param $data
     * @param $username
     * @param $merchantId
     * @return bool
     */
    public function editCodeName($data,$username,$merchantId){

        if(isset($data['passwd']) && isset($username) && $username && $data['passwd']){
            $addData = [
                'nick' => $data['name'],
                'password'=>$data['passwd'],
            ];
            $iid = $this->update($addData,['bind_id'=>$data['id'],'username'=>$username,'merchant_id'=>$merchantId]);
            if($iid){
                return true;
            }
        }
        return false;
    }

}
