<?php
/**
 * @author Mr.zhou
 * 码商收款账户模型
 * Class ReceivingAccount
 * @package app\member\model
 */
namespace app\common\model;

use traits\model\SoftDelete;

class MerchantsAccounts extends BaseModel
{
    use SoftDelete;
    protected $deleteTime = 'delete_time';

    /**
     * 码商添加收款账号
     * @param $data  插入的数据
     * @return $bool  bool
     */
    public function scopeAddMerchantsAccounts($data){

        //开启事务
        $this->startTrans();
        try{

            // 插入码商收款账号（通道）
            $lastId = $this->insertGetId($data);

            if ( $lastId < 1  ){
                $this->rollback();
                return false;
            }

            if(in_array($data['channel_id'],[20,35,36,78])){

                $shopBool = model('ShopAssistant')->where('username',$data['receipt_name'])->value('id');

                if ( $shopBool ){
                    $this->rollback();
                    return false;
                }

                //添加登录账号密码
                model('ShopAssistant')->addCodeName($data,$lastId);
            }

            // 拼接收款账号分表数据
            $merchantsAccountsData['merchant_account_id'] = $lastId;

            $bool = model('MerchantsAccountsData')->insertGetId($merchantsAccountsData);

            if($bool){
                // 写日志
                addAdminLog('添加收款账号，编号：' . $lastId, 'action');

                //添加成功
                $this->commit();
                return true;
            }
            //添加失败回滚
            $this->rollback();
        }catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            $this->error = $e->getMessage();
//            $this->error = '此收款账号其他地方已存在';
        }
        return false;

    }

    /**
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  删除码商收款账号
     * @param $id  收款账号id
     * @return bool
     * @throws \think\exception\PDOException
     */
    public function scopeDelMerchantsAccounts($id){
        //开启事务
        $this->startTrans();
        try{
            $data = MerchantsAccounts::with('merchantsAccountsData')->where('id='.$id)->find();

            // 删除码商的收款账号
            $merchantsAccountsBool = MerchantsAccounts::destroy($id);

            if ( $merchantsAccountsBool < 1 ){
                $this->error = '删除码商的收款账号失败';
                $this->rollback();
                return false;
            }

            // 码商的收款账号订单的id
            $merchantsAccountsDataId = $data['merchantsAccountsData']['id'];

            $bool = MerchantsAccountsData::destroy($merchantsAccountsDataId);
            //删除成功
            $this->commit();
            return true;
        }catch (\Exception $e) {
            // 回滚事务
            $this->error = $e->getMessage();
            $this->rollback();
        }
        return false;

    }

    /**
     * @author Mr.zhou  2019/1/5 17:56
     * @Note 关联通道表 关联模型 反向1对1
     * @return \think\model\relation\BelongsTo
     */
    public function channels(){
        return $this->belongsTo('Channels','channel_id','id');
    }

    /**
     * @author Mr.zhou  2019/1/5 17:56
     * @Note 关联码商帐户订单数据表 关联模型 正向1对1
     * @return \think\model\relation\HasOne
     */
    public function merchantsAccountsData(){
        return $this->hasOne('MerchantsAccountsData','merchant_account_id','id');
    }

    /**
     * @author LvGang
     * @Note    关联码商模型 反向一对一
     * @return \think\model\relation\BelongsTo
     */
    public function merchants()
    {
        return $this->belongsTo('Merchants', 'merchant_id', 'id');
    }

    /**
     * @author Mr.zhou  2019/1/5 17:57
     * @Note  关联订单表 （一对多）
     * @return \think\model\relation\HasMany
     */
    public function payOrders()
    {
        return $this->hasMany('PayOrders', 'merchant_account_id', 'id');
    }

    /**
     * 统计开启网关和在线账号总数
     * @author LvGang 2019/2/15 0015 19:25 AA支付 <85·888·7906@qq.com>
     * @return int
     */
    public function getonLineAccounts($unitId)
    {

        $onLine = $this
            ->UnitId($unitId)
            ->with(['merchantsAccountsData' => function($query){
                return $query->where('active_time', 'neq', 0);
            }])
            ->where(['is_receiving' => 1])
            ->field('id, name')
            ->select();

        // 在线（挂起）的账号
        $count = 0;
        foreach ($onLine as $k => $v) {
            $count += empty($v['merchantsAccountsData']) ? 0 : 1;
        }

        return ['receiving' => count($onLine), 'onLine' => $count];
    }

}