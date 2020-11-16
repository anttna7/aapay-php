<?php
namespace app\common\model;
use app\common\model\BaseModel;
use think\Paginator;

/**
 * 用户体现model
 * Class UserWithdrawal
 * @package app\member\model
 */
class AgentsBalance extends BaseModel
{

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
     * @author xi
     * 模型关联 user
     */
    public function agents()
    {
        return $this->belongsTo('Agents', 'agent_id', 'id');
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
                $res = $this->where(['agent_id' => $user_id])->update([
                    'balance' => $this::raw('balance + ' . $balance),
                    'money' => $this::raw('money + ' . $balance)
                ]);

                if (!$res) {
                    $this->rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '金额表修改失败'];
                }

            } elseif ($act == 'reduce') { // 减少
                $action = '减少';
                $userBalance = $this->where(['agent_id' => $user_id])->value('balance');
                if ($userBalance < $balance) {
                    return ['code' => 0, 'msg' => '该账号余额' . $userBalance . '，扣减金额要小于' . $userBalance];
                }
                $res = $this->where(['agent_id' => $user_id])->update([
                    'balance' => $this::raw('balance - ' . $balance),
                    'money' => $this::raw('use_money + ' . $balance)
                ]);
                if (!$res) {
                    $this->rollback(); // 回滚事务
                    return ['code' => 0, 'msg' => '金额表修改失败'];
                }

            }

            // 增加流水记录
            $res = model('AgentsBalancesRecords')->insertGetId($balances_records);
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

    /**校检提现金额
     * @author xi 2019/1/8 15:13
     * @Note money 提现金额
     */
    public function isWithdrawal($money)
    {
        //登录信息
        $user = session('agents');

        if(!$money>0){
            return false;
        }

        //获取账户余额信息
        $balanceInfo = $this->balanceInfo();

        //手续费处理 TODO

        if (($balanceInfo['balance']) >= floatval($money) && $money>0) {
            return true;
        }
        return false;
    }


    /**获取用户账户余额信息
     * @author xi 2019/1/8 15:55
     * @Note
     */
    public function balanceInfo($id=0){

        $user = session('agents');
        if($id>0){
            $user['id'] = $id;
        }

        //查询账户信息
        $info = $this->where(['agent_id'=>$user['id']])->find();
        if($info){
            return $info;
        }

        return $info;
    }


    /**修改账户信息
     * @author xi 2019/1/8 16:04
     * @Note $money 提现金额 $userBankId 收款账号id
     */
    public function updateBalance($money,$userBankId,$bankType){
        //登录信息
        $user = session('agents');
        //dump($user);die;
        //开启事务
        $this->startTrans();

        try{

            //获取账户余额信息
            $balanceInfo = $this->balanceInfo();

            //手续费处理 TODO
            $balance = floatval($balanceInfo['balance']) - floatval($money);
            //echo $balance;die;
            $use_money = floatval($balanceInfo['use_money']) + floatval($money);

            //组装修改数据
            $updata = [
                'balance'  => $balance,//余额
                'use_money'  => $use_money,//已使用金额
            ];

            // 修改账户信息
            $res = $this->where(['agent_id'=>$user['id']])->update($updata);

            //读取收款账号信息
             $userBankInfo = model('AgentsBanks')->userBankId($userBankId);

            //组装数据
            $insertData = [
                'tid'  => $user['id'],
                'old_amount'  => floatval($balanceInfo['balance']),//提现前余额
                'amount'  => floatval($money),
                'new_amount'  => $balance,
                'agent_bank_id' => $userBankId,
                'create_time'=>time(),
                'deal_time'=>'0',
                'status'=>0,
                'unit_id'=>session('agents')['unit_id'],
                'remark'=>''
            ];

            if($userBankInfo['bank_type']==2){
                $insertData['account_info'] = '收款账号类型：'.config('dictionary')['bank_type'][$userBankInfo['bank_type']].'、收款账号：'.$userBankInfo['account_number'].'、收款人姓名：'.$userBankInfo['account_name'];
            }else{
                $insertData['account_info'] = '收款账号类型：'.config('dictionary')['bank_type'][$userBankInfo['bank_type']].'、收款账号：'.$userBankInfo['account_number'];
            }

            //生成订单
            $oderId = model('AgentsWithdrawal')->getWithdrawalOrder($insertData);
            if(!$res){
                // 回滚事务
                $this->rollback();
                return false;
            }
            if(!$oderId){
                // 回滚事务
                $this->rollback();
                return false;
            }

            //写入金额流水
            $balances_records = [
                'agent_id'            => $user['id'],//扣除
                'scene'               => 2,//2 提现
                'money'               => $money,//变动金额
                'before_money'        => floatval($balanceInfo['balance']),//变动金额
                'after_money'         => $balance,//变动金额
                'data_id'             => $oderId,
                'remark'            => '申请提现',
                'type'            => 2,
            ];
            model('AgentsBalancesRecords')->addData($balances_records);
            //$this->operationBalance($user['id'],$money,'reduce',$balances_records);


            $this->commit();
            return 1;

        } catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            return $e->getMessage();
        }
        return false;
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
            $orderInfo = model('AgentsWithdrawal')->where(['id'=>$id, 'status' => 0])->find();

            if(empty($orderInfo) || !$orderInfo){
                // 回滚事务
                $this->rollback();
                $this->error = '参数错误1';
                return false;
            }

            //退还用户余额
            //1，查找用户
            $userInfo = AgentsBalance::with('agents')->where(['agent_id'=>$orderInfo['tid']])->find();
            //dump($userInfo->toArray());die;
            if(empty($userInfo) || !$userInfo){
                // 回滚事务
                $this->rollback();
                $this->error = '参数错误2';
                return false;
            }


            //应退余额
            $money = floatval($orderInfo['amount']);

            //echo $money;die;
            $updateData = [
                'balance'     => floatval($userInfo['balance']) + $money,
                'use_money'     => (floatval($userInfo['use_money']) - $money) > 0 ? (floatval($userInfo['use_money']) - $money) : 0,
            ];
            //修改用户余额
            $res = $this->where(['agent_id'=>$orderInfo['tid']])->update($updateData);

            if($res==1){
               // p($userInfo);

                $balances_records = [
                    'agent_id'      => $userInfo['agent_id'],//扣除
                    'scene'         => 2,//2 提现
                    'money'         => $money,//变动金额
                    'before_money'  => floatval($userInfo['balance']),//变动前金额
                    'after_money'   => floatval($userInfo['balance']) + $money,//变动后金额
                    'data_id'       => $id,
                    'type'          => 1,
                    'remark'        => '取消提现，提现备注：' . $descript,
                ];
                //p($balances_records);
                model('AgentsBalancesRecords')->userBalance($balances_records);

                //删除提现订单
                model('AgentsWithdrawal')->where(['id'=>$id])->update(['status'=>2,'remark'=>$descript]);

                //提交事务
                $this->commit();
                return true;
            }

            // 回滚事务
            $this->rollback();
            $this->error = '修改余额失败';

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            $this->error = $e->getMessage();

        }
        return false;
    }

    /** 转赠余额给下级代理
     * @author xi 2019/9/10 15:55
     * @Note
     * @param $agentId
     * @param $money
     * @return array
     * @throws \think\exception\PDOException
     */
    public function gift($agentId,$money){
        if( !$agentId || !$money){
            return ['code'=>0,'msg'=>'参数错误'];
        }

        try{
            $thisId = session('agents')['id'];
            //开启事务
            $this->startTrans();
            //获取当前的用户的余额信息
            $thisBalanceInfo = $this->balanceInfo();
            if(!$thisBalanceInfo || empty($thisBalanceInfo)){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'找不到转赠者的余额信息'];
            }

            //比对余额信息
            if( (float)$thisBalanceInfo['balance'] < (float)$money ){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'转赠的余额不足，请重新输入'];
            }

            //确认上下级关系
            $agentInfo = model('Agents')->where(['id'=>$agentId])->find();
            if(!$agentInfo || empty($agentInfo)){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'找不到下级代理'];
            }

            if($agentInfo['tid'] != $thisId ){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'只能给下级代理转赠余额'];
            }

            //查找下级余额信息
            $agentBalanceInfo = $this->balanceInfo($agentId);
            if(!$agentBalanceInfo || empty($agentBalanceInfo)){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'找不到下级代理的余额信息'];
            }

            //执行转赠
            //扣除转赠者的余额
            $res = $this->where(['agent_id'=>$thisId])->setDec('balance',(float)$money);
            if(!$res){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'扣除转赠者余额失败'];
            }

            $balances_records = [
                'agent_id'      => $thisId,
                'scene'         => 4,//4 转赠
                'money'         => $money,//变动金额
                'before_money'  => (float)$thisBalanceInfo['balance'],//变动前金额
                'after_money'   => (float)$thisBalanceInfo['balance'] - (float)$money,//变动后金额
                'data_id'       => session('agents')['id'],
                'type'          => 2,//扣除
                'remark'        => '转赠：' . '转赠余额'.(float)$money.'给下级代理('.$agentId.')',
            ];
            //p($balances_records);
            model('AgentsBalancesRecords')->userBalance($balances_records);

            $agentBalanceInfo = $this->where(['agent_id'=>$agentId])->find();

            //增加下级代理的余额
            $res = $this->where(['agent_id'=>$agentId])->setInc('balance',(float)$money);
            if(!$res){
                // 回滚事务
                $this->rollback();
                return ['code'=>0,'msg'=>'扣除转赠者余额失败'];
            }



            $balances_records = [
                'agent_id'      => $agentId,//增加
                'scene'         => 4,//4 转赠
                'money'         => $money,//变动金额
                'before_money'  => (float)$agentBalanceInfo['balance'],//变动前金额
                'after_money'   => (float)$agentBalanceInfo['balance'] + (float)$money,//变动后金额
                'data_id'       => session('agents')['id'],
                'type'          => 1,
                'remark'        => '转赠：' . '上级('.session('agents')['name'].')转赠余额'.(float)$money,
            ];
            //p($balances_records);
            model('AgentsBalancesRecords')->userBalance($balances_records);

            //提交事务
            $this->commit();
            return ['code'=>1,'msg'=>'转赠成功'];

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            $this->error = $e->getMessage();
            return ['code'=>0,'msg'=>$e->getMessage()];
        }


    }


}
