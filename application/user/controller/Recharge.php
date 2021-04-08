<?php

namespace app\user\controller;

use think\Cache;
use think\Db;

class Recharge extends UserBase
{
    /**
     * 充值列表
     * @author LvGang 2019/5/17 0017 15:22 AA支付 <858-8-87906@qq.com>
     */
    public function index()
    {
        $data = model('RechargeLog')
            ->where(['merchant_id' => session('users.id')])
            ->order('status asc, id desc')
            ->paginate(10);

        $this->assign([
            'list'  => $data->all(),
            'page'  => $data->render()
        ]);
        return $this->fetch();
    }
        /**
     * @author Mr.zhou  2019/1/7 11:55 AA支付 <8*5·888`7906@qq.com>
     * @Note  保存充值信息
     */
    public function merchantRecharge(){

        $merchantId= session('users')['id']; // 码商id

        $money = input('money'); // 充值金额

        if ($money < 1000) {
            return json(['code'=>0,'msg'=>'金额错误']);
        }

        $data = [
            'order_no'      => make_order_no(),
            'merchant_id'   => $merchantId,
            'money'         => $money,
            'unit_id'       => session('users')['unit_id'],
            'create_time'   => time()
        ];

        $res = model('RechargeLog')->insertGetId($data);
        if ($res) {
            return json(['code'=>1,'msg'=>'操作成功']);
        }

        return json(['code'=>0,'msg'=>'操作失败']);
    }

    /**
     * @author Mr.zhou  2019/1/7 10:31 AA支付 <8*5·8-887906@qq.com>
     * @Note 码商充值明细
     */
    public function merchantRechargeDetails(){

        // 码商id
        $merchantId= session('users')['id'];
        $id = intval(input('id'));
        $where['merchant_id'] = $merchantId;

        if( $id != ''  ){
            $where['order_no'] = $id;
        }

        // 查询
        $merchantRechargeAllData = model('MerchantsRecharge')->where($where)->order('id','desc')->paginate(10);

        $view_data=[
            'merchantRechargeAllData'=>$merchantRechargeAllData,
            'id' => $id
        ];

        return view('index/merchant_recharge_details',$view_data);
    }
    /** 提供汇款审核
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function recharge_apply(){

        $merchant_id = session('users.id');
        $id = input('post.id','');
        $accountId = input('post.account_id','');
        $money = input('post.money','');

        if(empty($id) || empty($accountId)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        if($money<= 0 ){
            return json(['code'=>0,'msg'=>'上分充值失败']);
        }

        //管理员确认码商上分

        //银行列表
        $bankList = model('Banks')->field('id,name')->select();

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id,'status'=>3])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($thisinfo['merchant_id'] != $merchant_id) {
            return json(['code'=>0,'msg'=>'只能处理自己发出的请求！']);
        }
        //修改充值订单
        model('RechargeLog')->update(
            [
                'status'=>4,
            ],[
            'id'=>$id,
            'status'=>3
        ]);

        return json(['code'=>1,'msg'=>'发送汇款审核成功']);
    }
    /** 取消充值
     * @author xi 2019/5/17 14:33
     * @Note
     * @return \think\response\Json
     */
    public function recharge_cancel(){

        $merchant_id = session('users.id');
        $id = input('post.id','');

        if(empty($id)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($thisinfo['merchant_id'] != $merchant_id) {
            return json(['code'=>0,'msg'=>'只能处理自己发出的请求！']);
        }
        if($thisinfo['status'] == 1) {
            return json(['code'=>0,'msg'=>'已上分的记录无法取消！']);
        }
        //修改充值订单
        model('RechargeLog')->update(
            [
                'status'=>6,
            ],[
            'id'=>$id
        ]);

        return json(['code'=>1,'msg'=>'取消成功']);
    }
    /**
     * 删除码商充值记录
     * @return \think\response\Json
     */
    public function recharge_delete()
    {
        $merchant_id = session('users.id');
        $id = input('post.id','');

        if(empty($id)){
            return json(['code'=>0,'msg'=>'fail->参数错误']);
        }

        //查找充值信息
        $thisinfo = model('RechargeLog')->where(['id'=>$id])->find();

        if(!$thisinfo){
            return json(['code'=>0,'msg'=>'上分处理失败']);
        }
        if($thisinfo['merchant_id'] != $merchant_id) {
            return json(['code'=>0,'msg'=>'只能处理自己发出的请求！']);
        }
        if($thisinfo['status'] != 2 && $thisinfo['status'] != 5 && $thisinfo['status'] != 6) {
            return json(['code'=>0,'msg'=>'当前状态无法删除！']);
        }
        // 只有驳回和取消可以删除
        $res = model('RechargeLog')->where(['id' => $id, 'status' => ['in', '2, 5, 6']])->delete();
        //echo model('RechargeLog')->getLastSql();exit;
        if ($res > 0) {
            // addAdminLog('删除码商充值记录，编号为' . $postData['id']);
            return json(['code' => 1, 'msg' => '删除成功']);
        }
        return json(['code' => 0, 'msg' => '操作失败']);
    }

}
