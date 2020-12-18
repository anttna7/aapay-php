<?php
/**
 * @author xi 2019/1/24 18:40
 * @Note
 */

namespace app\common\model;

use app\common\model\BaseModel;
use lib\GoogleAuth;
use app\common\service\Account;
use think\Exception;

class MerchantsBalance extends BaseModel
{


    /**校检转赠金额
     * @author xi 2019/1/8 15:13
     * @Note money 提现金额
     */
    public function isWithdrawal($money)
    {
        //登录信息
        $user = session('agents');

        if (!$money > 0) {
            return false;
        }

        //获取账户余额信息
        $balanceInfo = $this->balanceInfo($user['id']);

        //手续费处理 TODO

        if ((float)($balanceInfo['balance']) >= (float)$money && $money > 0) {
            return true;
        }
        return false;
    }

    /** 修改商户余额
     * 
     */
    public function changeBalance($dataId, $merchant_id, $money, $desc) {
        //1，查找用户
        $banlanceInfo = $this->where(['merchant_id' => $merchant_id])->find();
        if (empty($banlanceInfo)) {
            return '未知的余额记录：' . $merchant_id;
        }
        //给码商增加余额
        $updateData = [
            'balance' => floatval($banlanceInfo['balance']) + $money,
            'money' => (floatval($banlanceInfo['money']) + $money),
        ];
        if ($money < 0) {
            if ($updateData['balance'] < 0 || $updateData['money'] < 0) {
                return '余额不足。';
            }            
        }
        //修改用户余额
        $res = $this->where(['merchant_id' => $merchant_id])->inc('balance',$money)->inc('money',$money)->update();
        if (!$res) {
            return '更新余额失败';
        }
        //写入金额流水
        $balances_records = [
            'type' => $money > 0 ? 1 : 0,//增加
            'scene' => 3,
            'merchant_id' => $merchant_id,
            'descript' => $desc,
            'money' => $money,//变动金额
            'before_money' => $banlanceInfo['balance'],
            'after_money' => floatval($banlanceInfo['balance']) + $money,
            'source_table' => 'user_withdrawal',
            'data_id' => $dataId,
            'create_time' => time()
        ];
        model('MerchantsBalanceRecords')->addData($balances_records);
        return "success";
    }
    /** 审核成功，增加余额
     * @param $orderId
     * @return bool|string
     * @throws \think\exception\PDOException
     * @author xi 2019/1/24 18:41
     * @Note
     */
    public function review($orderId)
    {
        if (!$orderId) {
            return false;
        }

        //开启事务
        $this->startTrans();

        try {

            //查询指定id提现订单信息 必须已打款  status=4
            $orderInfo = model('UserWithdrawal')->Id($orderId)->where(['review' => 1, 'status' => ['in', [3, 4]]])->find();

            if (empty($orderInfo) || !$orderInfo || $orderInfo['merchant_id'] < 1) {
                return false;
            }

            $money = floatval($orderInfo['amount']);

            $res = $this->changeBalance($orderId, $orderInfo['unit_id'], -$money, '分站' . $orderInfo['unit_id'] . '审核通过抢单，扣除余额。(订单ID:' . $orderId . ')');
            if ($res != 'success') {
                $this->rollback();
                $this->error = '更新分站余额失败';
                return false;
            }
            $res = $this->changeBalance($orderId, $orderInfo['merchant_id'], $money, '码商 抢单' . $orderInfo['merchant_id'] . '已打款，审核通过，增加余额。(订单ID:' . $orderId . ')');
            if ($res != 'success') {
                $this->rollback();
                $this->error = '更新码商余额失败';
                return false;
            }
            // //1，查找用户
            // $banlanceInfo = $this->with('merchant')->where(['merchant_id' => $orderInfo['merchant_id']])->find();
            // if (empty($banlanceInfo)) {
            //     return false;
            // }
            // //给码商增加余额
            // $updateData = [
            //     'balance' => floatval($banlanceInfo['balance']) + $money,
            //     'money' => (floatval($banlanceInfo['money']) + $money),
            // ];
            // //修改用户余额
            // $res = $this->where(['merchant_id' => $orderInfo['merchant_id']])->inc('balance',$money)->inc('money',$money)->update();
            // if ($res) {
            //     //写入金额流水
            //     $balances_records = [
            //         'type' => 1,//增加
            //         'scene' => 3,
            //         'merchant_id' => $orderInfo['merchant_id'],
            //         'descript' => '码商' . $banlanceInfo['merchant']['name'] . '(订单ID:' . $orderId . ')已打款，审核通过，增加余额',
            //         'money' => $money,//变动金额
            //         'before_money' => $banlanceInfo['balance'],
            //         'after_money' => floatval($banlanceInfo['balance']) + $money,
            //         'source_table' => 'user_withdrawal',
            //         'data_id' => $orderId,
            //         'create_time' => time()
            //     ];
            //     model('MerchantsBalanceRecords')->addData($balances_records);


                //$this->operationBalance($banlanceInfo['merchant_id'],$money,'add',$balances_records);

            $updateData = [
                'review' => 2,
            ];

            //修改审核状态
            $res = model('UserWithdrawal')->where(['id' => $orderId])->update($updateData);

            // 增加提现审核记录
            model('UserWithdrawalRecords')->insertGetId([
                'merchant_id' => $orderInfo['merchant_id'],
                'user_id' => $orderInfo['user_id'],
                'money' => $money,
                'remark' => '管理员审核通过',
                'withdrawal_id' => $orderId,
                'create_time' => time()
            ]);

            if ($res) {
                //提交事务
                $this->commit();
                return true;
            }
            $this->rollback();

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            $this->error = $e->getMessage();
            return false;

        }

        return false;
    }


