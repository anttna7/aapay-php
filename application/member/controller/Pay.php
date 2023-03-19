<?php
/**
 * @Aauthor Quincy  2019/1/4 上午10:37
 * @Note 交易记录控制器
 */
namespace app\member\controller;

use app\common\model\Merchants;
use app\common\model\MerchantsAccountsAnalyzes;
use app\common\model\OrderDaily;
use app\common\model\PayOrders;
use app\common\model\PayNomatchOrders;
use app\common\model\Users;
use app\gateway\controller\Service;
use lib\Csv;
use lib\Http;
use lib\GoogleAuth;

class Pay extends MemberBase
{
    protected $pay_type = [1=>'alipay',2=>'wechat',3=>'unionpay',4=>'bank'];
    /**
     * 通道收入统计
     * AA支付 <858887906@qq.com>
     * @return \think\response\View
     */
    public function channel()
    {
        $merchantId = $this->merchants['id'];
//        $data = (new PayOrders)->getChannelStats($merchantId,'');

//        $curDate = date('Y-m-d');
//        $yesterDate = date('Y-m-d',strtotime("-1 day"));
//        $weekDate = date('Y-m-d',strtotime("-7 day"));
//        $monthDate = date('Y-m-d',strtotime("-30 day"));
//        echo $curDate."<br/>";
//        echo $yesterDate."<br/>";
//        echo $weekDate."<br/>";
//        echo $monthDate."<br/>";die;

        $data = (new OrderDaily())->getChannelByMer($merchantId);

        return view('pay/channel', ['data'=>$data]);
    }

    /**
     * @Author Quincy  2019/1/5 下午2:18 AA支付 <8*5·88*87906@qq.com>
     * @Note 历史订单
     * @return \think\response\View
     */
    public function order()
    {
        $orderNo = input('get.order_no','');
        $outTradeNo = input('get.out_trade_no','');
        $status = input('get.status','');
        $channels = intval(input('get.channels',0));
        $money = floatval(input('get.money',0.00));
        $username = input('get.user_name', '');
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $merchantId = $this->merchants['id'];
        $accountId = input('get.merchant_account_id', '');
        $payer = input('get.payer', '');
        // 通道类型类别
        $channelsData = model('Channels')->where(['switch'=>1])->select();

        $where = [];
        if ( !empty($channels) ){
            $where = ['channel_id' => $channels];
        }

        $userId = null;
        if ($username) {
            $userId = model('Users')->where('name|phone', $username)->value('id') ?: -1;
        }

        $map = [];
        if ($startTime && $endTime) {
            $map['create_time'] = ['between time', [$startTime, $endTime]];
        }

        // $aid = null;
        if ($accountId) {
            //$aid = $accountId;
            $where = ['merchant_account_id' => $accountId];
        }

        if ($payer) {
            $where = ['payer' => $payer];
        }

        $order = PayOrders::with('assists')
            ->with('users')
            ->Status($status)
            ->No($orderNo)
            ->OutNo($outTradeNo)
            ->Money($money)
            ->User($userId)
            ->Merchant($merchantId)
            ->Time($startTime, $endTime)
            // ->MerchantAccountId( $aid )
            ->where($where)
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);

        $dictionary = config('dictionary');
        $merchant = model('PayOrders')->getPlatMoney($userId, $merchantId, $channels, $map); // 统计金额

        $nowTime = strtotime(date('Y-m-d',time()));

        // 准备条件
        $cashRecordArr = [];
        if ($startTime || $endTime) {
            $startTime = strtotime($startTime);
            $endTime = strtotime($endTime);
            $nowTime = strtotime(date('Y-m-d',$startTime));
            $cashRecordArr['create_time'] = ['between time', [$startTime, $endTime]];
        }

        $cashRecord = model('Merchants')->getCashRecord($merchantId,$cashRecordArr,$nowTime); // 出入金、抢单

