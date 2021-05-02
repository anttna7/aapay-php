<?php
/**
 * 用户提现model
 * Class UserWithdrawal
 * @package app\member\model
 */
namespace app\common\model;
use app\common\model\BaseModel;
use traits\model\SoftDelete;
use think\Paginator;

class AgentsWithdrawal extends BaseModel
{

    use SoftDelete;
    protected $deleteTime = 'delete_time';




    // protected $insert = ['create_time' => time()];
    // protected $update = ['update_time' => time()];
    /**
     * author 群
     * 模型自动根据字典，新增 字段_str
     */
    public function getStatusStrAttr($value, $data)
    {
        $arr = $this->config['withdraw_order_status'];
        //判断键值是否存在
        if(array_key_exists($data['status'],$arr)){
            return $arr[$data['status']];
        }
        return $value;
        //return $this->config['withdraw_order_status'][$data['status']];
    }

    /**
     * author xi
     * 模型自动根据字典，新增 字段_str
     */
    public function getBankTypeStrAttr($value, $data)
    {
        $arr = $this->config['bank_type'];
        //判断键值是否存在
        if(array_key_exists($data['bank_type'],$arr)){
            return $arr[$data['bank_type']];
        }
        return $value;
        //return $this->config['withdraw_order_status'][$data['status']];
    }

    /**
     * author xi
     * 模型自动根据字典，新增 字段_str
     */
    public function getReviewStrAttr($value, $data)
    {
        $arr = $this->config['review_status'];
        //判断键值是否存在
        if(array_key_exists($data['review'],$arr)){
            return $arr[$data['review']];
        }
        return $value;
        //return $this->config['withdraw_order_status'][$data['status']];
    }


    public function getApplyTimeAttr($value, $data)
    {
        return $data['create_time'] ? date('Y-m-d H:i:s', $data['create_time']) : '';
    }

    public function getRobTimeAttr($value, $data)
    {
        return $data['rob_time'] ? date('Y-m-d H:i:s', $data['rob_time']) : '';
    }
    public function getDealTimeAttr($value, $data)
    {
        return $data['rob_time'] ? date('Y-m-d H:i:s', $data['deal_time']) : '';
    }

    /**
     * @author xi 2019/1/5 14:51
     * @param $status 状态
     */
    public function scopeStatus($query, $status)
    {
        //创建条件 执行查询
        if ($status) {
            $query->where('status', $status);
        }

        return $query;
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
            $query->where('merchant_id', $userid);
        }

