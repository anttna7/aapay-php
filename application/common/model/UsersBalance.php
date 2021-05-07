<?php
/**
 * @author xi 2019/1/8 15:23
 * @Note
 */
namespace app\common\model;
use app\common\model\BaseModel;
use think\Exception;
use think\Paginator;
use app\common\service\Account;

class UsersBalance extends BaseModel
{


    /**
     * @author xi
     * 模型关联 user
     */
    public function users()
    {
        return $this->belongsTo('Users', 'user_id', 'id');
    }


    /**校检提现金额
     * @author xi 2019/1/8 15:13
     * @Note money 提现金额
     */
    public function isWithdrawal($money)
    {

        if(!$money>0){
            $this->error = '提现金额要大于0';
            return false;
        }

        //单笔不能超过5w
        if(floatval($money) > 50000){
            $this->error = '单笔不能超过5w';
            return false;
        }

        // 获取账户余额信息
        $balanceInfo = $this->balanceInfo();

        // 手续费
        $userFee = $this->getFee(session('users')['unit_id']);
        //p(($balanceInfo['balance']) >= $userFee + $money);

        $money = $money + $userFee;
        if (($balanceInfo['balance']) >= floatval($money) && floatval($money)>0) {
            return true;
        }

        $this->error = '余额不足请重新输入';
        return false;
    }

