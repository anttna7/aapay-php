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
use app\common\service\Account;
use app\common\service\Sign;
use lib\Http;
use Think\Log;

class UserWithdrawal extends BaseModel
{

    use SoftDelete;
    protected $deleteTime = 'delete_time';

    const STATUS_UNAUDIT = 0;   // 待审核，提现订单的初始状态
    const STATUS_MEMBER_WITHDRAWAL = 1; // 允许码商抢单
    const STATUS_MEMBER_REMITTING = 2;  // 码商待出
    const STATUS_PLATFORM_REMITTING = 8;  // 平台待出
    const STATUS_CHECKING = 3;  // 码商支付完成，等待平台确认
    const STATUS_CHECKED = 4;   // 平台确认下发，或平台下发完成
    const STATUS_CANCELED = 6;  // 订单已取消
    const STATUS_FINISHED = 5;  // 订单完成
    const STATUS_DISPUTE = 7;   // 存在争议的订单

    const STATUS_MESSAGE = [
        UserWithdrawal::STATUS_UNAUDIT => "待审核",
        UserWithdrawal::STATUS_MEMBER_WITHDRAWAL => "待抢单",
        UserWithdrawal::STATUS_PLATFORM_REMITTING => "平台待出",
        UserWithdrawal::STATUS_MEMBER_REMITTING => "码商待出",
        UserWithdrawal::STATUS_CHECKING => "待确认",
        UserWithdrawal::STATUS_CHECKED => "已确认",
        UserWithdrawal::STATUS_CANCELED => "已取消",
        UserWithdrawal::STATUS_FINISHED => "已完成",
        UserWithdrawal::STATUS_DISPUTE => "争议单"
    ];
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
        return $data['apply_time'] ? date('Y-m-d H:i:s', $data['apply_time']) : '';
    }

    public function getRobTimeAttr($value, $data)
    {
        return $data['rob_time'] ? date('Y-m-d H:i:s', $data['rob_time']) : '';
    }
    public function getDealTimeAttr($value, $data)
    {
        return $data['deal_time'] ? date('Y-m-d H:i:s', $data['deal_time']) : '';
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
            $query->where('user_id', $userid);
        }

        return $query;
    }

    public function scopeMerchantId($query, $umerchantId)
    {
        //创建条件 执行查询
        if ($umerchantId) {
            return $query->where('merchant_id', $umerchantId);
        }
        return $query;
    }

    public function scopeOrderNo($query, $order_no)
    {
        //创建条件 执行查询
        if ($order_no) {
            return $query->where('order_no', $order_no);
        }
        return $query;
    }

    public function scopeAmount($query, $amount)
    {
        //创建条件 执行查询
        if ($amount) {
            return $query->where('amount', $amount);
        }
        return $query;
    }

    public function scopeOutTradeNo($query, $out_trade_no)
    {
        //创建条件 执行查询
        if ($out_trade_no) {
            return $query->where('out_trade_no', $out_trade_no);
        }
        return $query;
    }


    /**
     * @author xi
     * 模型关联 user_banks
     */
    public function userBank()
    {
       // $asdc = $this::onlyTrashed();
        return $this->belongsTo('UserBanks', 'user_bank_id', 'id')->removeOption('soft_delete');
    }

    /**
     * @author xi
     * 模型关联 user
     */
    public function muser()
    {
        return $this->belongsTo('Users', 'user_id', 'id')->removeOption('soft_delete');
    }


    public function merchants(){
        return $this->belongsTo('Merchants', 'merchant_id', 'id')->removeOption('soft_delete');
    }

    // 关联抢单附属表
    public function assists()
    {
        return $this->hasMany('UserWithdrawalAssists', 'withdrawal_id', 'id');
    }

    // 获取剩余可抢金额
    public function getSurplusMoneyAttr($key, $value)
    {
        $surplusMoney = 0;
        if ($value['is_split'] == 1) {
            $successMoney = $this->assists()->where(['status' => ['neq', 3]])->sum('money');
            $surplusMoney = $value['amount'] - $successMoney;
        } else {
            $surplusMoney = $value['amount'];
        }

        return $surplusMoney;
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
        try{
            $this->startTrans();
            //查询该订单所有信息数据
            $orderInfo = $this->Id($data['id'])->UnitId(cookie('unitId'))->find();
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
            $updateRes=$this->where(['id' => $data['id']])->update($update);

            if($updateRes){
                //写入抢单操作记录
                $addData['user_id'] = $data['user_id'];
                $addData['merchant_id'] = $merchants['id'];
                $addData['withdrawal_id'] = $data['id'];
                $addData['remark'] = '商户（ID:'.$merchants['id'].'）抢单成功';
                $res = model('UserWithdrawalRecords')->addRecord($addData);
                if(!$res){
                    //更新失败回滚
                    $this->rollback();
                    return false;
                }

                //抢单成功
                $this->commit();
                return true;
            }

            //更新失败回滚
            $this->rollback();
            return false;

        } catch (\Exception $e) {
            // 回滚事务
            $this->rollback();
            return false;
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

        $res = $this->where(['merchant_id'=>$merchants['id'],'status'=>['in', '2, 3']])->Id($data['id'])->update($updata);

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
        $res = model('UsersBalance')->backBalance($data['id'], $data['remark']);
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
        $data['create_time'] = time();
        return (int)$oderId = $this->insertGetId($data);
    }


    /**
     * 检测所有提现订单，超过30分钟未处理，返回等待抢单列表
     * @author xi 2019/1/7 13:57
     * @Note status = 1  等待抢单列表 merchant_id = 0
     */
    public function grabOrderNo(){
        $overdueTime=time() - 60 * 30;
        $updata = [
            'remark'      => '30分钟逾期未处理,系统自动返回订单',
            'merchant_id' => 0,
            'status' => 1,
        ];

        //查找30分钟未处理的提现订单
        $lists = $this->field('id,user_id,merchant_id,amount')->where(['rob_time'=>['<=',$overdueTime],'status'=>2,'is_api'=>0, 'is_split' => 0])->select();


        //查找30分钟未处理的分发提现订单
        $listSplit = model('UserWithdrawalAssists')->where(['create_time'=>['<=',$overdueTime],'status'=>1])->select();
        //p($listSplit);
       // p($lists);

        //开启事务

        try{
            $this->startTrans();

            $this->save($updata,['rob_time'=>['<=',$overdueTime],'status'=>2,'is_api'=>0, 'is_split' => 0]);
            model('UserWithdrawalAssists')->save(['status'=>3], ['create_time'=>['<=',$overdueTime],'status'=>1]);
            //print_r($listSplit);
            if(!empty($listSplit)){
                $withdrawalList = [];
                foreach($listSplit as $k=>$v){

                    $withdrawalList[] = $v['withdrawal_id'];
                    $data = [];
                    $data['user_id'] = $v['user_id'];
                    $data['merchant_id'] = $v['merchant_id'];
                    $data['withdrawal_id'] = $v['withdrawal_id'];
                    $data['split_id'] = $v['id'];
                    $data['money'] = $v['money'];
                    $data['create_time'] = time();
                    $data['remark'] = '商户（ID:'.$v['merchant_id'].'）抢单成功后，30分钟未处理，系统返回订单';
                    model('UserWithdrawalRecords')->insert($data);
                    //返回额度
                    (new Account)->withdrawalId($v['withdrawal_id'],(float)$v['money'],'Add',(float)$v['amount']);
                }

                $withdrawalList = array_unique($withdrawalList);
                $this->where('id', 'in', $withdrawalList)->update($updata);

            }

            //更新成功，写入提现订单记录
            foreach($lists as $k=>$v){
                $data = [];
                $data['user_id'] = $v['user_id'];
                $data['merchant_id'] = $v['merchant_id'];
                $data['withdrawal_id'] = $v['id'];
                $data['money'] = $v['amount'];
                $data['create_time'] = time();
                $data['remark'] = '商户（ID:'.$v['merchant_id'].'）抢单成功后，30分钟未处理，系统返回订单';
                model('UserWithdrawalRecords')->insert($data);

            }

            $this->commit();
            return true;

            //更新失败回滚
            $this->rollback();

        } catch (\Exception $e) {

            // 回滚事务
            $this->rollback();
            return $e->getMessage();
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

    /**管理员上传出金凭证，直接通过
     * @author xi 2019/1/17 11:01
     * @Note
     * @param $data
     * @return bool
     */
    public function adminUploadVouher($data){

        //修改订单绑定的码商id merchant_id=0
        //组装数据
        $updata = [
           // 'remark'      => $data['remark'],
            'remark'      => '平台出款完成(ID：'.$data['user_id'].')',
            'merchant_id' => 0,
            'status' => 5,
            'review' => 2
        ];

        $res = $this->where(['id'=>$data['id'],'status'=>['in', '8']])->update($updata);

        if($res){
            //插入抢单操作记录
            $addData['user_id'] = $data['user_id'];
            $addData['merchant_id'] = $data['merchant_id'];
            $addData['withdrawal_id'] = $data['id'];
            $addData['remark'] = '平台出款完成（ID:'.$data['user_id'].'）抢单';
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

        try {
            $this->startTrans();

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


    /** api  请求申请提现订单
     * @author xi 2019/4/1 18:02
     * @Note
     * @param $data
     * @param $userId
     * @return array
     * @throws \think\exception\PDOException
     */
    public function creatWithdrawalOrder($data,$userId){
        if(floatval($data['money']) <= 0){
            return ['code'=>0,'msg'=>'余额不足，无法申请提现'];
        }

        try {
            $this->startTrans();
            //获取用户余额信息
            $userBalance = model('UsersBalance')->where(['user_id'=>$userId])->find();
            if(floatval($userBalance['balance']) < floatval($data['money'])){
                $this->rollback();
                return ['code'=>0,'msg'=>'余额不足，无法申请提现'];
            }

            //扣除余额
            $updateRes = model('UsersBalance')->update([
                'balance'=>floatval($userBalance['balance'])-floatval($data['money']),
                'use_money'=>floatval($userBalance['use_money'])+floatval($data['money']),
            ],['user_id'=>$userId]);

            if(!$updateRes || $updateRes===false){
                $this->rollback();
                return ['code'=>0,'msg'=>'余额不足，无法申请提现'];
            }

            $accountInfo = json_encode([
                'account_number' =>$data['account'],
                'bank_type' =>$data['bank_type'],
                'name' =>$data['name'],
                'bank_id' =>$data['bank_id'],
            ]);

            $unit_id = model('Users')->where('id',$userId)->value('unit_id');

            //组装提现参数
            $insertData = [
                'user_id'=>$userId,
                'is_api'=>1,
                'old_amount'=>$userBalance['balance'],
                'amount'=>$data['money'],
                'new_amount'=>floatval($userBalance['balance'])-floatval($data['money']),
                'status'=>0,   
                'apply_time'=>time(),
                'create_time'=>time(),
                'user_bank_id'=>0,
                'remark'=>$data['remark'],
                'callback_url'=>$data['callback'],
                'order_no'=>make_order_no(),
                'account_info'=>$accountInfo,
                'out_trade_no'=>$data['out_trade_no'],
                'unit_id'=>$unit_id,
            ];

            $orderId = $this->insertGetId($insertData);
            if($orderId>0){

                //写入金额流水
                $balances_records = [
                    'type'                => 2,//扣除
                    'scene'               => 3,//场景 1交易订单 2管理员操作 3提现
                    'user_id'             => $userId,
                    'money'               => $data['money'],//变动金额
                    'before_money'        => $insertData['old_amount'],//变动金额
                    'after_money'         => $insertData['new_amount'],//变动金额
                    'source_table'        => 'user_withdrawal',
                    'data_id'             => $orderId,
                    'descript'            => 'api申请提现',
                    'create_time'         => time()
                ];
                $res1 = model('UserBalancesRecords')->userBalance($balances_records);
                if(!$res1){
                    $this->rollback();
                    return ['code'=>0,'msg'=>'申请失败'];
                }

                //插入抢单操作记录
                $addData['user_id'] = $userId;
                $addData['merchant_id'] = 0;
                $addData['withdrawal_id'] = $orderId;
                $addData['remark'] = 'api申请提现';
                $res2 = model('UserWithdrawalRecords')->addRecord($addData);
                if(!$res2){
                    $this->rollback();
                    return ['code'=>0,'msg'=>'申请失败'];
                }

                $this->commit();
                //$insertData['id'] = $orderId;
                return ['code'=>1,'msg'=>'提现申请成功','data'=>['order_no'=>$insertData['order_no'],'callback_url'=>$insertData['callback_url'],'amount'=>$insertData['amount'],'out_trade_no'=>$data['out_trade_no']]];
            }
            $this->rollback();
            return ['code'=>0,'msg'=>'申请失败'];
        } catch (\Exception $e) {
            $this->rollback(); // 回滚事务
            return ['code'=>0,'msg'=>$e->getMessage()];
        }

    }
    /**取消订单
     * 
     */
    public function statusCancelWithdrawal($operator, $unitId, $orderId, $comment){
        // 获取提现订单
        $orderInfo = model('UserWithdrawal')->where(["id" => $orderId])->find();
        if (!$orderInfo) {
            return ['code'=>-1, 'msg'=>'订单不存在。'];
        }        
        
        if ($orderInfo['unit_id'] != $unitId) {
            return ['code'=>-1, 'msg'=>'无权操作。'];
        }
        $orderStatus = $orderInfo['status'];
        
        if (!in_array($orderStatus, [UserWithdrawal::STATUS_UNAUDIT, UserWithdrawal::STATUS_DISPUTE])) {
            return ['code'=>-1, 'msg'=>'状态转换不合法。'];
        }

        $merchant_id = $orderInfo['merchant_id'];
        $this->startTrans();
        // 更新订单
        $updata = [
            'remark'      => $comment,
            'status' => UserWithdrawal::STATUS_CANCELED,
        ];
        $res = $this->where(['id'=>$orderId,'status'=>['in', '0']])->update($updata);
        if(!$res) {
            return ['code'=>0,'msg'=>'操作失败1']; 
        }
        $balanceInfo = model('UsersBalance')->where(['user_id'=>$userId])->find();
        
        $userId = $orderInfo['user_id'];
        //返回金额 取消，增加商户余额
        $bres = model('UsersBalance')->update([
            'balance' =>  [ 'inc', ($orderInfo['amount'] + $orderInfo['fees']) ],
            'use_money' => [ 'dec', ($orderInfo['amount'] + $orderInfo['fees']) ],
        ],['user_id'=>$userId]);
        if(!$bres){
            $this->rollback();
            return ['code'=>0,'msg'=>'操作失败2'.$orderInfo['amount'].",". $orderInfo['fees'].",",$userId];
        }
        $comment = "平台操作：取消订单。[" . $operator . ", order: " . $orderId ."]" . $comment;
        //写入金额流水
        $balances_records = [
            'type'                => 1,// 1充值 2扣除
            'scene'               => 3,//场景 1交易订单 2管理员操作 3提现
            'user_id'             => $userId,
            'money'               => $orderInfo['amount'] + $orderInfo['fees'],//变动金额
            'before_money'        => $balanceInfo['balance'],//变动前金额
            'after_money'         => floatval($balanceInfo['balance'])+floatval($orderInfo['amount']) + $orderInfo['fees'],//变动后金额
            'source_table'        => 'user_withdrawal',
            'data_id'             => $orderInfo['id'],
            'descript'            => $comment,
            'create_time'         => time()
        ];
        $res = model('UserBalancesRecords')->userBalance($balances_records);
        if (!$res) {
            $this->rollback();
            return ['code'=>0,'msg'=>'操作失败3'.$res];
        }
        //插入抢单操作记录
        $addData['user_id'] = $userId;
        $addData['merchant_id'] = 0;
        $addData['withdrawal_id'] = $orderInfo['id'];
        $addData['remark'] = $comment;
        model('UserWithdrawalRecords')->addRecord($addData);
        $this->commit();

        if($orderInfo['is_api'] == 1) {
            model('UserWithdrawal')->callback($orderId);
        }
        if($res){
            addAdminLog('提现管理-取消提现，ID：' . $postData['id'], 'action'); // 日志
            return ['code'=>1,'msg'=>'取消成功'];
        }
        return ['code'=>0,'msg'=>'参数错误'];
    }

    /** 取消删除提现订单API
     * @author xi 2019/4/2 14:34
     * @Note
     * @param $order_no
     * @param $userId
     * @return array
     * @throws \think\exception\PDOException
     */
    public function delOrderApi($order_no,$userId){
        try {
            $this->startTrans();
            //查找订单
            $orderInfo = $this->where(['order_no'=>$order_no,'user_id'=>$userId])->find();
            //驳回
            $res = $this->where(['order_no'=>$order_no,'user_id'=>$userId])->update(['status'=>6]);

            if(!$res){
                $this->rollback();
                return ['code'=>0,'msg'=>'驳回失败'];
            }

            //查询余额信息
            $balanceInfo = model('UsersBalance')->where(['user_id'=>$userId])->find();
            //p($balanceInfo);
            //返回金额 取消，增加商户余额
            $bres = model('UsersBalance')->update([
                'balance' =>  [ 'inc', ($orderInfo['amount'] + $orderInfo['fees']) ],
                'use_money' => [ 'dec', ($orderInfo['amount'] + $orderInfo['fees']) ],
            ],['user_id'=>$userId]);

            if(!$bres){
                $this->rollback();
                return ['code'=>0,'msg'=>'驳回失败'];
            }

            $remark = '平台驳回提现订单：' . $order_no;

            //写入金额流水
            $balances_records = [
                'type'                => 1,// 1充值 2扣除
                'scene'               => 3,//场景 1交易订单 2管理员操作 3提现
                'user_id'             => $userId,
                'money'               => $orderInfo['amount'] + $orderInfo['fees'],//变动金额
                'before_money'        => $balanceInfo['balance'],//变动前金额
                'after_money'         => floatval($balanceInfo['balance'])+floatval($orderInfo['amount']) + $orderInfo['fees'],//变动后金额
                'source_table'        => 'user_withdrawal',
                'data_id'             => $orderInfo['id'],
                'descript'            => $remark,
                'create_time'         => time()
            ];
            model('UserBalancesRecords')->userBalance($balances_records);

            //插入抢单操作记录
            $addData['user_id'] = $userId;
            $addData['merchant_id'] = 0;
            $addData['withdrawal_id'] = $orderInfo['id'];
            $addData['remark'] = $remark;
            model('UserWithdrawalRecords')->addRecord($addData);

            $this->commit();
            //$insertData['id'] = $orderId;
            return ['code'=>1,'msg'=>'驳回提现订单成功'];

        }catch (\Exception $e){
            $this->rollback(); // 回滚事务
            return ['code'=>0,'msg'=>$e->getMessage()];
        }
    }

    /**
     * 统计金额（盘口提现、码商下发、待处理）
     * @author LvGang 2019/5/10 0010 15:51 AA支付 <858887906@qq.com>
     * @param int $uId      盘口id
     * @param int $mId      码商id
     * @return array
     */
    public function statisticsMoney($uId = 0, $mId = 0)
    {

        $user = $this->MerchantId($mId)->UserId($uId)->where(['is_split'=>0])->sum('amount');
        $merchant = $this->MerchantId($mId)->UserId($uId)->where(['review' => 2,'is_split'=>0])->sum('amount');
        return [
            'userMoney'     => $user,               // 盘口提现
            'merchantMoney' => $merchant,           // 码商下发
            'waitMoney'     => $user - $merchant    // 待处理
        ];
    }

    /** 统计分发抢单的金额（盘口提现、码商下发、待处理）
     * @author xi 2019/7/9 18:27
     * @Note
     * @param int $uId
     * @return array
     */
    public function statisticsMoneySplit($uId = 0){
        $user = $this->UserId($uId)->where(['is_split'=>1])->sum('amount');
        $merchant = model('UserWithdrawalAssists')->where(['user_id'=>$uId,'status' => 4])->whereOr(['user_id'=>$uId,'status' => 5])->sum('money');
        return [
            'userMoney'     => $user,               // 盘口提现
            'merchantMoney' => $merchant,           // 码商下发
            'waitMoney'     => $user - $merchant    // 待处理
        ];
    }

    /** 获取该提现订单，被抢额度记录
     * @author xi 2019/7/9 14:37
     * @Note
     * @return \think\response\Json|\think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function merchnatWithdrawal(){
        if (request()->isGet()) {
            $postData = input('get.', '');

            if(!$postData['id']) return json(['code'=>0,'msg'=>'参数错误']);

            $list = model('UserWithdrawalAssists')->with('merchants')->where(['withdrawal_id'=>$postData['id']])->paginate(15);

            //查看订单详情
            $orderInfo = model('UserWithdrawal')->find($postData['id']);

            //已被抢单额度
            $moneyed = model('UserWithdrawalAssists')->where(['withdrawal_id'=>$postData['id']])->sum('money');

            //剩余额度
            $moneying = $orderInfo['amount'] - $moneyed;
            $view_data=[
                'status_code'=>config('dictionary')['widthdrawal_assists_status'],
                'list' => $list,
                'orderInfo'=>$orderInfo,
                'moneyed'=>$moneyed,
                'moneying'=>$moneying,
            ];

            //输出视图
            return view('withdrawal/merchant_withdrawal',$view_data);
        }
    }

    /** 回调通知
     * @Note
     * @param $orderId  提现订单编号
     */
    public function callback($orderId){
        $orderInfo = model("UserWithdrawal")->where(['id' => $orderId])->find();
        
        if(!$orderInfo['callback_url']){
            return false;
        }
        
        // 获取商户信息
        $userId = $orderInfo['user_id'];
        $userInfo = model("Users")->where(['id' => $userId])->find();

        // 账户信息
        $accountInfo = json_decode($orderInfo['account_info']);
        Log::write("callback::------------:".$userInfo['mch_id'], 'debug'); 
        $app_key = $userInfo['mch_key'];
        $data =[
            'appid' => $userInfo['mch_id'],
            'order_no' => $orderInfo['order_no'],
            'out_trade_no' => $orderInfo['out_trade_no'],
            'money' => sprintf("%.2f",$orderInfo['amount']),
            'status' => $orderInfo['status'],
        ];
        $data['sign'] = (new Sign())->getSign($app_key, $data);
        $return = [
            'code' => 1,
            'msg' => '完成',
            'data' => $data,
        ];

        // 更新订单
        $recvMessage = Http::sendRequest($orderInfo['callback_url'], $return);
        Log::write("callback:-------------------------------::".json_encode($recvMessage), 'debug'); 
        $callbackData = [
            "callback_time" => time(),
            "callback_count" => intval($orderInfo['callback_count']) + 1,
        ];
        if ($recvMessage['msg'] == 'success') {
            $callbackData['callback_status'] = 2;
        }
        else {
            $callbackData['callback_status'] = 1;
        }
        model("UserWithdrawal")->where(['id'=>$orderId])->update($callbackData);
        // 保存操作记录
        $recordData = [
            'merchant_id' => $orderInfo['merchant_id'],
            'user_id' => $orderInfo['user_id'],
            'operator' => '-1',
            'withdrawal_id' => $orderInfo['id'],
            'unit_id' => $orderInfo['unit_id'],
            'remark' => json([
                "notify"=>$return,
                'return'=>$recvMessage
            ]),
            'create_time' => time()
        ];
        model("UserWithdrawalRecords")->addRecord($recordData);
    }


}