        return view('pay/order',[
            'order'=>$order,
            'merchant'=>$merchant,
            'channels'=>$channelsData,
            'config'=>$dictionary['order_status'],
            'cashRecord'=>$cashRecord,
            'orderGoogleAuth'   => isset($this->setting['orderGoogleAuth'])? $this->setting['orderGoogleAuth'] : 0,
            ]);
    }

    /**
     * 导出历史订单
     * AA支付 <858·887906@qq.com>
     */
    public function exportOrder()
    {
        $orderNo = input('get.order_no','');
        $outTradeNo = input('get.out_trade_no','');
        $status = input('get.status','');
        $money = floatval(input('get.money',0.00));
        $username = input('get.user_name', '');
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $merchantId = $this->merchants['id'];
        $merchantName = $this->merchants['name'];

        $query = PayOrders::with('assists')
            ->with('Users')
            ->Merchant($merchantId);

        if ($orderNo || $outTradeNo || $status || $money || $username || $startTime || $endTime){

            $userId = '';
            if ($username) {
                $user = Users::where('name', $username)->whereOr('phone', $username)->value('id');

                if($user){
                    $userId = $user;
                }
            }

            $query = $query->Status($status)
                ->User($userId)
                ->No($orderNo)
                ->OutNo($outTradeNo)
                ->Money($money)
                ->Time($startTime,$endTime);
        }

        $coulumnName = [ '系统订单号', '商户订单号', '渠道名称', '通道名字', '通道昵称', '应付','实付','码商费率','码商扣钱','创建时间','支付时间','回调时间','订单状态','回调状态','回调内容','重试次数'];
        $fieldName = [ 'order_no', 'out_trade_no','channel_id_str','merchant_account_id_str', 'name@accounts', 'pricing', 'money', 'mer_rate', 'merchant_gain', 'create_time', 'pay_time','callback_time@assists','status_str', 'callback_status_str', 'callback_content@assists', 'callback_count@assists'];
        $csvName =  $merchantName. date('Y-m-d').'.csv';

        Csv::downCsv($query, $coulumnName, $fieldName,$csvName);
    }


    /**
     * 无匹配订单
     * AA支付 <85·888·7906@qq.com>
     * @return \think\response\View
     */
    public function noMatchOrder()
    {
        $orderNo = input('get.order_no','');
        $money = floatval(input('get.money',0.00));
        $username = input('get.user_name', '');
        $callbackStatus = input('get.status','');
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $merchantId = $this->merchants['id'];

        $userId = '';
        if ($username) {
            $user = Users::where('name', $username)->whereOr('phone', $username)->find();
            if($user){
                $userId = $user->id;
            }
        }


        $order = PayNomatchOrders::with('user')
            ->No($orderNo)
            ->Status($callbackStatus)
            ->Money($money)
            ->User($userId)
            ->Merchant($merchantId)
            ->Time($startTime,$endTime)
            ->order('id desc')
            ->paginate(15,false,['query' => request()->param()]);

        $dictionary =  config('dictionary');
        return view('pay/no_match',['order'=>$order,'config'=>$dictionary['callback_status']]);
    }

    /**
     * 导出无匹配订单
     * AA支付 <85`8887`906@qq.com>
     */
    public function exportNoMatch()
    {
        $orderNo = input('get.order_no','');
        $money = floatval(input('get.money',0.00));
        $username = input('get.user_name', '');
        $callbackStatus = input('get.status','');
        $startTime = input('get.start_time',0);
        $endTime = input('get.end_time',0);
        $merchantId = $this->merchants['id'];
        $merchantName = $this->merchants['name'];

        $query = PayNomatchOrders::with('user')
            ->Merchant($merchantId);

        if ($orderNo || $money || $username || $startTime || $endTime || $callbackStatus){
            $userId = '';
            if ($username) {
                $user = Users::where('name', $username)->whereOr('phone', $username)->find();
                if($user){
                    $userId = $user->id;
                }
            }

            $query = $query->No($orderNo)
                ->Status($callbackStatus)
                ->Money($money)
                ->User($userId)
                ->Merchant($merchantId)
                ->Time($startTime,$endTime);
        }

        $coulumnName = ['系统订单号', '通道',  '实付','创建时间','状态'];
        $fieldName = ['order_no', 'channel_id','money', 'create_time','callback_status_str'];

        $csvName =  $merchantName. date('Y-m-d').'.csv';

        Csv::downCsv($query, $coulumnName, $fieldName,$csvName);
    }

    /**
     * 补单
     * AA支付 <`858887906`@qq.com>
     * @return \think\response\Json
     */
    public function suppleOrder()
    {
        $orderNo = input('post.order_no','');
        if(!$orderNo) return json(['status'=>0,'msg'=>'请传入系统订单号']);
        $merchantId = $this->merchants['id'];

        if(isset($this->setting['orderGoogleAuth']) && $this->setting['orderGoogleAuth'] == 1){
            $googleAuth = input('post.google_auth','');
            //验证google
            if(!$googleAuth){
                return json(['status'=>0,'msg'=>'请传入系统google验证码']);
            }

            //获取当前用户信息
            $googleToken = model('Merchants')->where(['id'=>$this->merchants['id']])->value('google_token');

            $res = (new GoogleAuth)->verifyCode($googleToken, $googleAuth, 2);
            if(!$res){
                return json(['status'=>0,'msg'=>'google验证失败']);
            }
        }

        $order = model('PayOrders')->where(['order_no'=>$orderNo,'merchant_id'=>$merchantId])->find();
        if(!$order) return json(['status'=>0,'msg'=>'订单不存在']);
        if($order['callback_status'] == '2') return json(['status'=>0,'该订单已经回调成功，不用补单']);

        $order['suppleMoney'] = 0;
        $result = model('PayOrders')->suppleOrder($order, '补单[merchants]:'.session('merchants')['name'] .'(' . session('merchants')['id'] . ')');

        if($result['code'] !==1 ) return json(['status'=>0,'msg'=>$result['msg']]);

        return json(['status'=>1,'msg'=>'补单成功']);
    }

    /**
     * 处理无匹配订单
     * AA支付 <85-88`7906@qq.com>
     * @return \think\response\Json
     */
    public function suppleNomatchOrder()
    {
        $orderNo = input('post.order_no','');
        if(!$orderNo) return json(['status'=>0,'msg'=>'请传入系统订单号']);
        $merchantId = $this->merchants['id'];

        $order = db('pay_nomatch_orders')->where(['order_no'=>$orderNo,'merchant_id'=>$merchantId])->find();
        if(!$order) return json(['status'=>0,'msg'=>'订单不存在']);
        if($order['callback_status'] == '2') return json(['status'=>0,'该订单已经处理过']);

        $result = (new PayNomatchOrders())->suppleNomatchOrder($order);

        if($result['code'] !==1 ) return json(['status'=>0,'msg'=>$result['msg']]);

        return json(['status'=>1,'msg'=>'处理成功']);
    }

    /** 补发通知
     * @author xi 2019/6/4 11:17
     * @Note
     */
    public function notifyOrder(){
        $orderId = input('post.order_id','');
        $user = session('merchants')['name'] . '(' . session('merchants')['id'] . ')';
        $orderInfo = model('PayOrders')::with('assists','user')->where(['id'=>$orderId,'merchant_id'=>$this->merchants['id']])->find();
        if(!$orderInfo){
            return ['code'=>0,'msg'=>'参数错误'];
        }
        if($orderInfo['callback_status']==1 && $orderInfo['order_status']==2 && $orderInfo['status']==4){
            return (new Service())->callBackOne($orderInfo['order_no'], "通知[merchants]:".$user);
//            //可以补发通知
//            //开始回调-----------
//            //组装回调信息
//            $signData['callbacks'] = 'CODE_SUCCESS';
//            $signData['appid'] = $orderInfo['users']['mch_id'];
//            $signData['pay_type'] = $this->pay_type[$orderInfo['pay_type']];
//            $signData['success_url'] = $orderInfo['success_url'];
//            $signData['error_url'] = $orderInfo['error_url'];
//            $signData['out_trade_no'] = $orderInfo['out_trade_no'];
//            $signData['amount'] = $orderInfo['amount'];
//
//            //版本兼容
//            if( !in_array( $orderInfo['version'] ,['v1.0'] ) ){
//                //v1.0.1 回调新增字段
//                $signData['amount_true'] = $orderInfo['money'];//实付金额
//                $signData['out_uid'] = $orderInfo['out_uid'];//用户网站的请求支付用户信息，可以是帐号也可以是数据库的ID
//            }
//
//            //生成签名
//            $signData['sign'] = model('Sign', 'service')->getSign($orderInfo['users']['mch_key'], $signData);
//            //echo $order['assists']['callback_url'];p($signData);
//            //修改订单状态
//
//            //补发通知
//            Http::sendAsyncRequest($orderInfo['assists']['callback_url'],$signData);
//            return ['code'=>1,'msg'=>'补发通知成功'];
        }else{
            return ['code'=>0,'msg'=>'参数错误'];
        }
    }

}
