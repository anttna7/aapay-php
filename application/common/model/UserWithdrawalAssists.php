<?php

/**
 * 用户提现model
 * Class UserWithdrawal
 * @package app\member\model
 */

namespace app\common\model;

use think\Exception;
use think\Db;
use traits\model\SoftDelete;
use app\common\service\Account;

class UserWithdrawalAssists extends BaseModel
{

    use SoftDelete;
    protected $deleteTime = 'delete_time';

   // protected $insert = ['create_time' => time()];
   // protected $update = ['update_time' => time()];

    /**
     * @author xi
     * 模型关联 user
     */
    public function merchants()
    {
        return $this->belongsTo('Merchants', 'merchant_id', 'id')->removeOption('soft_delete');
    }

    // 联合提现表
    public function userWithdrawal()
    {
        return $this->hasOne('UserWithdrawal', 'id', 'withdrawal_id');
    }

    /**
     * 码商分发抢单
     * @author LvGang 2019/7/9 0009 16:57 AA支付 <858887906@qq.com>
     * @param $orderId  提现id
     * @param $money    提现金额
     * @return array
     */
    public function grabOrder($orderId, $money)
    {
       // return json(['code'=>0,'msg'=>'分发抢单功能暂时关闭']);
        $merchantsId = session('merchants.id'); // 码商id
        $withdrawalModel = model('UserWithdrawal');

        //开启事务
        $this->startTrans();

        try{

            // 已抢金额
            $successMoney = $this->where(['withdrawal_id' => $orderId, 'status' => ['neq', 3]])->sum('money');
            $withdrawalWhere = ['id' => $orderId, 'status' => 1, 'review' => 1];
            $withdrawalData = $withdrawalModel->where($withdrawalWhere)->find();

            if ($money <= 0) {
                $this->rollback();
                return ['code' => 0, 'msg' => '输入大于0的金额'];
            }

            // 抢之前剩余金额
            $surplus = $withdrawalData['amount'] - $successMoney;
            if ($surplus < $money) {
                $this->rollback();
                return ['code' => 0, 'msg' => '清单金额不能大于剩余金额，剩余金额' . $surplus];
            }

            // 抢之前剩余金额
            $surplus = $surplus - $money;

            // 录入数据
            $data = [
                'withdrawal_id' => $orderId,
                'merchant_id'   => $merchantsId,
                'user_id'       => $withdrawalData['user_id'],
                'amount'        => $withdrawalData['amount'],
                'money'         => $money,
                //'status'   => 1,
                'create_time'   => time()
            ];

            $assid = $this->insertGetId($data);
            if ($assid) {

                //扣除额度
                $redisRes = (new Account)->withdrawalId($orderId,(float)$money,'Reduce');
                if($redisRes === false){
                    $this->rollback();
                    return ['code'=>0,'msg'=>'抢额度失败,请检查输入的抢单金额。'];
                }

                //$status = 2;
               // $useAmount =  $redisRes['data'];

                if($redisRes['code'] == 1 && $redisRes['data'] == 0){
                    //额度用完，更新订单状态
                    //$status = 3;
                    $res = model('UserWithdrawal')->update(['status' => 2], ['id' => $orderId]);
                    if(!$res){
                        //返回额度
                        (new Account)->withdrawalId($orderId,(float)$money,'Add',(float)$data['amount']);
                        $this->rollback();
                        return ['code'=>0,'msg'=>'订单状态修改失败。'];
                    }
                    $remark = '订单（' . $withdrawalData['order_no'] . '）已抢完';
                }else{
                    $remark = '剩余可抢金额' . $surplus;
                }

                $addData['user_id'] = $withdrawalData['user_id'];
                $addData['merchant_id'] = $merchantsId;
                $addData['withdrawal_id'] = $orderId; // 提现id
                $addData['split_id'] = $assid; // 分发id
                $addData['create_time'] = time();

                $addData['remark'] = '码商（ID:'. $merchantsId .'）抢单成功，' . $remark;
                $isAdd =  model('UserWithdrawalRecords')->addRecord($addData);
                if(!$isAdd){
                    //返回额度
                    (new Account)->withdrawalId($orderId,(float)$money,'Add',(float)$data['amount']);
                    $this->rollback();
                    return ['code'=>0,'msg'=>'插入记录失败。'];
                }
                $this->commit();

                return ['code' => 1, 'msg' => '抢单成功'];
            } else {

                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '抢单失败'];
            }

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return ['code' => 0, 'msg' => $e->getMessage()];
        }
    }

    /**
     * 码商上传打款凭证
     * @author LvGang 2019/7/10 0010 19:53 AA支付 <858887906@qq.com>
     * @param $data     用户提交的数据
     * @return array
     */
    public function grabOrderHandel($data)
    {

        $update = [
            'status'        => 2,
            'remark'        => $data['remark'],
            'img'           => $data['images'],
            'update_time'   => time()
        ];

        //开启事务
        $this->startTrans();

        try{
            $res = $this->where(['id' => $data['id'], 'merchant_id' => $data['merchant_id'], 'user_id' => $data['user_id'],'status'=>1])->update($update);
            if ($res) {
                $addData['user_id'] = $data['user_id'];
                $addData['merchant_id'] = $data['merchant_id'];
                $addData['withdrawal_id'] = $this->where(['id' => $data['id']])->value('withdrawal_id');
                $addData['split_id'] = $data['id'];
                $addData['remark'] = '码商（ID:'.$data['merchant_id'].'）确认打款';
                $addData['create_time'] = time();
                model('UserWithdrawalRecords')->addRecord($addData);
                $this->commit();

                return ['code' => 1, 'msg' => '操作成功'];
            }

            // 回滚事务
            $this->rollback();
            return ['code' => 0, 'msg' => '操作失败'];
        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

    }


    /**
     * @author xi 2019/7/11 11:29
     * @Note
     * @param $id
     * @param $status
     * @param $records
     * @return bool|string
     * @throws \think\exception\PDOException
     */
    public function updateStatus($id, $status, $records)
    {
        $this->startTrans();
        try {

            $res = $this->where('id', $id)->update(['status' => $status]);
            if (!$res) {
                $this->rollback(); // 回滚事务
                return false;
            }

            $res = model('UserWithdrawalRecords')->addRecord($records);
            if (!$res) {
                $this->rollback(); // 回滚事务
                return false;
            }

            $this->commit();
            return true;
        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return $e->getMessage();
        }
    }

    /** 管理员审核分发提现的订单
     * @author xi 2019/7/11 14:49
     * @Note
     * @param $orderInfo
     * @return array
     * @throws \think\exception\PDOException
     */
    public function splitOrderSuccess($orderInfo){
        $this->startTrans();
        try {
            //结算
            if($orderInfo['merchant_id']>0){

                $orderNo = model('UserWithdrawal')->where(['id'=>$orderInfo['withdrawal_id']])->value('order_no');

                $banlanceInfo = model('MerchantsBalance')->where(['merchant_id'=>$orderInfo['merchant_id']])->find();
                if(empty($banlanceInfo)){
                    $this->rollback();
                    return ['code'=>0,'msg' => '找不到码商账户信息'];
                }
                
                $money = floatval($orderInfo['money']);
                
                $unit_id = model("Admin")->getUnitId(session('admin')['name']);
                $unit_id_val = model("Admin")->getUnitIdVal(session('admin')['name']);
                // if (!$unit_id_val) {
                //     $unit_id_val = -1;
                // }
                // 扣减分站余额。
                if (!$unit_id) {    // 主站
                    return json(['code'=>0, 'msg'=>'只有分站可以进行提现确认']);
                }
                $unit_balance_res =  model('MerchantsBalance')->where(['merchant_id'=>$unit_id_val])->find();
                $unit_balance = $unit_balance_res['balance'];
                if ($unit_balance < $thisinfo['money']) {
                    return json(['code'=>0, 'msg'=>'分站余额不足']);
                }
                $unitRecords = [
                    'type'         => 1,
                    'scene'        => 2,
                    'merchant_id'  => $unit_id_val,
                    'before_money' => $unit_balance,
                    'money'        => $money,
                    'after_money'  => $unit_balance - $money,
                    'source_table' => 'merchants',
                    'data_id'      => $id,
                    'descript'     => '分站['.$unit_id_val.']提现抢单，扣除' . $money,
                    'extra'        => '',
                    'create_time'  => time()
                ];
                $res = model('MerchantsBalance')->operationBalance($unit_id_val,$money,'reduce',$unitRecords);
                if($res['code']!=1){
                    $this->rollback(); return json(['code'=>0, 'msg'=>'扣减分站余额失败！']);
                }
                //写入金额流水
                $balances_records = [
                    'type'                => 1,//增加
                    'scene'               => 3,
                    'merchant_id'         => $unit_id_val,
                    'descript'            => '分站'.$banlanceInfo['merchant']['name'].'(ID:'.$banlanceInfo['merchant_id'].')码商提现抢单：'.$orderNo.'（分发订单：'.$orderInfo['id'].'），减少余额',
                    'money'               => $money,//变动金额
                    'before_money'        => $unit_balance,
                    'after_money'         => floatval($unit_balance) + $money,
                    'source_table'        => 'user_withdrawal',
                    'data_id'             => $orderInfo['id'],
                    'create_time'         => time()
                ];
                model('MerchantsBalanceRecords')->addData($balances_records);

                //给码商增加余额
                $updateData = [
                    'balance'     => floatval($banlanceInfo['balance']) + $money,
                    'money'     => (floatval($banlanceInfo['money']) + $money),
                ];
                //修改用户余额
                $res = model('MerchantsBalance')->where(['merchant_id'=>$orderInfo['merchant_id']])->update($updateData);
                if($res){
                    //写入金额流水
                    $balances_records = [
                        'type'                => 1,//增加
                        'scene'               => 3,
                        'merchant_id'         => $orderInfo['merchant_id'],
                        'descript'            => '码商'.$banlanceInfo['merchant']['name'].'(ID:'.$banlanceInfo['merchant_id'].')已打款，审核通过订单：'.$orderNo.'（分发订单：'.$orderInfo['id'].'），增加余额',
                        'money'               => $money,//变动金额
                        'before_money'        => $banlanceInfo['balance'],
                        'after_money'         => floatval($banlanceInfo['balance']) + $money,
                        'source_table'        => 'user_withdrawal',
                        'data_id'             => $orderInfo['id'],
                        'create_time'         => time()
                    ];
                    model('MerchantsBalanceRecords')->addData($balances_records);
                    $res = $this->where('id', $orderInfo['id'])->update(['status' => 5]);
                    if (!$res){
                        $this->rollback(); return ['code'=>0,'msg' => 'fail'];// 回滚事务
                    }

                    $remark = session('admin')['name'].'管理员（ID:'.session('admin')['id'].'）确认订单：'.$orderNo.'（分发订单：'.$orderInfo['id'].'）';
                    $records = [
                        'user_id'=> $orderInfo['user_id'],
                        'merchant_id'=> $orderInfo['merchant_id'],
                        'money'=> $orderInfo['money'],
                        'create_time'=> time(),
                        'withdrawal_id'=> $orderInfo['withdrawal_id'],
                        'split_id'=> $orderInfo['id'],
                        'remark' => $remark
                    ];
                    $res = model('UserWithdrawalRecords')->addRecord($records);
                    if (!$res){
                        $this->rollback(); return ['code'=>0,'msg' => 'fail'];// 回滚事务
                    }

                    //订单额度达到最大值，修改抢单的订单状态
                    //已被抢单额度
                    $moneyed = model('UserWithdrawalAssists')->where(['withdrawal_id'=>$orderInfo['withdrawal_id'],'status'=>['<>',3]])->sum('money');
                    if( $moneyed == $orderInfo['amount'] ){
                        $res = model('UserWithdrawal')->update(['status'=>5,'review'=>2],['id'=>$orderInfo['withdrawal_id'],'status'=>2]);
                        if($res){
                            $records = [
                                'user_id'=> $orderInfo['user_id'],
                                'merchant_id'=> '',
                                'money'=> $orderInfo['amount'],
                                'create_time'=> time(),
                                'withdrawal_id'=> $orderInfo['withdrawal_id'],
                                'split_id'=> $orderInfo['id'],
                                'remark' => '订单（订单号:'.$orderNo.',ID:'.$orderInfo['withdrawal_id'].'）额度已经全部提现完成，总金额'.$orderInfo['amount']
                            ];
                            $res = model('UserWithdrawalRecords')->addRecord($records);
                            if (!$res){
                                $this->rollback(); return ['code'=>0,'msg' => 'fail'];// 回滚事务
                            }
                        }
                    }

                }
                $this->commit();
                return ['code'=>1,'msg' => 'success'];
            }
            $this->rollback(); // 回滚事务
            return ['code'=>0,'msg' => 'fail'];
        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return ['code'=>0,'msg' => $e->getMessage()];
        }
        return ['code'=>0,'msg' => 'fail'];

    }


}