    /**
     * 盘口提现（修改用户账户信息,并生成订单）
     * @param $money            提现金额
     * @param $userBankId       收款账号id
     * @param $bankType         账户类型
     * @param int $isSplit     是否可以分开抢单 1是 0否
     * @return bool|int|string
     */
    public function withdrawalBalance($money,$userBankId,$bankType, $isSplit = 0){

        //登录信息
        $user = session('users');
        //dump($user);die;
        //开启事务
        $this->startTrans();

        try{

            //获取账户余额信息
            $balanceInfo = $this->balanceInfo();

            // 手续费
            $userFee = $this->getFee(session('users')['unit_id']);

            // 判断账号是否匹配用户
            $userBankInfo = model('UserBanks')->where(['user_id'=>$user['id'],'id'=>$userBankId])->count();
            if (!$userBankInfo) {
                // 回滚事务
                $this->rollback();
                return '收款账号错误';
            }

            $balance = floatval($balanceInfo['balance']) - floatval($money) - $userFee;

            $use_money = floatval($balanceInfo['use_money']) + floatval($money) + $userFee;
            //组装修改数据
            $updata = [
                'balance'  => $balance,//余额
                'use_money'  => $use_money,//已使用金额
            ];

            // 修改账户信息
            $res = UsersBalance::where(['user_id'=>$user['id']])->dec('balance',(float)$money + (float)$userFee)->inc('use_money',(float)$money + (float)$userFee)->update();
            if(!$res){
                // 回滚事务
                $this->rollback();
                return false;
            }

            //组装数据
            $insertData = [
                'user_id'  => $user['id'],
                'old_amount'  => floatval($balanceInfo['balance']),//提现前余额
                'amount'  => floatval($money),
                'new_amount'  => floatval($balance),
                'user_bank_id' => $userBankId,
                'merchant_id' =>0,
                'fees' =>floatval($userFee),
                'rate' =>0,
                'apply_time'=>time(),
                'deal_time'=>'0',
                'status'=>0,    // 需要进行审核
                'is_notice'=>0,
                'bank_type' =>$bankType,
                'remark'=>'',
                'rob_count'=>0,
                'order_no'=>make_order_no(),
                'rob_time'=>0,
                'is_split'=>$isSplit,
                'unit_id' => cookie('unitId')
            ];

            //生成订单
            $oderId = model('UserWithdrawal')->getWithdrawalOrder($insertData);
            if(!$oderId){
                // 回滚事务
                $this->rollback();
                return false;
            }

            //写入金额流水
            $balances_records = [
                'type'                => 2,//扣除
                'scene'               => 3,//场景 1交易订单 2管理员操作 3提现
                'user_id'             => $user['id'],
                'money'               => $money + $userFee,//变动金额
                'before_money'        => floatval($balanceInfo['balance']),//变动金额
                'after_money'         => $balance,//变动金额
                'source_table'        => 'user_withdrawal',
                'data_id'             => $oderId,
                'descript'            => '申请提现',
                'create_time'         => time()
            ];
            model('UserBalancesRecords')->userBalance($balances_records);
            //$this->operationBalance($user['id'],$money,'reduce',$balances_records);
            //写入提现操作记录
            $withdrawalRecord = [
                'user_id'        => $user['id'],
                'money'          => (floatval($money + $userFee)) * -1,
                'remark'         => '用户'.$user['name'].'('.$user['id'].')申请提现('.(floatval($money + $userFee)).')',
                'withdrawal_id'  => $oderId,
            ];
            model('UserWithdrawalRecords')->addRecord($withdrawalRecord);

            if($isSplit==1){
                //插入提现缓存
                $redisRes = (new Account())->withdrawalId($oderId,(float)$money,'Insert',(float)$money);
                if($redisRes === false){
                    $this->rollback();
                    return false;
                }
            }

            $this->commit();
            return true;

        } catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            return $e->getMessage();
        }

    }

    /**获取用户账户余额信息
     * @author xi 2019/1/8 15:55
     * @Note
     */
    public function balanceInfo($id=0){

        $user = session('users');
        if($id>0){
            $user['id'] = $id;
        }

        //查询账户信息
        $info = UsersBalance::where(['user_id'=>$user['id']])->find();

        return $info;
    }


    /**新建用户账户信息
     * @author xi 2019/1/8 15:55
     * @Note
     */
    public function insertBalance($id=0){

        $user = session('users');
        if($id>0){
            $user['id'] = $id;
        }
        $data = [
            'user_id'  => $user['id'],
            'balance'  => 0,
            'money'  => 0,
            'use_money'  => 0,
        ];

        //插入账户信息
        $res = UsersBalance::insertGetId($data);

        if($res){
            $data['id'] = $res;
            return $data;
        }
        return 0;
    }

    /**
     * @author LvGang
     * @Note   增加或减少余额，同时写入流水记录
     * @param $user_id          用户id
     * @param $balance          操作金额
     * @param $act              操作类型 增加add/减少reduce
     * @param $balances_records 流水记录数据（数组）
     * @return array
     */
    public function operationBalance($user_id, $balance, $act, $balances_records)
    {

        $this->startTrans(); // 开启事务
        try {
            if ($act == 'add') { // 增加
                $action = '增加';
                $res = $this->where(['user_id' => $user_id])->update([
                    'balance' => $this::raw('balance + ' . $balance),
                    'money' => $this::raw('money + ' . $balance)
                ]);

                if (!$res) {
                    $this->rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '金额表修改失败'];
                }

            } elseif ($act == 'reduce') { // 减少
                $action = '减少';
                $userBalance = $this->where(['user_id' => $user_id])->value('balance');
                if ($userBalance < $balance) {
                    return ['code' => 0, 'msg' => '该账号余额' . $userBalance . '，扣减金额要小于' . $userBalance];
                }
                $res = $this->where(['user_id' => $user_id])->update([
                    'balance' => $this::raw('balance - ' . $balance),
                    'money' => $this::raw('use_money + ' . $balance)
                ]);
                if (!$res) {
                    $this->rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '金额表修改失败'];
                }

            }

            // 增加流水记录
            $res = model('UserBalancesRecords')->insertGetId($balances_records);
            if (!$res) {
                $this->rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '流水表录入失败'];
            }
        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

        //addAdminLog($action . '用户ID: ' . $user_id . '的金额' . $balance, 'action'); // 写日志
        $this->commit();
        return ['code' => 1, 'msg' => '操作成功'];
    }

    /**
     * @author xi 2019/1/16 11:38
     * @Note 退还盘口余额
     * @param $id           提现id
     * @param $descript     取消提现备注
     * @return bool|int|string
     * @throws \think\exception\PDOException
     */
    public function backBalance($id, $descript = ''){
        if(!$id){
            return false;
        }

        //开启事务
        $this->startTrans();

        try{
            //查询指定id提现订单信息
            $orderInfo = model('UserWithdrawal')->where(['status'=>1])->Id($id)->find();

            if(empty($orderInfo) || !$orderInfo){
                // 回滚事务
                $this->rollback();
                return false;
            }

            //退还用户余额
            //1，查找用户
            $userInfo = UsersBalance::with('users')->where(['user_id'=>$orderInfo['user_id']])->find();
            //dump($userInfo->toArray());die;
            if(empty($userInfo) || !$userInfo){
                // 回滚事务
                $this->rollback();
                return false;
            }

            //应退余额
            $money = floatval($orderInfo['amount']) + floatval($orderInfo['fees']);

            //echo $money;die;
            $updateData = [
                'balance'     => floatval($userInfo['balance']) + $money,
                'use_money'     => (floatval($userInfo['use_money']) - $money) > 0 ? (floatval($userInfo['use_money']) - $money) : 0,
            ];
            //修改用户余额
            $res = $this->where(['user_id'=>$orderInfo['user_id']])->update($updateData);
            if($res){

                //写入金额流水
                $balances_records = [
                    'user_id'             => $userInfo['user_id'],
                    'descript'            => '用户'.$userInfo['users']['name'].'(ID:'.$userInfo['user_id'].')取消提现申请。提现备注：' . $descript,
                    'scene'               => 3,//3 提现
                    'type'                => 1,//增加
                    'money'               => $money,//变动金额
                    'before_money'        => floatval($userInfo['balance']),//变动前金额
                    'after_money'         => floatval($userInfo['balance']) + $money,//变动后金额
                    'data_id'             => $id,
                    'create_time'         => time()
                ];
                model('UserBalancesRecords')->userBalance($balances_records);

                //删除提现订单
                model('UserWithdrawal')->destroy($id);

                //提交事务
                $this->commit();
                return true;
            }

            // 回滚事务
            $this->rollback();

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return $e->getMessage();

        }
        return false;
    }



    /** 支付订单 - 更新商户余额
     * @author xi 2019/1/25 20:13
     * @Note
     * @param $order
     * @param $type 1 为增加 2为减少
     * @return bool|int|\think\response\Json
     */
    public function payOrderUserBalance($order){

        //获取码商余额信息
        $info = $this->balanceInfo($order['user_id']);
        if(!$info){
            return ['code'=>0,'msg'=>'userBalance->找不到用户账户余额信息'];
        }

        //盘口增加的余额
        $u_balance = floatval($order['amount']) - floatval($order['fees']);

        //开启事务
        $this->startTrans();

        try {
            $updateDate = [
                'balance' => floatval($info['balance']) + $u_balance,
                'money' => floatval($info['money']) + $u_balance,
            ];
            //修改商户余额
            $res = $this->where(['user_id' => $order['user_id']])->update($updateDate);


            if ($res) {

                //记录余额变动
                $balances_records = [
                    'merchant_id' => $order['merchant_id'],
                    'user_id' => $order['user_id'],
                    'descript' => '订单（'.$order['order_no'].'）回调成功，增加余额',
                    'type' => 1,
                    'money' => $u_balance,//变动金额
                    'before_money' => $info['balance'],
                    'after_money' => floatval($info['balance']) + $u_balance,
                    'data_id' => $order['id'],
                    'create_time'         => time()
                ];


                //插入一条 ercord
                model('UserBalancesRecords')->userBalance($balances_records);

                //提交事务
                $this->commit();
                return 1;
            }
        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return ['code'=>0,'msg'=>$e->getMessage()];

        }

        return ['code'=>0,'msg'=>'merchantBalance->未知错误'];
    }

    /**
     * 根据平台id统计所有码商余额
     * @author LvGang 2019/5/30 0030 15:25 AA支付 <858887906@qq.com>
     * @param bool $unitId
     * @return float|int
     */
    public function sumBalance($unitId = false)
    {
        $merchant_id = model('Users')->UnitId($unitId)->where(['switch' => 1, 'audit_status' => 1])->column('id');
        $where = ['user_id' => ['in', $merchant_id]];
        return $this->where($where)->sum('balance');
    }

    /**
     * 获取手续费
     * @author LvGang 2019/6/14 0014 17:18 AA支付 <858*8*87906@qq.com>
     * @return int
     */
    public function getFee($unit_id)
    {
        // 手续费处理
        $setting = getVariable('setting', $unit_id);

        $userFee = isset($setting['userFee']) ? $setting['userFee'] : 0; // 手续费

        return $userFee;
    }



}
