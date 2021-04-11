<?php
namespace app\member\controller;

use app\common\model\UserWithdrawal;
use think\Paginator;
use think\Cache;
use app\common\service\Qiniu;
use app\common\service\AlipayOss;
use app\common\service\Account;

/**
 * 抢单控制器
 * @author xi
 * @package app\member\controller
 */
class GrabSheet extends MemberBase
{

    public function _initialize()
    {

        // 防止外挂请求
        $this->refuseRequest();

        //检测抢单信息。抢单成功，未处理，时间超过半个小时，自动回到等待抢单列表  rob_time（最后抢单时间）
        model('UserWithdrawal')->grabOrderNo();

    }



    /**
     * @author xi AA支付 <8*5·8887906@qq.com>
     * 等待抢单，提现订单列表
     * status=1 待抢单状态
     */
    public function index()
    {
        $sOrderNo = input('order_no','');
        $sOrderAmount = input('order_amount','');
        $sOrderUserId= input('order_user_id','');
        $sOrderAccountName = input('order_account_name','');
        $sOrderBankType = input('order_bank_type','');


        //echo $sOrderAccountName;

        $where['status']=1;
        // API请求的订单，也可以抢单
        // $where['is_api']=0;
        if($sOrderNo){
            $where['order_no'] = $sOrderNo;
        }
        if($sOrderAmount){
            $where['amount'] = $sOrderAmount;
        }
        if($sOrderUserId){
            $where['user_id'] = $sOrderUserId;
        }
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

        if($sOrderBankType){
            $where['bank_type'] = $sOrderBankType;
        }

        $bankTypeList = config('dictionary')['bank_type'];//收款账户类型

        //实例化
        $grabSheetList = UserWithdrawal::with([
                'userBank.banks',
                'muser',
                'assists' => function($query){
                    return $query->where(['status' => ['neq', 3]]);
                }
            ])
            ->UnitId(cookie('unitId'))
            ->where($where)
            ->order('create_time desc')
           // ->fetchSql(true)
            ->paginate(10);

        //p(collection($grabSheetList->all())->toArray());
        //页面赋值
        $view_data=[
            'grabSheetList' => $grabSheetList,
            'bankTypeList' => $bankTypeList,
        ];

        //输出视图
        return view('grab_sheet/grab_sheet',$view_data);
    }

    /**
     * @author xi AA支付 <8*5·888`7906@qq.com>
     * 码商抢单api
     * status = 1 待抢单状态,抢单成功 status = 2 等待支付中
     */
    public function grabOrder()
    {

        if (request()->isGet()) {
            $postData = input('get.', '');

            //验证
            $result = $this->validate($postData, 'GrabSheetValidate.user_id');
            if ($result != 1) {
                return json(['code' => -1, 'msg' => $result]);
            }
           // p($result);

            //抢单
            $grabRes = model('UserWithdrawal')->grabOrder($postData);

            if ($grabRes) {
                return json(['code' => '1', 'msg' => '抢单成功']);
            }

            return json(['code' => '0', 'msg' => '抢单失败']);

        }
    }

