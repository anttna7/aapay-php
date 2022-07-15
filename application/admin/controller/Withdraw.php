<?php
/**
 * @Author Quincy  2019/1/8 下午5:36
 * @Note 抢单管理控制器
 */

namespace app\admin\controller;
use app\common\model\UserWithdrawal;
use lib\Http;
use app\common\service\Sign;

class Withdraw extends AdminBase
{


    /**
     * @author xi 2019/1/17 10:13 AA支付 <8*5·888790`6@qq.com>
     * @Note 提现抢单列表页
     * @return \think\response\View
     * @throws \think\exception\DbException
     */
    public function index(){

        $sOrderNo = input('order_no','');
        $sOutOrderNo = input('out_order_no','');
        $sOrderAmount = input('order_amount','');
        $user_name = input('user_name','');
        $merchant_name = input('merchant_name','');
        $sOrderAccountName = input('order_account_name','');
        $sOrderStatus = input('order_status','');
        $sOrderReview = input('order_review','');
        $sOrderBankType = input('order_bank_type','');
        $sOrderStime = input('start_time','');
        $sOrderTtime = input('end_time','');

        $where=['is_split'=>0];

        if($sOrderAccountName){
            //找到收款账号ID
            $userBankIds = model('userBanks')->where(['account_name'=>$sOrderAccountName])->select();
            $inIds ='';
            if(!empty($userBankIds)){
                foreach($userBankIds as $k=>$v){
                    $inIds .= $v['id'].',';
                    //$inIds[] = $v['id'];
                }
            }
            $where['user_bank_id'] = ['IN',rtrim($inIds,',')];
        }

        // 码商id
        $merchant_id = '';
        if ($merchant_name) {
            $merchant_id = model('Merchants')->where(['name' => $merchant_name])->value('id') ?: -1;
        }

        // 盘口id
        $user_id = '';
        if ($user_name) {
            $user_id = model('Users')->where(['name' => $user_name])->value('id') ?: 0;
        }

        if($sOrderReview){
            $where['review'] = $sOrderReview;
        }
        if($sOrderBankType){
            $where['bank_type'] = $sOrderBankType;
        }
        if($sOrderStime && $sOrderTtime){
            // $where['rob_time'] = $sOrderBankType;
            $where['create_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
//            $where['update_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }

        $withdrawList = UserWithdrawal::with('userBank.banks,muser,merchants')
            ->UnitId($this->unitId)
            ->Status($sOrderStatus)
            ->UserId($user_id)
            ->MerchantId($merchant_id)
            ->OrderNo($sOrderNo)
            ->OutTradeNo($sOutOrderNo)
            ->Amount($sOrderAmount)
            ->where($where)
            ->order('id desc')
//            ->order('review asc, apply_time desc')
            ->paginate(10,false,['query'=>request()->param()]);

        //p(collection($withdrawList->all())->toArray());

        $bankTypeList = config('dictionary')['bank_type'];//收款账户类型
        $withdrawOrderStatus = config('dictionary')['withdraw_order_status'];//提现订单状态
        $reviewStatus = config('dictionary')['review_status'];//审核状态

        //dump($withdrawList->toArray());die;
        $view_data=[
            'withdrawList'         =>  $withdrawList,
            'bankTypeList'         =>  $bankTypeList,
            'withdrawOrderStatus'  =>  $withdrawOrderStatus,
            'reviewStatus'         =>  $reviewStatus,
            'statisticsMoney'      =>  model('UserWithdrawal')->statisticsMoney($user_id, $merchant_id) // 统计金额
        ];

        //输出视图
        return view('withdrawal/index',$view_data);
    }


    /** 分发抢单列表
     * @author xi 2019/7/9 18:15
     * @Note
     * @return \think\response\View
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function indexsplit(){
        $sOrderNo = input('order_no','');
        $sOutOrderNo = input('out_order_no','');
        $sOrderAmount = input('order_amount','');
        $user_name = input('user_name','');
        $sOrderAccountName = input('order_account_name','');
        $sOrderStatus = input('order_status','');
        $sOrderReview = input('order_review','');
        $sOrderBankType = input('order_bank_type','');
        $sOrderStime = input('s','');
        $sOrderTtime = input('t','');

        $where=['is_split'=>1];

        if($sOrderAccountName){
            //找到收款账号ID
            $userBankIds = model('userBanks')->where(['account_name'=>$sOrderAccountName])->select();
            $inIds ='';
            if(!empty($userBankIds)){
                foreach($userBankIds as $k=>$v){
                    $inIds .= $v['id'].',';
                    //$inIds[] = $v['id'];
                }
            }
            $where['user_bank_id'] = ['IN',rtrim($inIds,',')];
        }


        // 盘口id
        $user_id = '';
        if ($user_name) {
            $user_id = model('Users')->where(['name' => $user_name])->value('id') ?: 0;
        }

        if($sOrderReview){
            $where['review'] = $sOrderReview;
        }
        if($sOrderBankType){
            $where['bank_type'] = $sOrderBankType;
        }
        if($sOrderStime && $sOrderTtime){
            // $where['rob_time'] = $sOrderBankType;
            $where['update_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }

        //实例化
        $UserWithdrawal = UserWithdrawal::with([
            'userBank.banks',
            'muser',
            'merchants',
            'assists' => function($query) {
                return $query->where(['status'=>['<>',3]]);
            },
        ]);

        $withdrawList = $UserWithdrawal
            ->UnitId($this->unitId)
            ->Status($sOrderStatus)
            ->UserId($user_id)
            ->OrderNo($sOrderNo)
            ->OutTradeNo($sOutOrderNo)
            ->Amount($sOrderAmount)
            ->where($where)
            ->order('id desc')
//            ->order('review asc, apply_time desc')
            ->paginate(10);

        $bankTypeList = config('dictionary')['bank_type'];//收款账户类型
        $withdrawOrderStatus = config('dictionary')['widthdrawal_assists_status'];//提现订单状态
        $reviewStatus = config('dictionary')['review_status'];//审核状态

        //dump($withdrawList->toArray());die;
        $view_data=[
            'withdrawList'         =>  $withdrawList,
            'bankTypeList'         =>  $bankTypeList,
            'withdrawOrderStatus'  =>  $withdrawOrderStatus,
            'reviewStatus'         =>  $reviewStatus,
            'statisticsMoney'      =>  model('UserWithdrawal')->statisticsMoneySplit($user_id) // 统计金额
        ];

        //输出视图
        return view('withdrawal/index_split',$view_data);
    }


    /**
     * @author xi 2019/1/17 10:32 AA支付 <8*5·888`7906@qq.com>
     * @Note 管理员取消订单
     * @return \think\response\Json
     */
    public function cancleWithdrawalOrder(){
        if (request()->isPost()) {
            $postData = input('post.','');

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }
           // p($postData);
            //管理员取消码商订单
            $res = model('UserWithdrawal')->adminCancleWithdrawOrder($postData);

            if($res){
                addAdminLog('抢单管理-取消抢单，抢单ID：' . $postData['id'], 'action'); // 日志
                return json(['code'=>1,'msg'=>'取消抢单成功']);
            }
            return json(['code'=>0,'msg'=>'参数错误']);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    
    /**
     * @Note 允许会员抢单
     * @return \think\response\Json
     */
    public function statusPermitEndeavour(){
        if (request()->isPost()) {
            $postData = input('post.','');
            $unitId = session('admin.unit_id');
            $operator = session('admin.id');

            $orderId = $postData['id'];

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            $record = model('UserWithdrawal')->where(["id" => $orderId])->find();
            if (!$record) {
                return json(['code'=>-1, 'msg'=>'订单不存在。']);
            }
            if ($record['unit_id'] != $unitId) {
                return json(['code'=>-1, 'msg'=>'无权操作。'.$unitId.", " . $record['unit_id']]);
            }
            $merchant_id = $record['merchant_id'];
            $remark = "平台操作：允许码商抢单。[" . $operator . "]";
            // 更新订单
            $updata = [
                'remark'      => $remark,
                'merchant_id' => 0,
                'status' => UserWithdrawal::STATUS_MEMBER_WITHDRAWAL,
            ];
            $res = model('UserWithdrawal')->where(['id'=>$orderId,'status'=>['in', '0']])->update($updata);

            if($res){
                // 插入抢单操作记录
                $addData['user_id'] = $record['user_id'];
                $addData['merchant_id'] = 0;
                $addData['withdrawal_id'] = $orderId;
                $addData['remark'] = $remark;
                model('UserWithdrawalRecords')->addRecord($addData);
            }

            if($res){
                addAdminLog('抢单管理-允许抢单，订单ID：' . $orderId, 'action'); // 日志
                return json(['code'=>1,'msg'=>'设置允许抢单成功']);
            }
            return json(['code'=>0,'msg'=>'参数错误']);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    /**
     * @Note 禁止会员抢单
     * @return \think\response\Json
     */
    public function statusForbidEndeavour(){
        if (request()->isPost()) {
            $postData = input('post.','');
            $unitId = session('admin.unit_id');
            $operator = session('admin.id');

            $orderId = $postData['id'];

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            $record = model('UserWithdrawal')->where(["id" => $orderId])->find();
            if (!$record) {
                return json(['code'=>-1, 'msg'=>'订单不存在。']);
            }
            if ($record['unit_id'] != $unitId) {
                return json(['code'=>-1, 'msg'=>'无权操作。'.$unitId.", " . $record['unit_id']]);
            }
            $merchant_id = $record['merchant_id'];
            $remark = "平台操作：禁止码商抢单。[" . $operator . "]";
            // 更新订单
            $updata = [
                'remark'      => $remark,
                'merchant_id' => 0,
                'status' => UserWithdrawal::STATUS_UNAUDIT,
            ];
            $res = model('UserWithdrawal')->where(['id'=>$orderId,'status'=>['in', '1']])->update($updata);

            if($res){
                // 插入抢单操作记录
                $addData['user_id'] = $record['user_id'];
                $addData['merchant_id'] = 0;
                $addData['withdrawal_id'] = $orderId;
                $addData['remark'] = $remark;
                model('UserWithdrawalRecords')->addRecord($addData);
            }

            if($res){
                addAdminLog('抢单管理-禁止抢单，订单ID：' . $orderId, 'action'); // 日志
                return json(['code'=>1,'msg'=>'设置禁止抢单成功']);
            }
            return json(['code'=>0,'msg'=>'参数错误']);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    /**
     * @Note 由平台直接出款
     * @return \think\response\Json
     */
    public function statusPlatformRemitting(){
        if (request()->isPost()) {
            $postData = input('post.','');
            $unitId = session('admin.unit_id');
            $operator = session('admin.id');

            $orderId = $postData['id'];

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            $record = model('UserWithdrawal')->where(["id" => $orderId])->find();
            if (!$record) {
                return json(['code'=>-1, 'msg'=>'订单不存在。']);
            }
            if ($record['unit_id'] != $unitId) {
                return json(['code'=>-1, 'msg'=>'无权操作。'.$unitId.", " . $record['unit_id']]);
            }
            $merchant_id = $record['merchant_id'];
            $remark = "平台操作：禁止码商抢单。[" . $operator . "]";
            // 更新订单
            $updata = [
                'remark'      => $remark,
                'merchant_id' => 0,
                'status' => UserWithdrawal::STATUS_PLATFORM_REMITTING,
            ];
            $res = model('UserWithdrawal')->where(['id'=>$orderId,'status'=>['in', '0']])->update($updata);

            if($res){
                // 插入抢单操作记录
                $addData['user_id'] = $record['user_id'];
                $addData['merchant_id'] = 0;
                $addData['withdrawal_id'] = $orderId;
                $addData['remark'] = $remark;
                model('UserWithdrawalRecords')->addRecord($addData);
            }

            if($res){
                addAdminLog('抢单管理-禁止抢单，订单ID：' . $orderId, 'action'); // 日志
                return json(['code'=>1,'msg'=>'设置禁止抢单成功']);
            }
            return json(['code'=>0,'msg'=>'参数错误']);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    /**
     * @Note 取消提现订单
     * @param id    提现订单ID
     * @param comment    备注信息
     * @return \think\response\Json
     */
    public function statusCancelWithdrawal(){
        if (request()->isPost()) {
            $postData = input('post.','');
            $orderId = $postData["id"];
            $comment = trim($postData["comment"]);

            $unitId = session('admin.unit_id');
            $operator = session('admin.id');

            if (empty($comment)) {
                return json(['code'=>-1, 'msg'=>'备注信息不能为空。']);
            }

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            $res = model('UserWithdrawal')->statusCancelWithdrawal($operator, $unitId, $orderId, $comment);

            return json($res);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    /**
     * @Note 上传凭证确认
     * @param id    提现订单ID
     * @param comment    备注信息
     * @return \think\response\Json
     */
    public function statusVoucherUploaded(){
        if (request()->isPost()) {
            $postData = input('post.','');
            $orderId = $postData["id"];
            $comment = trim($postData["comment"]);
            $voucher = trim($postData["voucher"]);  // 凭证信息
            
            $unitId = session('admin.unit_id');
            $operator = session('admin.id');

            if (empty($comment)) {
                return json(['code'=>-1, 'msg'=>'备注信息不能为空。']);
            }
            if (empty($voucher)) {
                return json(['code'=>-1, 'msg'=>'必须上传出款凭证图片。']);
            }

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }
            
            $orderInfo = model('UserWithdrawal')->where(["id" => $orderId])->find();
            if (!$orderInfo) {
                return json(['code'=>-1,'msg'=>'订单不存在。'.$orderId.json_encode($orderInfo)]);
            }
            if ($orderInfo['unit_id'] != $unitId) {
                return json(['code'=>-1,'msg'=>'只能出款当前分站的申请。']);
            }

            // 只有在平台接单状态下才可以上传凭证
            if ($orderInfo['status'] != 8) {
                return json(['code'=>-1,'msg'=>'当前订单状态不符。']);
            }

            //写入抢单操作记录
            $addData['user_id'] = $operator;
            $addData['id'] = $orderId;
            $res = model('UserWithdrawal')->adminUploadVouher($addData);

            if($res){
                addAdminLog('抢单管理-平台出款完成，id：' . $postData['id'], 'action');

                //回调接口
                $orderInfo = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
                if($orderInfo['is_api']==1){
                    $this->callback($orderInfo,true);
                }

                return json(['code'=>1,'msg'=>'打款审核成功']);
            }
            return json(['code'=>0,'msg'=>'打款审核失败']);
        }
        return json(['code'=>0,'msg'=>'参数错误']);
    }
    /**
     * @author xi 2019/1/24 18:21 AA支付 <8*5·8887906@qq.com>
     * @Note 查看订单详情
     * @return \think\response\Json
     */
    public function getOrderInfo(){
        if (request()->isGet()) {
            $postData = input('get.','');

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            //查看订单详情
            $thisInfo = UserWithdrawal::with('userBank.banks,muser,merchants')
                ->find($postData['id']);

            $bankType = config('dictionary')['bank_type'];
            if(isset($thisInfo->user_bank->bank_type) && isset($bankType[$thisInfo->user_bank->bank_type])){
                $thisInfo->user_bank->bank_type_str = $bankType[$thisInfo->user_bank->bank_type];
            }
            if($thisInfo->images){
                $imagesArray = explode('|',$thisInfo->images);
                $images='';
                foreach($imagesArray as $k=>$v){
                    $images.='<a href="'.$v.'" target="_blank"><img width="50px" src="'.$v.'" alt=""></a>';
                }
                $thisInfo->images = $images;
            }
            //dump($thisInfo->toArray());die;

            $actionList = model('UserWithdrawalRecords')::with('merchant,user')
                ->where(['withdrawal_id'=>$postData['id']])
               // ->fetchSql(true)
                ->select();
            //p($actionList);
            $view_data=[
                'thisInfo'      =>  $thisInfo,
                'actionList'    =>  $actionList,
                'bankList'      => model('Banks')->select(),
            ];

            //输出视图
            return view('withdrawal/order_info',$view_data);
        }

    }

        /**
     * @author xi 2019/1/24 18:21 AA支付 <8*5·8887906@qq.com>
     * @Note 查看订单详情
     * @return \think\response\Json
     */
    public function getOrderInfoJson(){
        if (request()->isGet()) {
            $postData = input('get.','');

            //验证
            $result = $this->validate($postData,'WithdrawValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            //查看订单详情
            $thisInfo = UserWithdrawal::with('userBank.banks,muser,merchants')
                ->find($postData['id']);

            $bankType = config('dictionary')['bank_type'];
            if(isset($thisInfo->user_bank->bank_type) && isset($bankType[$thisInfo->user_bank->bank_type])){
                $thisInfo->user_bank->bank_type_str = $bankType[$thisInfo->user_bank->bank_type];
            }
            if($thisInfo->images){
                $imagesArray = explode('|',$thisInfo->images);
                $images='';
                foreach($imagesArray as $k=>$v){
                    $images.='<a href="'.$v.'" target="_blank"><img width="50px" src="'.$v.'" alt=""></a>';
                }
                $thisInfo->images = $images;
            }
            //dump($thisInfo->toArray());die;

            $actionList = model('UserWithdrawalRecords')::with('merchant,user')
                ->where(['withdrawal_id'=>$postData['id']])
               // ->fetchSql(true)
                ->select();
            //p($actionList);
            $view_data=[
                'thisInfo'      =>  $thisInfo,
                'actionList'    =>  $actionList,
                'bankList'      => model('Banks')->select(),
            ];

            //输出视图
            return json(['code'=>1, 'msg'=>$view_data]);
        }

    }
    /**
     * @author xi 2019/1/24 18:27 AA支付 <8*5·8887`906@qq.com>
     * @Note 审核打款
     * @return \think\response\Json
     */
    public function orderReview(){
        if (request()->isPost()) {
            $postData = input('post.', '');

            //验证
            $result = $this->validate($postData, 'WithdrawValidate.id');
            if ($result != 1) {
                return json(['code' => -1, 'msg' => $result]);
            }
           
            //通过审核，增加码商余额
            $res = model('MerchantsBalance')->review($postData['id']);
            if($res){
                addAdminLog('抢单管理-审核通过，id：' . $postData['id'], 'action');
                $orderInfo = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
                if($orderInfo['is_api']==1){
                    $this->callback($orderInfo,true);
                }
                return json(['code'=>1,'msg'=>'打款审核成功']);
            }
            return json(['code'=>0,'msg'=> model('MerchantsBalance')->getError()]);
        }
    }

    /** 平台直接确认提现订单
     * @author xi 2019/3/6 13:37
     * @Note
     * 这时需要注意两个问题：
     * 1.   当此订单有部分被抢单时，应处理相关部分
     * 2.   需要显示
     * @return \think\response\Json
     */
    public function adminWithdrawalOrder(){
        if (request()->isPost()) {
            $postData = input('post.', '');

            //验证
            $result = $this->validate($postData, 'WithdrawValidate.id');
            if ($result != 1) {
                return json(['code' => -1, 'msg' => $result]);
            }
            // 获取当前提现记录
            $withdrawRes = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
            if (!$withdrawRes) {
                return json(['code' => -1, 'msg' => '未知提现记录。']);
            }
            
            //直接修改提现订单状态为已完成，已审核
            $res = model('UserWithdrawal')->update(['status'=>5,'review'=>2],['id'=>$postData['id']]);

            if($res){
                //写入抢单操作记录
                $addData['user_id'] = 0;
                $addData['merchant_id'] = 0;
                $addData['withdrawal_id'] = $postData['id'];
                $addData['remark'] = '平台直接确认';
                model('UserWithdrawalRecords')->addRecord($addData);
                addAdminLog('抢单管理-平台直接确认，id：' . $postData['id'], 'action');

                //回调接口
                $orderInfo = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
                if($orderInfo['is_api']==1){
                    $this->callback($orderInfo,true);
                }

                return json(['code'=>1,'msg'=>'打款审核成功']);
            }
            return json(['code'=>0,'msg'=>'打款审核失败']);
        }
    }

    /**
     * @author xi 2019/3/6 13:37
     * @Note    平台直接驳回提现订单
     * @return \think\response\Json
     */
    public function adminWithdrawalOrderbh(){
        if (request()->isPost()) {
            $postData = input('post.', '');

            //验证
            $result = $this->validate($postData, 'WithdrawValidate.id');
            if ($result != 1) {
                return json(['code' => -1, 'msg' => $result]);
            }
            $orderInfo = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
            $res = model('UserWithdrawal')->delOrderApi($orderInfo['order_no'],$orderInfo['user_id']);
            
            //回调接口
            if($orderInfo['is_api']==1){
                $this->callback($orderInfo,false);
            }

            return json($res);
        }
    }
    
    /**
     * @author xi 2019/3/6 13:37
     * @Note    补发通知
     * @return \think\response\Json
     */
    public function manualCallback(){
        if (request()->isPost()) {
            $postData = input('post.', '');

            //验证
            $result = $this->validate($postData, 'WithdrawValidate.id');
            if ($result != 1) {
                return json(['code' => -1, 'msg' => $result]);
            }

            $orderInfo = model('UserWithdrawal')->where(['id'=>$postData['id']])->find();
            $unitId = session('admin.unit_id');
            if ($orderInfo['unit_id'] != $unitId) {
                return json(['code' => -1, 'msg' => "无权操作此订单。"]);
            }
            //回调接口
            if($orderInfo['is_api']==1){
                $this->callback($orderInfo,false);
            }

            return json($res);
        }
    }
    /** 平台回调提现qpi
     * @author xi 2019/4/3 15:11
     * @Note
     * @param $orderInfo
     * @param $is
     */
    public function callback($orderInfo,$is){
        //获取用户信息
        $userInfo = model('Users')->where(['id'=>$orderInfo['user_id']])->find();

        if(!$orderInfo['callback_url']){
            return false;
        }
        if(!$userInfo){
            return false;
        }
        return model("UserWithdrawal")->callback($orderInfo["id"]);
    }

    /** 审核ip提现白名单列表
     * @author xi 2019/5/29 11:14
     * @Note
     * @return \think\response\View
     */
    public function userip(){

        $list = model('UserWithdrawalIp')::with('user')->UnitId($this->unitId)->order('status asc,id desc')->paginate(10);

        $view_data=[
            'list'      =>  $list,
        ];

        //输出视图
        return view('withdrawal/userip',$view_data);
    }

    /** 审核ip提现白名单
     * @author xi 2019/5/23 14:33
     * @Note
     * @return \think\response\Json
     */
    public function userWithdrawalIp(){

        $userId = input('post.user_id','');
        $ip = input('post.ip','');
        if(!$userId || !$ip){
            return json(['code'=>0,'msg'=>'参数错误']);
        }

        model('UserWithdrawalIp')->update(['status'=>1],['user_id'=>$userId,'status'=>0,'ip'=>$ip]);
        addAdminLog(session('admin')['name'].'管理员审核提现IP成功，商户（'.$userId.'）IP：' . $ip, 'action');
        return json(['code'=>1,'msg'=>'审核成功']);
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
            $moneyed = model('UserWithdrawalAssists')->where(['withdrawal_id'=>$postData['id'],'status'=>['<>',3]])->sum('money');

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

    /** 操作记录
     * @author xi 2019/7/9 16:34
     * @Note
     * @return \think\response\Json|\think\response\View
     */
    public function getOrderRecords(){
        if (request()->isGet()) {
            $postData = input('get.', '');

            if(!$postData['id']) return json(['code'=>0,'msg'=>'参数错误']);
            if(!$postData['merchant_id']) return json(['code'=>0,'msg'=>'参数错误']);

            $list = model('UserWithdrawalRecords')->with('merchant,user')->where(['split_id'=>$postData['id'],'merchant_id'=>$postData['merchant_id']])->select();

            $view_data=[
                'list' => $list,
            ];

            //输出视图
            return view('withdrawal/withdrawal_record',$view_data);
        }
    }

    /**
     * @author xi 2019/7/11 18:37
     * @Note
     * @return \think\response\Json
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function splitOrderSuccss(){
        if (request()->isPost()) {
            $postData = input('post.', '');
            $model = model('UserWithdrawalAssists');
            $id = input('post.id');
            $orderInfo = $model->where(['id'=>$id,'status'=>['<>',3]])->find();
            if(empty($orderInfo)) return json(['code'=>0,'msg'=>'订单已取消']);
            //结算
            $return = $model->splitOrderSuccess($orderInfo);
           if($return['code']==1){
               addAdminLog('抢单管理-确认抢单，抢单ID：' . $postData['id'], 'action'); // 日志
           }
            return json($return);
        }
    }

    /**
     * 上传图片
     * @return \think\response\Json
     */
    public function uploadFileImage(){

        $files = request()->file('file');
        if (empty($files)) {
            return json(['code' => 0, 'msg' => '没有获取到上传文件']);
        }

        $setting = getVariable('setting',$this->merchants['unit_id']);

        if(isset($setting['uploadTpye']) && $setting['uploadTpye'] == 1){
            //获取模块名称
            $model = strtolower(request()->module());
            //获取登录id
            $userId = $this->merchants;
            //获取本地上传文件路径
            $filePath = $files->getInfo()['tmp_name'];
            //七牛云上传
            $result = (new Qiniu())->qiniuUpload($filePath,$model,$userId);
        } else if( isset($setting['uploadTpye']) && $setting['uploadTpye'] == 2 ){
            //获取模块名称
            $model = strtolower(request()->module());
            //获取登录id
            $userId = $this->merchants;
            //获取本地上传文件路径
            $filePath = $files->getInfo();
            //阿里云上传
            $result = (new AlipayOss())->oss_uploadImage($filePath, $model, $userId);
        } else {
            $img['file'] = $files->getInfo();
            $result = uploadImgs($img);
        }

        return json($result);
    }
}