    /** 支付订单 - 更新商户余额
     * @param $order
     * @param $type 1 为增加 2为减少
     * @return bool|int|\think\response\Json
     * @author xi 2019/1/25 20:13
     * @Note
     */
    public function payOrderMerchantBalance($order)
    {
        if ($order['merchant_gain'] === 0) {
            return 1;
        }

        //获取码商余额信息
        $info = $this->balanceInfo($order['merchant_id']);
        if (!$info) {
            return ['code' => 0, 'msg' => 'merchantBalance->找不到商户账户余额信息'];
        }
        if (floatval($info['balance'] * 1000) < floatval(abs($order['merchant_gain'] * 1000))) {
            return ['code' => 0, 'msg' => 'merchantBalance->商户余额扣除失败，余额不足'];
        }


        //开启事务
        $this->startTrans();

        try {
            $updateDate = [
                'balance' => floatval($info['balance']) - floatval(abs($order['merchant_gain'])),
                'use_money' => floatval($info['use_money']) + floatval(abs($order['merchant_gain'])),
            ];
            //修改商户余额
            $res = $this->where(['merchant_id' => $order['merchant_id']])->update($updateDate);

            if ($res) {

                //记录余额变动
                $balances_records = [
                    'merchant_id' => $order['merchant_id'],
                    'scene' => 1,
                    'descript' => '订单（' . $order['order_no'] . '）回调成功，扣除余额',
                    'type' => 2,//扣除
                    'money' => $order['merchant_gain'],//变动金额
                    'before_money' => $info['balance'],
                    'after_money' => floatval($info['balance']) - floatval(abs($order['merchant_gain'])),
                    'source_table' => 'pay_orders',
                    'data_id' => $order['id'],
                ];

                //插入记录
                model('MerchantsBalanceRecords')->addData($balances_records);

                //提交事务
                $this->commit();
                return 1;
            }
        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return ['code' => 0, 'msg' => $e->getMessage()];

        }

        return ['code' => 0, 'msg' => 'merchantBalance->未知错误'];
    }


    /**获取用户账户余额信息
     * @author xi 2019/1/8 15:55
     * @Note
     */
    public function balanceInfo($id)
    {

        //查询账户信息
        $info = $this->where(['merchant_id' => $id])->find();
        if ($info) {
            return $info;
        }
    }