    /**
     * 我的全额抢单
     * @author xi 2019/1/5 14:45 AA支付 <8*5·8887·906@qq.com>
     * @Note 查找 status = 2 等待支付中 merchant_id=user_id
     */
    public function myGrabOrder(){

        $sOrderNo = input('order_no','');
        $sOrderAmount = input('order_amount','');
        $sOrderUserId= input('order_user_id','');
        $sOrderAccountName = input('order_account_name','');
        $sOrderStatus = input('order_status','');
        $sOrderBankType = input('order_bank_type','');
        $sOrderStime = input('s','');
        $sOrderTtime = input('t','');
        //p($_POST);
        $where=['merchant_id'=>$this->merchants['id']];
        if($sOrderNo){
            $where['order_no'] = $sOrderNo;
        }
        if($sOrderAmount){
            $where['amount'] = $sOrderAmount;
        }
        if($sOrderUserId){
            $where['user_id'] = $sOrderUserId;
        }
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
        if($sOrderStatus){
            $where['status'] = $sOrderStatus;
        }

        if($sOrderBankType){
            $where['bank_type'] = $sOrderBankType;
        }
        if($sOrderStime && $sOrderTtime){
           // $where['rob_time'] = $sOrderBankType;
            $where['rob_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }

        //实例化
        $grabSheetList = UserWithdrawal::with('userBank.banks,muser')
            ->where($where)
            ->order('create_time desc')
            //->fetchSql(true)
            ->paginate(10);
       // p($grabSheetList);

        $bankTypeList = config('dictionary')['bank_type'];//收款账户类型
        $withdrawOrderStatus = config('dictionary')['withdraw_order_status'];//提现订单状态

        //页面赋值
        $view_data=[
            'grabSheetList' => $grabSheetList,
            'bankTypeList' => $bankTypeList,
            'withdrawOrderStatus' => $withdrawOrderStatus,
        ];

        //输出视图
        return view('grab_sheet/my_grab_sheet',$view_data);
    }

    /**
     * 确认提现订单
     * @author xi 2019/1/5 18:11 AA支付 <8*5·888790·6@qq.com>
     * @Note id order_id ，remark  备注
     * @return \think\response\Json
     */
    public function handelOrder(){

        $postdata['id']=input('post.order_id','0');
        $postdata['remark']=input('post.order_txt','');
        $postdata['__token__']=input('post.__token__','');
        $postdata['user_id']=input('post.order_user_id','');
        $postdata['images']=input('post.order_img','');
        //echo $postdata['__token__'];
        //验证参数
        $result = $this->validate($postdata,'app\member\validate\GrabSheetValidate');
        if( $result != 1 ){
            return json(['code'=>-1,'msg'=>$result]);
        }
        //p($postdata);

        //修改订单状态
        $grabRes = model('UserWithdrawal')->grabOrderHandel($postdata);
        if($grabRes){
            //写入订单操作记录
            $addData['user_id'] = $postdata['user_id'];
            $addData['merchant_id'] = $this->merchants['id'];
            $addData['withdrawal_id'] = $postdata['id'];
            $addData['remark'] = '商户（ID:'.$this->merchants['id'].'）确认打款成功';
            $addData['create_time'] = time();
            model('UserWithdrawalRecords')->addRecord($addData);
            return  json(['code'=>'1','msg'=>'确认订单成功']);
        }

        return  json(['code'=>'0','msg'=>'确认订单失败']);
    }

    /**
     * 取消抢单操作
     * @author xi 2019/1/5 19:02 AA支付 <8*5·888·7906@qq.com>
     * @Note id order_id ，remark  备注
     * @return \think\response\Json
     */
    public function cancleOrder(){

        $postdata['id']=input('post.order_id','0');
        $postdata['remark']=input('post.order_txt','');
        $postdata['order_user_id']=input('post.order_user_id','');
        $postdata['__token__']=input('post.__token__','');

        //验证参数
        $result = $this->validate($postdata,'app\member\validate\GrabSheetValidate');
        if( $result != 1 ){
            return json(['code'=>-1,'msg'=>$result]);
        }

        $cancleData = $postdata;

        //取消订单-修改订单状态
        $grabRes = model('UserWithdrawal')->grabOrderCancle($cancleData);

        if($grabRes){
            //写入订单操作记录
            $addData['user_id'] = $postdata['order_user_id'];
            $addData['merchant_id'] = $this->merchants['id'];
            $addData['withdrawal_id'] = $postdata['id'];
            $addData['remark'] = '商户（ID:'.$this->merchants['id'].'）取消订单成功';

            model('UserWithdrawalRecords')->addRecord($addData);
            return  json(['code'=>'1','msg'=>'取消订单成功']);
        }

        return  json(['code'=>'0','msg'=>'取消订单失败']);
    }

    /**
     * 上传图片 AA支付 <8*5·8887906@qq.com>
     * @return \think\response\Json
     */
    public function handelOrderUpload(){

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


    /**
     * @author xi 2019/1/24 18:21 AA支付 <8*5·888`7906@qq.com>
     * @Note 获取订单参数
     * @return \think\response\Json
     */
    public function getOrderInfo(){
        if (request()->isGet()) {
            $postData = input('get.','');

            //验证
            $result = $this->validate($postData,'GrabSheetValidate.id');
            if( $result != 1 ){
                return json(['code'=>-1,'msg'=>$result]);
            }

            //查看订单详情
            $thisInfo = model('UserWithdrawal')::with('userBank.banks,muser,merchants')
                ->UnitId(cookie('unitId'))
                ->where(['id'=>$postData['id'],'merchant_id'=>$this->merchants['id']])
                ->find();

            // 没有匹配的数据直接抛错
            if (empty($thisInfo)) {
                return json(['code' => 0, 'msg' => '数据错误']);
            }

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
            //p($thisInfo);

            //插入提现抢单记录
            $actionList = model('UserWithdrawalRecords')::with('merchant,user')
                ->where(['withdrawal_id'=>$postData['id']])
                // ->fetchSql(true)
                ->select();
            //p($actionList);
            $view_data=[
                'thisInfo'      =>  $thisInfo,
                'actionList'    =>  $actionList,
            ];

            //输出视图
            return view('grab_sheet/order_info',$view_data);
        }

    }

    /**
     * 码商确认抢单操作
     * @author LvGang 2019/7/9 0009 14:24 AA支付 <858887906@qq.com>
     */
    public function grabOrder1()
    {
       // return json(['code'=>0,'msg'=>'分发抢单功能尚未完善，暂时关闭']);
        if ($this->request->isPost()) {
            $orderId = input('post.order_id'); // 订单id
            $money = input('post.money'); // 抢单金额

            $result = model('UserWithdrawalAssists')->grabOrder($orderId, $money);

            return json($result);

        }
        return json(['code' => 0, 'msg' => '操作错误']);
    }

    /**
     * 我的分发抢单
     * @author LvGang 2019/7/10 0010 17:30 AA支付 <858887906@qq.com>
     * @return \think\response\View
     */
    public function myPartGrabOrder(){

        $sOrderNo = input('order_no','');
        $sOrderAmount = input('order_amount','');
        $sOrderUserId= input('order_user_id','');
        $sOrderAccountName = input('order_account_name','');
        $sOrderStatus = input('order_status','');
        $sOrderBankType = input('order_bank_type','');
        $sOrderStime = input('s','');
        $sOrderTtime = input('t','');
        //p($_POST);
        $where=['merchant_id'=>$this->merchants['id']];
        if($sOrderNo){
            $where['order_no'] = $sOrderNo;
        }
        if($sOrderAmount){
            $where['amount'] = $sOrderAmount;
        }
        if($sOrderUserId){
            $where['user_id'] = $sOrderUserId;
        }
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
        if($sOrderStatus){
            $where['status'] = $sOrderStatus;
        }

        if($sOrderBankType){
            $where['bank_type'] = $sOrderBankType;
        }
        if($sOrderStime && $sOrderTtime){
            // $where['rob_time'] = $sOrderBankType;
            $where['rob_time'] = ['between time',[$sOrderStime, $sOrderTtime]];
        }

        $grabSheetList = model('UserWithdrawalAssists')->with(['UserWithdrawal' => ['muser', 'userBank.banks']])
            ->where($where)
            ->order('create_time desc')
            ->paginate(10);
        //p(collection($grabSheetList->all())->toArray());

        $bankTypeList = config('dictionary')['bank_type'];//收款账户类型
        $withdrawOrderStatus = config('dictionary')['widthdrawal_assists_status'];//提现订单状态

        //页面赋值
        $view_data=[
            'grabSheetList' => $grabSheetList,
            'bankTypeList' => $bankTypeList,
            'withdrawOrderStatus' => $withdrawOrderStatus,
        ];

        //输出视图
        return view('', $view_data);
    }

    /**
     * 分发订单上传凭证
     * @author LvGang 2019/7/10 0010 18:24 AA支付 <858887906@qq.com>
     * @return \think\response\Json
     */
    public function handelPartOrder()
    {

        if ($this->request->isPost()) {
            $postdata['id']=input('post.order_id','0');
            $postdata['remark']=input('post.order_txt','');
            $postdata['__token__']=input('post.__token__','');
            $postdata['user_id']=input('post.order_user_id','');
            $postdata['images']=input('post.order_img','');
            $postdata['merchant_id'] = $this->merchants['id'];
            // p($postdata);

            return  json(model('UserWithdrawalAssists')->grabOrderHandel($postdata));
        }

        return  json(['code'=>'0','msg'=>'确认订单失败']);
    }

    /**
     * @author xi 2019/1/24 18:21 AA支付 <8*5·888`7906@qq.com>
     * @Note 获取订单参数
     * @return \think\response\Json
     */
    public function readOrderInfo(){
        if (request()->isGet()) {
            $postData = input('get.','');

            //查看订单详情
            $thisInfo = model('UserWithdrawalAssists')->with(['UserWithdrawal' => ['muser', 'userBank.banks']])
                ->where(['id'=>$postData['id'],'merchant_id'=>$this->merchants['id']])
                ->find();

            // 没有匹配的数据直接抛错
            if (empty($thisInfo)) {
                return json(['code' => 0, 'msg' => '数据错误']);
            }

            $bankType = config('dictionary')['bank_type'];
            if(isset($thisInfo->user_bank->bank_type) && isset($bankType[$thisInfo->user_bank->bank_type])){
                $thisInfo->user_bank->bank_type_str = $bankType[$thisInfo->user_bank->bank_type];
            }
            if($thisInfo->img){
                $imagesArray = explode('|',$thisInfo->img);
                $images='';
                foreach($imagesArray as $k=>$v){
                    $images.='<a href="'.$v.'" target="_blank"><img width="50px" src="'.$v.'" alt=""></a>';
                }
                $thisInfo->img = $images;
            }
            //p($thisInfo);

            //插入提现抢单记录
            $actionList = model('UserWithdrawalRecords')::with('merchant,user')
                ->where(['withdrawal_id'=>$thisInfo['withdrawal_id'], 'split_id'=>$thisInfo['id']])
                // ->fetchSql(true)
                ->select();
            //p(collection($actionList)->toArray());
            $view_data=[
                'thisInfo'      =>  $thisInfo,
                'actionList'    =>  $actionList,
            ];

            //输出视图
            return view('', $view_data);
        }

    }

    /**
     * 我的分发抢单-取消
     * @author LvGang 2019/7/17 0017 17:32 AA支付 <858887906@qq.com>
     * @return \think\response\Json
     */
    public function cancelGrabSheet()
    {

        if ($this->request->isPost()) {
            $orderId = input('post.orderId'); // 分发抢单id
            $assistsMdl = model('UserWithdrawalAssists');
            $data = $assistsMdl->with('merchants')->where(['id' => $orderId, 'merchant_id' => $this->merchants['id']])->find();
            if(!$data){
                return json(['code' => 1, 'msg' => '找不到订单信息']);
            }
            $records = [
                'merchant_id'   => $data['merchant_id'],
                'user_id'       => $data['user_id'],
                'money'         => $data['money'],
                'remark'        => '码商（ID：' . $data['merchant_id'] . '）取消分发抢单',
                'withdrawal_id' => $data['withdrawal_id'],
                'create_time'   => time(),
                'split_id'      => $orderId,
                'unit_id'       => $data['merchants']['unit_id']
            ];
            $result = $assistsMdl->updateStatus($orderId, 3, $records);

            if ($result === true) {
                //修改订单状态为 1 待抢单
                model('UserWithdrawal')->update(['status'=>1],['id'=>$data['withdrawal_id'],'is_split'=>1,'status'=>['<>',1]]);
                //返回额度
                (new Account)->withdrawalId($data['withdrawal_id'],(float)$data['money'],'Add',(float)$data['amount']);
                return json(['code' => 1, 'msg' => '取消成功']);
            }
        }

        return json(['code' => 0, 'msg' => '取消失败']);
    }

    /**
     * @Note: 防止用户开挂刷抢单接口
     * @User: LvGang <920078259@qq.com>
     * @Data: 2019/10/11 17:09
     */
    private function refuseRequest()
    {

        $key = 'refuseRequest_' . session('merchants')['id'];

        $value = handleCache($key);
        if (!$value) {
            handleCache($key, 'set', 1, 3);
        } else {
            if ($value > 200) {
                handleCache($key, 'set', $value, 43200);
                exit;
            }

            $value = $value + 1;
            handleCache($key, 'set', $value, 3);
        }

    }

}
