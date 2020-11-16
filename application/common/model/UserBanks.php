<?php
namespace app\common\model;
use app\common\model\BaseModel;
use think\Paginator;
use traits\model\SoftDelete;

/**
 * 用户体现model
 * Class UserWithdrawal
 * @package app\member\model
 */
class UserBanks extends BaseModel
{

    use SoftDelete;
    protected $deleteTime = 'delete_time';
    protected $defaultSoftDelete = 0;

    public $config;
    /**
     * author 群
     * 模型自动根据字典，新增 字段_str
     */
    public function initialize()
    {
        //加载字典
        parent::initialize();
        $this->config = config('dictionary');
    }

    /**
     * getBankTypeAttr
     * 修改bank_type 字段对应中文
     */
    /*
    public function getBankTypeAttr($value)
    {
        $status = [
            1 => '支付宝转帐',
            2 => '支付宝固码',
            3 => '微信',
            4 => '银行卡'
        ];
        return $status[$value];
    }
    */

    /**
     * author 群
     * 模型自动根据字典，新增 字段_str
     */
    public function getBankTypeStrAttr($value, $data)
    {
        $arr = $this->config['bank_type'];
        //print_r($data);die;
        //判断键值是否存在
        if(array_key_exists($data['bank_type'],$arr)){

            return $arr[$data['bank_type']];
        }
        return $value;
        //return $this->config['withdraw_order_status'][$data['status']];
    }
    /**
     * 模型关联 banks
     */
    public function banks()
    {
        return $this->belongsTo('Banks', 'bank_id', 'id');
    }


    /**查找用户的收款账户
     * @author xi 2019/1/8 17:36
     * @Note $type 类型
     */
    public function userBankList($type){
        //登录信息
        $user = session('users');
        //dump($user);die;
        $blist = $this->where(['user_id'=>$user['id'],'bank_type'=>$type])->select();
        if($blist){
            return $blist;
        }
        return false;
    }

    /**获取指定id的收款账户信息
     * @author xi 2019/1/8 17:36
     * @Note $id 账户id
     */
    public function userBankId($id){

        $info = $this->get($id);
        if($info){
            return $info;
        }
        return false;
    }


    /**
     * @author xi 2019/1/5 14:51
     * @param $query  $userid 商户id
     * @return mixed
     */
    public function scopeUserId($query, $userid)
    {
        //创建条件 执行查询
        if ($userid) {
            $query->where('user_id', $userid);
        }

        return $query;
    }

    /** 删除方法
     * @author xi 2019/6/28 12:03
     * @Note
     * @param $query
     * @return mixed
     */
    public function del($id){
        return $this::destroy($id);
    }

}
?>