        return $query;
    }


    /**
     * @author xi
     * 模型关联 user_banks
     */
    public function agentsBank()
    {
        return $this->belongsTo('AgentsBanks', 'agent_bank_id', 'id');
    }

    /**
     * @author xi
     * 模型关联 user
     */
    public function muser()
    {
        return $this->belongsTo('Users', 'user_id', 'id');
    }


    public function merchants(){
        return $this->belongsTo('Merchants', 'merchant_id', 'id');
    }

    /**
     * @author xi
     *  码商抢单操作事务处理
     *  status = 2 ，merchant_id 记录抢单的码商id ，  rob_count  记录抢单次数+1
     *  抢单成功
     */
    public function grabOrder($data){
        //p($data['id']);
        //登录信息
        $merchants = session('merchants');

        //开启事务
        $this->startTrans();

        try{

            //查询该订单所有信息数据
            $orderInfo = $this->Id($data['id'])->find();
            // status != 1 （等待抢单中） 事务回滚
            if( $orderInfo['status'] != 1) {
                $this->rollback();
                return false;
            }

            //组装更新的数据
            $update = [
                'status'       => (int)2,//等待支付中
                'merchant_id'  => $merchants['id'],//记录抢单的码商id
                'rob_count'     => (int)$orderInfo['rob_count']+1,//抢单次数+1
                'rob_time'     => time(),//最后抢单时间
            ];

            //执行数据更新
            $updateRes=$this->where( [ 'id' => $data['id'] ] )->update($update);

            if($updateRes){
                //写入抢单操作记录
                $addData['user_id'] = $data['user_id'];
                $addData['merchant_id'] = $merchants['id'];
                $addData['withdrawal_id'] = $data['id'];
                $addData['remark'] = '商户（ID:'.$merchants['id'].'）抢单成功';
                model('UserWithdrawalRecords')->addRecord($addData);

                //抢单成功
                $this->commit();
                return true;
            }

            //更新失败回滚
            $this->rollback();

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();


        }
        return false;
    }

    /**
     * 码商确认打款操作
     * @author xi 2019/1/5 18:49
     * @Note $data['id'] => 订单id, $data['remark'] => 操作备注  deal_time 处理时间 status = 3 修改为转账完成
     */
    public function grabOrderHandel($data){
        //登录信息
        $merchants = session('merchants');

        //组装数据
        $updata = [
            'remark'      => $data['remark'],
            'status' => 3,
            'deal_time' => time(),
        ];
        if(!empty($data['images'])){
            $updata['images'] = $data['images'];
        }

        $res = $this->where(['merchant_id'=>$merchants['id'],'status'=>2])->Id($data['id'])->update($updata);

        if($res){
            return true;
        }
        return false;
    }

    /**
     * * 码商取消订单操作
     * @author xi 2019/1/5 18:49
     * @Note  $data['id'] => 订单id, $data['remark'] => 操作备注  status = 1 修改为等待抢单中
     */
    public function grabOrderCancle($data){
        //登录信息
        $merchants = session('merchants');

        //修改订单绑定的码商id merchant_id=0
        //组装数据
        $updata = [
            'remark'      => $data['remark'],
            'merchant_id' => 0,
            'status' => 1,
        ];

        $res = $this->where(['merchant_id'=>$merchants['id'],'status'=>2])->Id($data['id'])->update($updata);

        if($res){
            return true;
        }
        return false;
    }

    /**
     * * 盘口取消订单操作
     * @author xi 2019/1/5 18:49
     * @Note  $data['id'] => 订单id, $data['remark'] => 操作备注  status = 1 修改为等待抢单中
     */
    public function cancelOrder($data){

        //退还余额 删除订单
        $res = model('AgentsBalance')->backBalance($data['id']);
        if(true === $res){
            return true;
        }

        return $res;
    }


    /**
     * @author xi 2019/1/16 11:43
     * @Note  删除提现订单
     * @param $id
     */
    public function delOrder($id){
        //盘口取消订单-删除
        return $this->delete($id);

    }

    /**生成提现订单
     * @author xi 2019/1/8 15:51
     * @Note $money 提现金额
     */
    public function getWithdrawalOrder($data){
        return $oderId = $this->insertGetId($data);
    }


    /**
     * 检测所有提现订单，超过30分钟未处理，返回等待抢单列表
     * @author xi 2019/1/7 13:57
     * @Note status = 1  等待抢单列表 merchant_id = 0
     */
    public function grabOrderNo(){
        $overdueTime=time()-30*60;
        $updata = [
            'remark'      => '30分钟逾期未处理,系统自动返回订单',
            'merchant_id' => 0,
            'status' => 1,
        ];

        //查找30分钟未处理的提现订单
        $lists = $this->field('id,user_id,merchant_id')->where(['rob_time'=>['<=',$overdueTime],'status'=>2])->select();
        if(empty($lists)){
            return true;
        }
        // p($lists);
        //开启事务
        $this->startTrans();
        try{

            $res = $this->save($updata,['rob_time'=>['<=',$overdueTime],'status'=>2]);
            if($res){

                //更新成功，写入提现订单记录
                $data = [];
                foreach($lists as $k=>$v){
                    $data['user_id'] = $v['user_id'];
                    $data['merchant_id'] = $v['merchant_id'];
                    $data['withdrawal_id'] = $v['id'];
                    $data['remark'] = '商户（ID:'.$v['merchant_id'].'）抢单成功后，30分钟未处理，系统返回订单';
                    model('UserWithdrawalRecords')->addRecord($data);
                    $data = [];
                }

                $this->commit();
                return true;
            }

            //更新失败回滚
            $this->rollback();

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();

        }

        return false;
    }

    /**管理员取消提现抢单
     * @author xi 2019/1/17 11:01
     * @Note
     * @param $data
     * @return bool
     */
    public function adminCancleWithdrawOrder($data){

        //修改订单绑定的码商id merchant_id=0
        //组装数据
        $updata = [
            // 'remark'      => $data['remark'],
            'remark'      => '系统取消码商(ID：'.$data['merchant_id'].')抢单',
            'merchant_id' => 0,
            'status' => 1,
        ];

        $res = $this->where(['id'=>$data['id'],'status'=>['in', '2,3']])->update($updata);

        if($res){
            //插入抢单操作记录
            $addData['user_id'] = $data['user_id'];
            $addData['merchant_id'] = $data['merchant_id'];
            $addData['withdrawal_id'] = $data['id'];
            $addData['remark'] = '系统取消码商（ID:'.$data['merchant_id'].'）抢单';
            model('UserWithdrawalRecords')->addRecord($addData);
            return true;
        }
        return false;
    }

    /**
     * @author LvGang
     * @Note   修改状态
     * @param $id       id
     * @param $status   修改后的值
     * @param $records  UserWithdrawalRecords 表的数据
     */
    public function updateStatus($id, $status, $records)
    {
        $this->startTrans();
        try {

            $res = $this->where('id', $id)->update(['status' => $status]);
            if (!$res)
                $this->rollback(); // 回滚事务


            $res = model('UserWithdrawalRecords')->addRecord($records);
            if (!$res)
                $this->rollback(); // 回滚事务

            $this->commit();

            return true;

        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return $e->getMessage();
        }
    }

}