    /**新建用户账户信息
     * @author xi 2019/1/8 15:55
     * @Note
     */
    public function insertBalance($id)
    {

        $data = [
            'merchant_id' => $id,
            'balance' => 0,
            'money' => 0,
            'use_money' => 0,
            'create_time' => time()
        ];

        //插入账户信息
        $res = $this->insertGetId($data);

        if ($res) {
            $data['id'] = $res;
            return $data;
        }
        return 0;
    }


    /**
     * @author xi
     * 模型关联 user
     */
    public function merchant()
    {
        return $this->belongsTo('Merchants', 'merchant_id', 'id');
    }

    /**
     * 公共修改码商余额方法 tip：所有修改码商余额都调用这个方法
     * @param $merchantId       码商id
     * @param $balance          变动金额
     * @param $act             类型 增加/add 减少/reduce
     * @param $balances_records 流水记录数据（数组）
     * @return array
     * @author LvGang 2019/2/17 0017 16:19 AA支付 <858`887`906@qq.com>
     */
    public function operationBalance($merchantId, $balance, $act = 'add', $balances_records)
    {
        $this->startTrans(); // 开启事务
        try {
            if ($act == 'add') { // 增加
                $res = $this->where(['merchant_id' => $merchantId])->update([
                    'balance' => $this::raw('balance + ' . $balance),
                    'money' => $this::raw('money + ' . $balance),
                    'update_time' => time()
                ]);

            } elseif ($act == 'reduce') { // 减少
                $userBalance = $this->where(['merchant_id' => $merchantId])->value('balance');
                if ($userBalance < $balance) {
                    return ['code' => 0, 'msg' => '该账号余额' . $userBalance . '，扣减金额要小于' . $userBalance];
                }
                $res = $this->where(['merchant_id' => $merchantId])->update([
                    'balance' => $this::raw('balance - ' . $balance),
                    'money' => $this::raw('use_money + ' . $balance),
                    'update_time' => time()
                ]);

            }

            if (!$res) {
                $this->rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '金额表修改失败'];
            }

            // 增加流水记录
            $res = model('MerchantsBalanceRecords')->addData($balances_records);
            if (!$res) {
                $this->rollback(); // 回滚事务
                return ['code' => 0, 'msg' => '流水表录入失败'];
            }

            // 更新码商redis码商资金池
            //(new Account())->updataMerchantBalancePool($merchantId, $balance, $act);

        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return ['code' => 0, 'msg' => $e->getMessage()];
        }

