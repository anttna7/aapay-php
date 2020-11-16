<?php
/**
 * @User LvGang  2019/1/19 0019 18:37
 * @Note 日志
 */

namespace app\member\controller;

use think\Controller;
use think\Request;

class ShopAssistant extends Controller
{
    protected $assistant = [];
    protected $notLogin = ['Login'];
    protected $xType = 0;
    protected $ThreeSolidChanelId = [20,35,36,78];

    public function __construct()
    {
        $this->xType = input('get.type',0);

        // 检测session
        if (!session('?assistant')) {
            //header('Location: ' . url('member/AssistantLogin/index'));
            $this->error('请先登录', url('member/AssistantLogin/index',['type'=>$this->xType]));
        }


        if($this->xType == 1){

            $bool = model('Merchants')->where('id', session('assistant')['id'])->field('id')->find();
            // 检测账号
            if ( empty($bool) ) {
                session('assistant', null);
                header('Location: ' . url('/member/AssistantLogin/index',['type'=>$this->xType]));
            }
            $this->assistant = session('assistant')['id'];
        }else{

            $bool = model('ShopAssistant')->where('id', session('assistant')['id'])->field('id')->find();
            // 检测账号
            if ( empty($bool) ) {
                session('assistant', null);
                header('Location: ' . url('/member/AssistantLogin/index',['type'=>$this->xType]));
            }

            $this->assistant = session('assistant')['id'];
        }

    }

    /** 订单列表
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function index(){

        $suffix = Request::instance()->isMobile() ? 'mobile' : 'pc';

        if ($suffix == 'pc'){
            return json(['status' => -1, 'msg' => '请用手机登录']);
        }

        $money = floatval(input('get.money',0.00));
        $status = input('get.status', 0);

        $thisInfo = model('ShopAssistant')->where('id', $this->assistant)->find();

        if($thisInfo['type'] > 0){
            $bool = model('ShopAssistant')->where('bind_id', $this->assistant)->field('id')->select();

            $shop_id = [];
            foreach ($bool as $k=>$v){
                $shop_id[$k] = $v['id'];
            }

            if ( empty($shop_id) ){
                return json(['status' => -1, 'msg' => '请绑定店长通道']);
            }
            $accoutData = model('MerchantsAccounts')->where('shop_assistant_id','in',$shop_id)->field('id')->select();

            $accout_id = [];
            foreach ($accoutData as $k=>$v){
                $accout_id[$k] = $v['id'];
            }

            if ( empty($accout_id) ){
                return json(['status' => -1, 'msg' => '操作异常2']);
            }
            $where['channel_id'] = 15;
        }else{
            $accout_id[] = model('MerchantsAccounts')->where(['id'=>$thisInfo['bind_id'],'receipt_name'=>$thisInfo['username'],'passwd'=>$thisInfo['password']])->value('id');
        }

        $where['merchant_account_id'] = ['in',$accout_id];

        //三方固码列表
        if($this->xType == 1){
            $where = [];
            //获取该码商所有三方固码的订单
            $where['channel_id'] = ['in',$this->ThreeSolidChanelId];
            $where['merchant_id'] = $this->assistant;
        }

        if ( !empty($status) ){
            $where['status'] = $status;
        }

        //查询订单
        $data = model('PayOrders')::with('assists')
            ->with('users')
            ->Money($money)
            ->where($where)
            ->order('id desc')
            ->paginate(10,false, ['query'=>request()->param()]);

        $config[1] = '带上传二维码';
        $config[2] = '未支付';
        $config[3] = '订单超时';
        $config[4] = '已支付';
        $config[5] = '订单创建失败';

        return view('assistant/order',['data'=>$data,'config'=>$config]);
    }

    /** 手动确认订单到账（微信跑分固码）
     * @author zhou 2019/4/18 17:14
     * @Note
     * @return \think\response\View
     */
    public function suppleOrder(){

        $suffix = Request::instance()->isMobile() ? 'mobile' : 'pc';

        if ($suffix == 'pc'){
            return json(['status' => -1, 'msg' => '操作异常22']);
        }

        $data = input('post.');

        if ( !isset($data['order_no']) ) {
            return json(['status' => -1, 'msg' => '操作异常1']);
        }

        $orderService = new \app\common\service\Order();
        $order = $orderService->getOrderInfo($data['order_no']);

        // 订单不存在
        if (empty($order)) return json(['code' => 40006, 'msg' => '订单不存在']);

        if ($order['status'] == 4 ) {
            return json(['status' => -1, 'msg' => '订单已支付']);
        }


        if($this->xType == 0) {

            $bool = model('ShopAssistant')->where('bind_id', $this->assistant)->field('id')->select();

            $shop_id = [];
            foreach ($bool as $k => $v) {
                $shop_id[$k] = $v['id'];
            }

            if (empty($shop_id)) {
                return json(['status' => -1, 'msg' => '操作异常1']);
            }

            $accoutData = model('MerchantsAccounts')->where('shop_assistant_id', 'in', $shop_id)->field('id')->select();

            $accout_id = [];
            foreach ($accoutData as $k => $v) {
                $accout_id[$k] = $v['id'];
            }

            if ( empty($accout_id) ){
                return json(['status' => -1, 'msg' => '操作异常2']);
            }

            if ( !in_array($order['merchant_account_id'] ,$accout_id) ){
                return json(['status' => -1, 'msg' => '操作异常3']);
            }
            if ( 15 != $order['channel_id'] ){
                return json(['status' => -1, 'msg' => '操作异常3']);
            }
        }else{
            if($order['merchant_id'] != $this->assistant){
                return json(['status' => -1, 'msg' => '操作异常3']);
            }
            if ( !in_array($order['channel_id'],$this->ThreeSolidChanelId) ){
                return json(['status' => -1, 'msg' => '操作异常3']);
            }
        }

        $result = model('PayOrders')->suppleOrder($order, '手机确认到账');
        return json($result);

    }
}