        $this->commit(); // 提交事务
        return ['code' => 1, 'msg' => '操作成功'];
    }

    /**
     * 根据平台id统计所有码商余额
     * @param bool $unitId
     * @return float|int
     * @author LvGang 2019/5/30 0030 15:25 AA支付 <858887906@qq.com>
     */
    public function sumBalance($unitId = false)
    {
        $merchant_id = model('Merchants')->UnitId($unitId)->where(['switch' => 1, 'audit_status' => 1])->column('id');
        $where = ['merchant_id' => ['in', $merchant_id]];
        return $this->where($where)->sum('balance');
    }


    /** 转赠余额给下级码商
     * @param $agentId
     * @param $money
     * @return array
     * @throws \think\exception\PDOException
     * @author xi 2019/9/10 15:55
     * @Note
     */
    public function gift($agentId, $money)
    {
        if (!$agentId || !$money) {
            return ['code' => 0, 'msg' => '参数错误'];
        }

        try {
            $thisId = session('agents')['id'];
            //开启事务
            $this->startTrans();
            //获取当前的用户的余额信息
            $thisBalanceInfo = model('AgentsBalance')->where(['agent_id' => $thisId])->find();
            if (!$thisBalanceInfo || empty($thisBalanceInfo)) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '找不到转赠者的余额信息'];
            }

            //比对余额信息
            if ((float)$thisBalanceInfo['balance'] < (float)$money) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '转赠的余额不足，请重新输入'];
            }

            //确认上下级关系
            $agents = model('Agents')->where(['tid' => $thisId])->select();
            $agentsArr = array_column($agents, 'id');
            $agentsArr[] = $thisId;

            //查找码商信息
            $merchantInfo = model('Merchants')->where(['id' => $agentId])->find();
            if (!$merchantInfo || empty($merchantInfo)) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '找不到下级码商的信息'];
            }

            if (!in_array($merchantInfo['tid'], $agentsArr)) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '只能给下级码商转赠余额'];
            }


            //执行转赠
            //扣除转赠者的余额
            $res = model('AgentsBalance')->where(['agent_id' => $thisId])->setDec('balance', (float)$money);
            if (!$res) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '扣除转赠者余额失败'];
            }

            $balances_records = [
                'agent_id' => $thisId,//扣除
                'scene' => 4,//4 转赠
                'money' => $money,//变动金额
                'before_money' => (float)$thisBalanceInfo['balance'],//变动前金额
                'after_money' => (float)$thisBalanceInfo['balance'] - (float)$money,//变动后金额
                'data_id' => session('agents')['id'],
                'type' => 2,
                'create_time' => time(),
                'remark' => '转赠：' . '转赠余额' . (float)$money . '给下级码商(' . $agentId . ')',
            ];
            //p($balances_records);
            model('AgentsBalancesRecords')->userBalance($balances_records);

            $merBalanceInfo = $this->where(['merchant_id' => $agentId])->find();

            //增加下级代理的余额
            $res = $this->where(['merchant_id' => $agentId])->setInc('balance', (float)$money);
            if (!$res) {
                // 回滚事务
                $this->rollback();
                return ['code' => 0, 'msg' => '扣除转赠者余额失败'];
            }


            $balances_records = [
                'merchant_id' => $agentId,//增加
                'scene' => 4,//4 转赠
                'money' => $money,//变动金额
                'before_money' => (float)$merBalanceInfo['balance'],//变动前金额
                'after_money' => (float)$merBalanceInfo['balance'] + (float)$money,//变动后金额
                'data_id' => session('agents')['id'],
                'type' => 1,
                'create_time' => time(),
                'descript' => '转赠：' . '上级(' . session('agents')['name'] . ')转赠余额' . (float)$money,
            ];
            //p($balances_records);
            model('MerchantsBalanceRecords')->userBalance($balances_records);

            //提交事务
            $this->commit();
            return ['code' => 1, 'msg' => '转赠成功'];

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            $this->error = $e->getMessage();
            return ['code' => 0, 'msg' => $e->getMessage()];
        }


    }


    /** 码商最小余额，低于，下线该码商的所有通道
     * @param $merchantId
     * @author xi 2019/9/17 14:27
     * @Note
     */
    public function minBalance($merchantId)
    {
        try {
            $this->startTrans();
            $balance = $this->where(['merchant_id' => $merchantId])->value('balance');
            if (!$balance) {
                // 回滚事务
                $this->rollback();
                return false;
            }
            //查找码商的最低余额
            $minBalance = model('Merchants')->where(['id' => $merchantId])->value('min_balance');

            if(!$minBalance || (float)$minBalance <= 0){
                $minBalance = 0;
            }

            //余额小于最小允许的余额
            if ((float)$balance <= (float)$minBalance) {
                //下线该码商所有通道
                //1.查找该码商所有开启网关的通道
                $accounts = model('MerchantsAccounts')->field('id,merchant_id,channel_id,unit_id')->where(['merchant_id' => $merchantId, 'is_receiving' => 1])->select();
                $res = model('MerchantsAccounts')->update(['is_receiving' => 2, 'is_training' => 0], ['merchant_id' => $merchantId, 'is_receiving' => 1]);
                if ($res && !empty($accounts)) {
                    foreach ($accounts as $k => $v) {
                        // 关闭网关
                        (new Account())->updataMerchantPool($v['unit_id'], $v['merchant_id'], $v['channel_id'], $v['id'], 'off');
                    }
                    //提交事务
                    $this->commit();
                }
                return true;
            }

            // 回滚事务
            $this->rollback();
            return false;
        } catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            return $e->getMessage();
        }
    }

}
